<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Auth\Factory as Auth;
use OAuth2;
use Illuminate\Support\Facades\App;
use App\Models\OauthClient;
use Illuminate\Support\Facades\Config;

class ApiAuthenticate
{
    /**
     * The authentication guard factory instance.
     *
     * @var \Illuminate\Contracts\Auth\Factory
     */
    protected $auth;

    /**
     * Create a new middleware instance.
     *
     * @param  \Illuminate\Contracts\Auth\Factory  $auth
     * @return void
     */
    public function __construct(Auth $auth)
    {
        $this->auth = $auth;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $scope
     * @return mixed
     */
    public function handle($request, Closure $next, string $scope = null)
    {
		if ($this->auth->guard('api')->guest()) {
			$response = array(
				'error' => 'Permission denied.',
				'status' => 401,
			);
			return response()->json($response, 401);
		}

		$user = $this->auth->guard('api')->user();
		if (!$user->active) {
            $response = array(
                'error' => 'Permission denied.',
                'status' => 401,
            );
            return response()->json($response, 401);
        }

		if ($scope && $user->role != User::ROLE_SUPER_USER) {
			$configs = Config::get('scopes.' . $user->role);

			if (!in_array($scope, $configs)) {
				$response = array(
					'error' => 'Permission denied.',
					'status' => 401,
				);

				return response()->json($response, 401);
			}
		}


		return $next($request);
	}
}
