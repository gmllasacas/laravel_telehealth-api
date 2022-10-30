<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Factory as Auth;
use OAuth2;
use Illuminate\Support\Facades\App;
use App\Models\OauthClient;
use Illuminate\Support\Facades\Config;

class GuestAuthenticate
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
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
		if ($this->auth->guard('api')->guest()) {
			$header = $request->header('Authorization') ? str_replace('Bearer', '', $request->header('Authorization')) : $request->header('Authorization');
			$guest_token = $header ? $header : $request->input('guest_token');

			if ($guest_token != env('GUEST_TOKEN')) {
				$response = array(
					'error' => 'Guest Permission denied.',
					'status' => 401,
				);
				return response()->json($response, 401);
			}
		}

		return $next($request);
	}
}
