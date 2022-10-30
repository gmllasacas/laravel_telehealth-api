<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Tenant;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use DB;
use Auth;

class PartnerController extends ApiController
{
	public function update(Request $request, $id) {
		$partner = User::find($id);
		if (!$partner || !in_array($partner->role, [User::ROLE_PARTNER_ADMIN, User::ROLE_PARTNER_USER])) {
			return $this->returnError("Partner Not Found - {$id}", $this->status_bad_request);
		}

		if ($partner->email == $request->input('email')) {
            $email_validation = 'required|email';
        } else {
            $email_validation = 'required|email|unique:users,email';
        }

		$input = $request->input();
		$rules = array(
			'first_name' => 'required|string',
			'last_name' => 'required|string',
			'email' => $email_validation,
			'role' => 'required|in:'.User::ROLE_PARTNER_ADMIN.','.User::ROLE_PARTNER_USER,
			'active' => 'nullable|boolean',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				foreach ($rules as $field => $rule) {
                    $partner->$field = isset($input[$field]) ? $input[$field] : $partner->$field;
				}
                $partner->save();
                $partner->refresh();

                DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess($partner->getProfile(), $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

    public function listForTenant(Request $request, $tenant_id) {
        $tenant = Tenant::find($tenant_id);
        if (!$tenant) {
            return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'search' => 'nullable|string',
            'active' => 'nullable|boolean',
            'sort_by' => 'string|in:email,first_name,last_name,role,last_activity,active,created_at',
            'sort_order' => 'string|required_with:sort_by',
            'limit' => 'int|min:1',
            'offset' => 'int|min:0',
        );

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;
            $filters['tenant_id'] = $tenant_id;
            $limit = trim($request->input('limit', 10));
            $offset = $request->input('offset') ? $request->input('offset') : 0;

            $data = UserRepository::listPartners($filters, $limit, $offset);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function requestDemoUpgrade(Request $request) {
        $user = Auth::user();
        if (!in_array($user->role, [User::ROLE_PARTNER_ADMIN]) || !$user->demo) {
            return $this->returnError("You can't request upgrade", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'phone' => 'nullable|string',
            'content' => 'required|string',
        );

        if ($this->validateRequest($input, $rules)) {
            try {
                $url = config('app.hubspot_api').'/objects/tickets?hapikey='.env('HUBSPOT_API_KEY');

                $data = [
                    'properties' => [
                        'firstname' => $user->first_name,
                        'lastname' => $user->last_name,
                        'customer_phone' => $request->input('phone') ? $request->input('phone') : $user->partner->phone,
                        'email' => $user->email,
                        'content' => $request->input('content'),
                        'company_name' => $user->tenant ? $user->tenant->name : null,
                        'hs_pipeline_stage' => "1",
                        'hs_ticket_category' => "PARTNER_DEMO_UPGRADE",
                    ]
                ];
                $data = json_encode($data);
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($ch, CURLOPT_POST, TRUE);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    "Content-Type: application/json",
                ));
                $result = curl_exec($ch);
                curl_close($ch);
                $result = json_decode($result, true);
            } catch (\Exception $e) {
                return $this->returnError($e->getMessage(), $this->status_bad_request);
            }

            if (isset($result['status']) && $result['status'] == 'error') {
                return $this->returnError($result['message'], $this->status_bad_request);
            }

            return $this->returnSuccess('Success', $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function updateDemoToLife(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user || !$user->demo || $user->role != User::ROLE_PARTNER_ADMIN) {
            return $this->returnError("Partner Not Found or not Demo", $this->status_bad_request);
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            $user->demo = 0;
            $user->save();

            $tenant = $user->tenant;
            $tenant->demo = 0;
            $tenant->save();

            foreach ($tenant->sites as $site) {
                $site->demo = 0;
                $site->access_code = null;
                $site->save();
            }

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        return $this->returnSuccess('Success', $this->status_success);
    }

    public function onboardingTour(Request $request) {
        $user = Auth::user();
        $partner = $user->partner;
        if (!$partner && in_array($user->role, [User::ROLE_PARTNER_ADMIN, User::ROLE_PARTNER_USER])) {
            $partner = Partner::create(['id' => $user->id]);
        } elseif (!$partner) {
            return $this->returnError("Only partner users allowed", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'onboarding_tour' => 'required|json',
        );

        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $partner->onboarding_tour = $request->input('onboarding_tour');
                $partner->save();

                DB::connection()->getPdo()->commit();
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                return $this->returnError($e->getMessage(), $this->status_bad_request);
            }

            return $this->returnSuccess($user->getProfile(), $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }
}
