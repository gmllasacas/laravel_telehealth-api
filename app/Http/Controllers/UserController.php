<?php

namespace App\Http\Controllers;

use App\Models\LimboList;
use App\Models\OauthAccessToken;
use App\Models\OauthRefreshToken;
use App\Models\Partner;
use App\Models\Patient;
use App\Models\Prescription;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use MedvantxIntegration\MedvantxIntegration;
use OAuth2;
use App\Models\User;
use OAuth2\Response as BridgeResponse;
use DB;
use Str;
use Auth;
use GenieMD\GenieMD;

class UserController extends ApiController
{
	public function getProfile(Request $request) {
		return $this->returnSuccess(Auth::user()->getProfile(), $this->status_success);
	}

    public function updateProfile(Request $request) {
	    $user = Auth::user();

        $input = $request->input();
        $zip_required = $user->role == User::ROLE_CONSUMER ? '|required' : '';

        $rules = array(
            'tenant_id' => 'nullable|exists:tenants,id',
            'zendesk_id' => 'nullable|string',
            'date_of_birth' => 'nullable|date|date_format:Y-m-d',
            'zip_code' => 'nullable|string|max:5'.$zip_required,
            'show_onboarding_step3' => 'nullable|boolean',
            'show_onboarding_step4' => 'nullable|boolean',
        );

        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                foreach ($rules as $field => $rule) {
                    if (isset($user->$field)) {
                        $user->$field = isset($input[$field]) ? $input[$field] : $user->$field;
                    }
                }
                $user->save();

                //creates empty profile record if none exists
                $user->getData();

                $profile = null;
                if ($user->role == User::ROLE_CONSUMER) {
                    $profile = $user->patient;
                } elseif (in_array($user->role, [User::ROLE_PARTNER_ADMIN, User::ROLE_PARTNER_USER])) {
                    $profile = $user->partner;
                }

                if ($profile) {
                    foreach ($rules as $field => $rule) {
                        if (isset($profile->$field)) {
                            $profile->$field = isset($input[$field]) ? $input[$field] : $profile->$field;
                        }
                    }
                    $profile->save();

                    if ($user->role == User::ROLE_CONSUMER) {
                        $integration = new MedvantxIntegration();
                        $integration->setPatient($profile, $profile->medvantx_id);
                    }
                }

                DB::connection()->getPdo()->commit();

                $user->refresh();

                return $this->returnSuccess($user->getProfile(), $this->status_success);
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                return $this->returnError($e->getMessage(), $this->status_bad_request);
            }
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function updatePassword(Request $request) {
        $input = $request->input();

        $rules = array(
            'current_password' => 'required',
            'new_password' => ['min:8', 'regex:/^(?=.*[A-Z])(?=.*(\d|[\@\%\+\!\#\$\^\?\*\&]))[a-zA-Z\d\@\%\+\!\#\$\^\?\*\&]{8,}$/', 'required', 'different:current_password'],
        );

        $messages['regex'] = 'Your password should be a minimum 8 chars, have at least 1 uppercase letter, 1 lowercase letter, and 1 number or valid special character(@, %, +, !, #, $, ^, ?, *, &)';
        $messages['different'] = 'A new password must be used.';
        if ($this->validateRequest($input, $rules, $messages)) {
            $user = Auth::guard('api')->user();

            if (!password_verify($request->input('current_password'), $user->password)) {
                return $this->returnError('Current password must be valid.', $this->status_bad_request);
            }

            try {
                DB::connection()->getPdo()->beginTransaction();

                $user->password = bcrypt($request->input('new_password'));

                $newSecret = \Illuminate\Support\Str::random(40);
                $client = $user->oauth_client;
                if ($client) {
                    $client->client_secret = $newSecret;
                    $client->save();
                }

                $oauth_user = $user->oauth_user;
                if ($oauth_user) {
                    $oauth_user->password = sha1($newSecret);
                    $oauth_user->save();
                }

                $user->save();

                DB::connection()->getPdo()->commit();
            } catch (Exception $e) {
                DB::connection()->getPdo()->rollBack();
                return $this->returnError($e->getMessage(), $this->status_bad_request);
            }

            return $this->returnSuccess('Success', $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function getAllUsers(Request $request) {
        $input = $request->input();
        $rules = array(
            'roles' => 'nullable|array',
            'roles.*' => 'string|in:'.User::getRolesToCreate(User::ROLE_SUPER_USER, true),
            'search' => 'nullable|string',
            'active' => 'nullable|boolean',
            'sort_by' => 'string|in:email,first_name,last_name,role,last_activity,active,created_at',
            'sort_order' => 'string|required_with:sort_by',
            'limit' => 'int|min:1',
            'offset' => 'int|min:0',
        );

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;
            $limit = trim($request->input('limit', 10));
            $offset = $request->input('offset') ? $request->input('offset') : 0;

            $data = UserRepository::listAll($filters, $limit, $offset);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function adminEditUser(Request $request, $id) {
        $user = User::find($id);
        if (!$user) {
            return $this->returnError("User Not Found - {$id}", $this->status_bad_request);
        }

        $input = $request->input();

        $rules = array(
            'active' => 'nullable|boolean',
            'role' => 'nullable|in:'.User::getRolesToUpdate(Auth::user()->role, true),
        );

        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();
                if ($request->input('active') !== null && $request->input('active') != $user->active) {
                    $user->active = $request->input('active') ? 1 : 0;
                }

                if ($request->input('role') && $request->input('role') != $user->role && $user->role != User::ROLE_CONSUMER) {
                    $user->role = $request->input('role');
                }

                $user->save();

                //creates empty profile record if none exists
                $user->getProfile();

                if ($user->role == User::ROLE_CONSUMER) {
                    $profile = $user->patient;

                    $integration = new MedvantxIntegration();
                    $integration->setPatient($profile, $profile->medvantx_id);
                }

                DB::connection()->getPdo()->commit();

                $user->refresh();

                return $this->returnSuccess($user->getProfile(), $this->status_success);
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                return $this->returnError($e->getMessage(), $this->status_bad_request);
            }
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }
}
