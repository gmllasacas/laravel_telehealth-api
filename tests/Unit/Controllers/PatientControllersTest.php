<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\LimboListController;
use App\Http\Controllers\PatientAddressController;
use App\Http\Controllers\PatientAllergyController;
use App\Http\Controllers\PatientCardController;
use App\Http\Controllers\PatientCommunicationPrefController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientMedicalConditionController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class PatientControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_controller_get_all_and_missing_get()
    {
        $controller = new PatientController(Request::create('/api/v1.0/patients', 'GET'));
        $this->assertEquals(200, $controller->getAll(Request::create('/api/v1.0/patients', 'GET'))->getStatusCode());
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/patient/missing', 'GET'), 'missing')->getStatusCode());
    }

    public function test_patient_address_controller_returns_error_for_missing_patient()
    {
        $controller = new PatientAddressController(Request::create('/api/v1.0/patient/missing/addresses', 'GET'));
        $this->assertEquals(400, $controller->getAll(Request::create('/api/v1.0/patient/missing/addresses', 'GET'), 'missing')->getStatusCode());
    }

    public function test_patient_allergy_controller_returns_error_for_missing_patient()
    {
        $controller = new PatientAllergyController(Request::create('/api/v1.0/patient/missing/allergies', 'GET'));
        $this->assertEquals(400, $controller->getPatientAllergies(Request::create('/api/v1.0/patient/missing/allergies', 'GET'), 'missing')->getStatusCode());
    }

    public function test_patient_card_controller_returns_error_for_missing_patient()
    {
        $controller = new PatientCardController(Request::create('/api/v1.0/patient/missing/cc', 'GET'));
        $this->assertEquals(400, $controller->getAll(Request::create('/api/v1.0/patient/missing/cc', 'GET'), 'missing')->getStatusCode());
    }

    public function test_patient_communication_pref_controller_returns_error_for_missing_patient()
    {
        $controller = new PatientCommunicationPrefController(Request::create('/api/v1.0/patient/missing/communicationpreference', 'GET'));
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/patient/missing/communicationpreference', 'GET'), 'missing')->getStatusCode());
    }

    public function test_patient_medical_condition_controller_returns_error_for_missing_patient()
    {
        $controller = new PatientMedicalConditionController(Request::create('/api/v1.0/patient/missing/medicalconditions', 'GET'));
        $this->assertEquals(400, $controller->getPatientMedicalConditions(Request::create('/api/v1.0/patient/missing/medicalconditions', 'GET'), 'missing')->getStatusCode());
    }

    public function test_limbo_list_controller_list_patients_and_search_matches()
    {
        $controller = new LimboListController(Request::create('/api/v1.0/limbo/list_patients', 'GET'));
        $this->assertEquals(200, $controller->listPatients(Request::create('/api/v1.0/limbo/list_patients', 'GET'))->getStatusCode());
        $this->assertEquals(200, $controller->searchMatches(Request::create('/api/v1.0/limbo/list_matches', 'GET'))->getStatusCode());
    }
}
