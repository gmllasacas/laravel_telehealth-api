<?php

namespace Tests\Feature;

use App\Models\OauthRefreshToken;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuthAndUserSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_geniemd_password_is_random_encrypted_and_hidden()
    {
        $user = UserRepository::register([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane.doe@example.com',
            'role' => User::ROLE_CONSUMER,
            'password' => 'Secret123!',
            'active' => 1,
        ]);

        $plain = $user->genieMDPassGenerate();

        $this->assertNotEmpty($plain);
        $this->assertNotEquals('Pv1' . substr(md5($user->email), 0, 10), $plain);

        $user->refresh();
        $this->assertSame($plain, Crypt::decryptString($user->geniemd_password));
        $this->assertSame($plain, $user->genieMDPassGenerate());
        $this->assertArrayNotHasKey('geniemd_password', $user->toArray());
        $this->assertArrayNotHasKey('password', $user->toArray());
    }

    public function test_user_registration_decouples_oauth_client_secret_from_password()
    {
        $user = UserRepository::register([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john.smith@example.com',
            'role' => User::ROLE_CONSUMER,
            'password' => 'Secret123!',
            'active' => 1,
        ]);

        $client = $user->oauth_client;
        $oauthUser = $user->oauth_user;

        $this->assertNotNull($client);
        $this->assertNotNull($oauthUser);
        $this->assertNotEquals($user->password, $client->client_secret);
        $this->assertSame(40, strlen($client->client_secret));
        $this->assertSame(sha1($client->client_secret), $oauthUser->password);
    }

    public function test_refresh_token_rejects_expired_token()
    {
        $user = UserRepository::register([
            'first_name' => 'Expired',
            'last_name' => 'Token',
            'email' => 'expired@example.com',
            'role' => User::ROLE_CONSUMER,
            'password' => 'Secret123!',
            'active' => 1,
        ]);

        $tokenValue = 'expired_refresh_token_1234567890';
        DB::table('oauth_refresh_tokens')->insert([
            'refresh_token' => $tokenValue,
            'client_id' => $user->oauth_client->client_id,
            'user_id' => $user->id,
            'expires' => date('Y-m-d H:i:s', time() - 3600),
            'scope' => '',
        ]);

        $response = $this->postJson('/api/v1.0/refresh_token', [
            'refresh_token' => $tokenValue,
        ]);

        $response->assertStatus(400)
            ->assertJsonPath('error.0', 'refresh_token is invalid.');

        $this->assertNull(OauthRefreshToken::find($tokenValue));
    }
}
