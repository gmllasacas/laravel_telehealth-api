<?php

namespace App\Providers;

use App\Models\Impersonate;
use App\Models\OauthAccessToken;
use Illuminate\Support\ServiceProvider;
use OAuth2;
use Illuminate\Support\Facades\App;
use App\Models\OauthClient;
use Illuminate\Support\Facades\Config;
use Auth;

class ApiAuthServiceProvider extends ServiceProvider
{
    /**
     * Boot the authentication services for the application.
     *
     * @return void
     */
    public function boot()
    {
        // Here you may define how you wish users to be authenticated for your Lumen
        // application. The callback which receives the incoming request instance
        // should return either a User instance or null. You're free to obtain
        // the User instance via an API token or any other method necessary.
        $storage = new OAuth2\Storage\Pdo(App::make('db')->getPdo());
        // Pass a storage object or array of storage objects to the OAuth2 server class
        $server = new OAuth2\Server($storage, array(
        		'access_lifetime' => 60 * 15,
        		'refresh_token_lifetime' => 60 * 60 * 24 * 30,
        ));
        $server->addGrantType(new OAuth2\GrantType\ClientCredentials($storage));
        $server->addGrantType(new OAuth2\GrantType\RefreshToken($storage));
        $server->addGrantType(new OAuth2\GrantType\UserCredentials($storage));

        Config::set('oauth_server', $server);

		$request = OAuth2\Request::createFromGlobals();
		if ($server->getAccessTokenData($request)) {
			//retrieve current user object by the token
			$token = $server->getAccessTokenData($request);

			$client = OauthClient::find($token['client_id']);
			$user = $client->user;

			Auth::guard('api')->onceUsingId($user->id);

			$impersonate = Impersonate::getOneBy('access_token', $token['access_token']);
			if ($impersonate) {
                Auth::user()->impersonate_by = $impersonate->user_id;
            }

			$user->last_activity = date('Y-m-d H:i:s');
			$user->save();
		}
    }
}
