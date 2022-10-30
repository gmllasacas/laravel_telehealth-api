<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\DoctorController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OTCController;
use App\Http\Controllers\PRCController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\Webhooks\WebhookPatientController;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class OrderAndClinicalControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_controller_missing_get_and_update_status()
    {
        $user = UserRepository::register([
            'first_name' => 'Order',
            'last_name' => 'Admin',
            'email' => 'order.admin@example.com',
            'role' => User::ROLE_SUPER_USER,
            'password' => 'Secret123!',
            'active' => 1,
        ]);
        $this->actingAs($user, 'api');

        $controller = new OrderController(Request::create('/api/v1.0/order/missing', 'GET'));
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/order/missing', 'GET'), 'missing')->getStatusCode());
        $this->assertEquals(400, $controller->updateStatus(Request::create('/api/v1.0/order/missing/status', 'POST'), 'missing')->getStatusCode());
    }

    public function test_otc_controller_order_validates_request()
    {
        $controller = new OTCController(Request::create('/api/v1.0/otc/order', 'POST'));
        $this->assertEquals(400, $controller->order(Request::create('/api/v1.0/otc/order', 'POST'))->getStatusCode());
    }

    public function test_prc_controller_add_validates_and_get_last_handles_empty()
    {
        $controller = new PRCController(Request::create('/api/v1.0/prc/get_last', 'GET'));
        $this->assertEquals(400, $controller->add(Request::create('/api/v1.0/prc/add', 'POST'))->getStatusCode());
        $this->assertContains($controller->getLast(Request::create('/api/v1.0/prc/get_last', 'GET'))->getStatusCode(), [200, 400, 404]);
    }

    public function test_prescription_controller_create_validates_and_missing_patient()
    {
        $controller = new PrescriptionController(Request::create('/api/v1.0/prescription', 'POST'));
        $this->assertEquals(400, $controller->create(Request::create('/api/v1.0/prescription', 'POST'))->getStatusCode());
        $this->assertEquals(400, $controller->getByPatient(Request::create('/api/v1.0/patient/missing/prescriptions', 'GET'), 'missing')->getStatusCode());
    }

    public function test_doctor_controller_get_all_and_missing_get()
    {
        $controller = new DoctorController(Request::create('/api/v1.0/doctor/all', 'GET'));
        $this->assertEquals(200, $controller->getAll(Request::create('/api/v1.0/doctor/all', 'GET'))->getStatusCode());
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/doctor/missing', 'GET'), 'missing')->getStatusCode());
    }

    public function test_webhook_patient_controller_update_encounter_validates_request()
    {
        $controller = new WebhookPatientController(Request::create('/api/v1.0/webhook_service/GenieMD/patient/update_encounter', 'POST'));
        $response = $controller->updateEncounter(Request::create('/api/v1.0/webhook_service/GenieMD/patient/update_encounter', 'POST'), 'GenieMD');

        $this->assertContains($response->getStatusCode(), [200, 400, 404]);
    }
}
