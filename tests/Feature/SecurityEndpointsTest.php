<?php

namespace Tests\Feature;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SecurityEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_deploy_endpoint_is_removed()
    {
        $response = $this->post('/api/deploy');

        $response->assertStatus(404);
    }

    public function test_custom_request_requires_authentication()
    {
        $response = $this->postJson('/api/custom_request', [
            'endpoint' => 'http://localhost/api/v1.0/login',
        ]);

        $response->assertStatus(401);
    }

    public function test_custom_request_denies_non_super_user()
    {
        $consumer = UserRepository::register([
            'first_name' => 'Test',
            'last_name' => 'Consumer',
            'email' => 'consumer@example.com',
            'role' => User::ROLE_CONSUMER,
            'password' => 'Secret123!',
            'active' => 1,
        ]);

        $this->actingAs($consumer, 'api');

        $response = $this->postJson('/api/custom_request', [
            'endpoint' => 'http://localhost/api/v1.0/login',
        ]);

        $response->assertStatus(403);
    }

    public function test_custom_request_blocks_external_hosts_even_for_super_user()
    {
        Config::set('app.url', 'http://localhost');

        $superUser = UserRepository::register([
            'first_name' => 'Super',
            'last_name' => 'User',
            'email' => 'super@example.com',
            'role' => User::ROLE_SUPER_USER,
            'password' => 'Secret123!',
            'active' => 1,
        ]);

        $this->actingAs($superUser, 'api');

        $response = $this->postJson('/api/custom_request', [
            'endpoint' => 'http://169.254.169.254/latest/meta-data/',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('error.0', 'Endpoint host is not allowed.');
    }
}
