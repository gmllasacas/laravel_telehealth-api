<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Impersonate;
use App\Models\LimboList;
use App\Models\OauthAccessToken;
use App\Models\OauthRefreshToken;
use App\Models\Partner;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Tenant;
use App\Repositories\UserRepository;
use GenieMD\GenieMD;
use Illuminate\Http\Request;
use MedvantxIntegration\MedvantxIntegration;
use OAuth2;
use App\Models\User;
use OAuth2\Response as BridgeResponse;
use DB;
use Str;
use Auth;

class AuthController extends ApiController
{
    public function login(Request $request)
    {
        $input = $request->input();

        $rules = array(
            'email' => 'required',
            'password' => 'required',
            'get_refresh' => 'boolean',
        );

        if ($this->validateRequest($input, $rules)) {
            $email = $input['email'];
            $password = $input['password'];
            $user = UserRepository::checkIfLoginValid($email, $password);
            if (gettype($user) == 'object' && get_class($user) == 'App\Models\User') {
                try {
                    DB::connection()->getPdo()->beginTransaction();

                    $genieMd = new GenieMD();
                    if ($user->role == User::ROLE_CONSUMER) {
                        $genieMd = new GenieMD();
                        $genieMd->login($email, $user->genieMDPassGenerate());

                        if (!$genieMd->getToken()) {
                            $genieMd->register($email, $user->genieMDPassGenerate(), $user);
                        }
                    }

                    $client = $user->oauth_client;
                    $client_request = [
                        'client_id' => $client->client_id,
                        'client_secret' => $client->client_secret,
                        'grant_type' => 'client_credentials',
                    ];

                    if ($request->input('get_refresh')) {
                        $client_request['grant_type'] = 'password';
                        $client_request['username'] = $client->client_id;
                        $client_request['password'] = $client->client_secret;
                    }

                    $user->last_activity = date('Y-m-d H:i:s');
                    $user->save();

                    if ($user->role == User::ROLE_CONSUMER) {
                        AuditLog::createLog(
                            AuditLog::TYPE_PATIENT_SIGNIN,
                            [],
                            $user->id
                        );
                    }

                    $request->merge($client_request);
                    $request = OAuth2\HttpFoundationBridge\Request::createFromRequest($request);

                    DB::connection()->getPdo()->commit();

                    /** @var OAuth2\Response $response */
                    $response = $this->server->handleTokenRequest($request);
                    $response->setParameter('geniemd_token', $genieMd->getToken());
                    return $this->oauthResponse($response);
                } catch (\Exception $e) {
                    DB::connection()->getPdo()->rollBack();
                    return $this->returnError($e->getMessage(), $this->status_bad_request);
                }
            } else {
                $error = 'Wrong user credentials.';
                //no password set error
                if ($user == 13) {
                    $item = User::getOneBy('email', $email);

                    if (!$item->reset_password) {
                        $reset_hash = sha1(Str::random(20) . time());
                        $item->reset_password = $reset_hash;
                        $item->save();
                    }

                    $url = $item->role == User::ROLE_CONSUMER ? env('ECOMMERCE_PORTAL_BASE_URL') : env('MANUFACTURER_PORTAL_BASE_URL');
                    $tpl_data = [
                        'reset_password' => $item->reset_password,
                        'url' => $url,
                        'user' => $item,
                    ];

                    sendEmail($item->email, 'We need you to update your password', 'update_pass_request', $tpl_data);
                }

                return $this->returnError($error, $this->status_bad_request, $user);
            }
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function refreshToken(Request $request)
    {
        $refresh_token = $request->input('refresh_token');
        $token = OauthRefreshToken::find($refresh_token);

        if (!$token || ($token->expires && strtotime($token->expires) < time())) {
            if ($token) {
                $token->delete();
            }
            return $this->returnError('refresh_token is invalid.', $this->status_bad_request);
        }

        $client = $token->client;
        //$client_request = [
        //    'client_id'     => $client->client_id,
        //    'client_secret' => $client->client_secret,
        //];
        //
        //$client_request['grant_type'] = 'refresh_token';

        $client_request = [
            'client_id' => $client->client_id,
            'client_secret' => $client->client_secret,
            'grant_type' => 'client_credentials',
        ];

        $client_request['grant_type'] = 'password';
        $client_request['username'] = $client->client_id;
        $client_request['password'] = $client->client_secret;

        $token->delete();

        $request->merge($client_request);
        $request = OAuth2\HttpFoundationBridge\Request::createFromRequest($request);

        /** @var OAuth2\Response $response */
        $response = $this->server->handleTokenRequest($request);

        return $this->oauthResponse($response);
    }

    public function register(Request $request)
    {
        if (Auth::user()) {
            $roles = User::getRolesToCreate(Auth::user()->role, true);

            if (!$roles) {
                return $this->returnError('No permissions to create users.', $this->status_bad_request);
            }
        } else {
            $roles = User::selfRegisterRoles(true);
        }

        $input = $request->input();

        $for_tenant = [
            User::ROLE_PARTNER_ADMIN, User::ROLE_PARTNER_USER,
            User::ROLE_CONSUMER,
        ];
        $for_tenant = implode(',', $for_tenant);

        $rules = array(
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|unique:users,email|email',
            'role' => 'required|in:' . $roles,
            'zendesk_id' => 'nullable|string',
            'date_of_birth' => 'required_if:role,' . User::ROLE_CONSUMER . '|date|date_format:Y-m-d',
            'zip_code' => 'required_if:role,' . User::ROLE_CONSUMER . '|string|max:5',
            'show_onboarding_step3' => 'nullable|boolean',
            'show_onboarding_step4' => 'nullable|boolean',
            'demo' => 'nullable|boolean',
            'site_url' => 'nullable|url',
            'phone' => 'nullable|string',
        );

        if (Auth::guest()) {
            $rules['password'] = ['min:8', 'regex:/^(?=.*[A-Z])(?=.*(\d|[\@\%\+\!\#\$\^\?\*\&]))[a-zA-Z\d\@\%\+\!\#\$\^\?\*\&]{8,}$/', 'required'];
            $rules['tenant_id'] = 'required_if:role,' . User::ROLE_CONSUMER . '|exists:tenants,id';
            $rules['tenant_name'] = 'unique:tenants,name|required_if:role,' . User::ROLE_PARTNER_ADMIN;
        } else {
            $rules['password'] = ['min:8', 'regex:/^(?=.*[A-Z])(?=.*(\d|[\@\%\+\!\#\$\^\?\*\&]))[a-zA-Z\d\@\%\+\!\#\$\^\?\*\&]{8,}$/', 'nullable'];
            if (!$request->input('tenant_name')) {
                $rules['tenant_id'] = 'required_if:role,' . $for_tenant . '|exists:tenants,id';
            }
        }

        $messages['regex'] = 'Your password should be a minimum 8 chars, have at least 1 uppercase letter, 1 lowercase letter, and 1 number or valid special character(@, %, +, !, #, $, ^, ?, *, &)';
        $messages['unique'] = 'This :attribute already exists.';
        if ($this->validateRequest($input, $rules, $messages)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                if (Auth::guest()) {
                    $input['active'] = 0;
                    $input['verification_code'] = sha1(Str::random(20) . time());

                    if ($input['role'] == User::ROLE_PARTNER_ADMIN) {
                        $input['demo'] = 1;
                    }
                }

                $user = UserRepository::register($input);

                if ($user->demo && !in_array($user->role, [User::ROLE_PARTNER_ADMIN])) {
                    $user->demo = 0;
                    $user->save();
                }

                $input['id'] = $user->id;
                if ($input['role'] == User::ROLE_CONSUMER) {
                    $patient = Patient::create($input);

                    $limbo = LimboList::getFullMatch(
                        $user->first_name,
                        $user->last_name,
                        $patient->date_of_birth,
                        $patient->zip_code
                    );

                    if ($limbo) {
                        $patient->medvantx_id = $limbo->medvantx_id;
                        $patient->save();

                        Prescription::setPatientByLimbo($limbo->id, $patient->id);

                        $limbo->delete();
                    }

                    $integration = new MedvantxIntegration();
                    $integration->setPatient($patient, $patient->medvantx_id);
                } elseif (in_array($input['role'], [User::ROLE_PARTNER_ADMIN, User::ROLE_PARTNER_USER])) {
                    Partner::create($input);

                    if ($request->input('tenant_name')) {
                        $tenant = Tenant::create(['enabled' => 1, 'name' => $input['tenant_name'], 'demo' => 1]);
                        $user->tenant_id = $tenant->id;
                        $user->save();

                        $tenant->generateDemoData();
                    }
                }

                if (Auth::user()) {
                    $reset_hash = sha1(Str::random(20) . time());
                    $user->reset_password = $reset_hash;
                    $user->active = 0;
                    $user->save();

                    $reset_password = $user->reset_password;

                    $url = $user->role == User::ROLE_CONSUMER ? env('ECOMMERCE_PORTAL_BASE_URL') : env('MANUFACTURER_PORTAL_BASE_URL');
                    $tpl_data = [
                        'reset_password' => $reset_password,
                        'url' => $url,
                        'user' => $user,
                    ];
                    if ($user->email) {
                        sendEmail($user->email, 'Set your password', 'set_password', $tpl_data);
                    }
                }

                if (Auth::guest()) {
                    $input['active'] = 0;
                    $input['verification_code'] = sha1(Str::random(20) . time());

                    if ($request->input('site_url')) {
                        $url = $request->input('site_url');
                    } else {
                        $url = $user->role == User::ROLE_CONSUMER ? env('ECOMMERCE_PORTAL_BASE_URL') : env('MANUFACTURER_PORTAL_BASE_URL');
                    }
                    sendEmail($user->email, 'Confirm email', 'verify_email', [
                        'user' => $user,
                        'url' => $url,
                    ]);

                    if ($user->role == User::ROLE_CONSUMER) {
                        $genieMd = new GenieMD();
                        $genieMd->register($user->email, $user->genieMDPassGenerate(), $user);
                    }
                }

                DB::connection()->getPdo()->commit();

                return $this->returnSuccess('Success', $this->status_success);
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                return $this->returnError($e->getMessage(), $this->status_bad_request);
            }
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function verify(Request $request)
    {
        $code = $request->input('verification_code');
        $user = User::getOneBy('verification_code', $code);

        if (!$user) {
            return $this->returnError('Your account has already been verified.', $this->status_bad_request);
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            $user->verification_code = null;
            $user->active = 1;
            $user->save();

            $url = $user->role == User::ROLE_CONSUMER ? env('ECOMMERCE_PORTAL_BASE_URL') : env('MANUFACTURER_PORTAL_BASE_URL');
            sendEmail($user->email, 'New Account', 'new_account', [
                'user' => $user,
                'url' => $url,
            ]);

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        return $this->returnSuccess('Success', $this->status_success);
    }

    public function forgotPassword(Request $request)
    {
        $input = $request->input();
        $rules = array(
            'email' => 'required|exists:users,email',
            'site_url' => 'nullable|url',
        );

        if (!$this->validateRequest($input, $rules)) {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }

        $email = $input['email'];
        $user = User::getOneBy('email', $email);

        $reset_hash = sha1(Str::random(20) . time());
        $user->reset_password = $reset_hash;
        $user->save();

        $reset_password = $user->reset_password;

        if ($request->input('site_url')) {
            $url = $request->input('site_url');
        } else {
            $url = $user->role == User::ROLE_CONSUMER ? env('ECOMMERCE_PORTAL_BASE_URL') : env('MANUFACTURER_PORTAL_BASE_URL');
        }
        $tpl_data = [
            'reset_password' => $reset_password,
            'url' => $url,
            'user' => $user,
        ];
        if ($user->email) {
            sendEmail($user->email, 'Reset your password', 'forgot_password', $tpl_data);
        }

        return $this->returnSuccess("Success", $this->status_success);
    }

    public function resetPassword(Request $request)
    {
        $input = $request->input();
        $rules = array(
            'password' => ['min:8', 'regex:/^(?=.*[A-Z])(?=.*(\d|[\@\%\+\!\#\$\^\?\*\&]))[a-zA-Z\d\@\%\+\!\#\$\^\?\*\&]{8,}$/', 'required'],
            'hash'     => 'required|exists:users,reset_password',
        );

        $messages['regex'] = 'Your password should be a minimum 8 chars, have at least 1 uppercase letter, 1 lowercase letter, and 1 number or valid special character(@, %, +, !, #, $, ^, ?, *, &)';
        if (!$this->validateRequest($input, $rules, $messages)) {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }

        $hash = $input['hash'];
        $password = $input['password'];
        $user = User::getOneBy('reset_password', $hash);

        if (password_verify($password, $user->password)) {
            return $this->returnError('The new password and current password must be different.', $this->status_bad_request);
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            $user->password = bcrypt($password);
            $user->reset_password = null;
            $user->active = 1;
            $user->save();

            $newSecret = Str::random(40);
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

            DB::connection()->getPdo()->commit();
        } catch (Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        return $this->returnSuccess("Success", $this->status_success);
    }

    public function impersonate(Request $request)
    {
        $input = $request->input();

        $rules = array(
            'user_id' => 'required|exists:users,id',
        );

        if ($this->validateRequest($input, $rules)) {
            $user = User::find($request->input('user_id'));
            if (Auth::user()->cant('impersonate', $user)) {
                return $this->returnError("Access denied to impersonate", $this->status_bad_request);
            }
            if (!$user->password) {
                return $this->returnError("Access denied. Patient didn't reset password yet.", $this->status_bad_request);
            }

            $genieMd = new GenieMD();
            if ($user->role == User::ROLE_CONSUMER) {
                $genieMd = new GenieMD();
                $genieMd->login($user->email, $user->genieMDPassGenerate());

                if (!$genieMd->getToken()) {
                    $genieMd->register($user->email, $user->genieMDPassGenerate(), $user);
                }
            }

            $client = $user->oauth_client;
            $client_request = [
                'client_id' => $client->client_id,
                'client_secret' => $client->client_secret,
                'grant_type' => 'password',
                'username' => $client->client_id,
                'password' => $client->client_secret,
            ];

            $request->merge($client_request);
            $request = OAuth2\HttpFoundationBridge\Request::createFromRequest($request);

            /** @var OAuth2\Response $response */
            $response = $this->server->handleTokenRequest($request);
            $response->setParameter('geniemd_token', $genieMd->getToken());

            Impersonate::create(['user_id' => Auth::user()->id, 'access_token' => $response->getParameter('access_token')]);
            AuditLog::createLog(AuditLog::TYPE_IMPERSONATE, ['impersonate_user_id' => $user->id]);

            return $this->oauthResponse($response);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    private function oauthResponse(OAuth2\Response $response)
    {
        return response()->json(
            $response->getParameters(),
            $response->getStatusCode(),
            $response->getHttpHeaders()
        );
    }
}
