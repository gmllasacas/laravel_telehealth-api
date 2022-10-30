<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\UserController;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class AuthAndUserControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_controller_login_validation_fails_without_credentials()
    {
        $request = Request::create('/api/v1.0/login', 'POST');
        $controller = new AuthController($request);
        $response = $controller->login($request);

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_user_controller_get_profile_and_get_all_users()
    {
        $user = UserRepository::register([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin.unit@example.com',
            'role' => User::ROLE_SUPER_USER,
            'password' => 'Secret123!',
            'active' => 1,
        ]);

        $this->actingAs($user, 'api');

        $controller = new UserController(Request::create('/api/v1.0/get_profile', 'GET'));
        $profileResponse = $controller->getProfile(Request::create('/api/v1.0/get_profile', 'GET'));
        $this->assertEquals(200, $profileResponse->getStatusCode());

        $allResponse = $controller->getAllUsers(Request::create('/api/v1.0/get_all_profiles', 'GET'));
        $this->assertEquals(200, $allResponse->getStatusCode());
    }

    public function test_partner_controller_list_for_tenant_returns_error_for_missing_tenant()
    {
        $controller = new PartnerController(Request::create('/api/v1.0/partner/list_for_tenant/missing', 'GET'));
        $response = $controller->listForTenant(Request::create('/api/v1.0/partner/list_for_tenant/missing', 'GET'), 'missing');

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_audit_log_controller_get_all_returns_200()
    {
        $controller = new AuditLogController(Request::create('/api/v1.0/audit_logs/list', 'GET'));
        $response = $controller->getAll(Request::create('/api/v1.0/audit_logs/list', 'GET'));

        $this->assertEquals(200, $response->getStatusCode());
    }
}
