<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\AllergyController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\DrugController;
use App\Http\Controllers\DrugStyleController;
use App\Http\Controllers\DrugUIParamsController;
use App\Http\Controllers\MedicalConditionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShippingMethodController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class CatalogAndDrugControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_controller_get_all_no_auth_and_missing_get()
    {
        $controller = new ProductController(Request::create('/api/v1.0/products', 'GET'));
        $this->assertEquals(200, $controller->getAllNoAuth(Request::create('/api/v1.0/products', 'GET'))->getStatusCode());
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/product/missing', 'GET'), 'missing')->getStatusCode());
    }

    public function test_drug_controller_get_all_and_missing_get()
    {
        $controller = new DrugController(Request::create('/api/v1.0/drug/all', 'GET'));
        $this->assertEquals(200, $controller->getAll(Request::create('/api/v1.0/drug/all', 'GET'))->getStatusCode());
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/drug/missing', 'GET'), 'missing')->getStatusCode());
    }

    public function test_drug_style_controller_returns_error_for_missing_tenant_or_drug()
    {
        $controller = new DrugStyleController(Request::create('/api/v1.0/tenant/t1/drug/d1/style', 'GET'));
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/tenant/t1/drug/d1/style', 'GET'), 't1', 'd1')->getStatusCode());
    }

    public function test_drug_ui_params_controller_returns_error_for_missing_tenant_or_drug()
    {
        $controller = new DrugUIParamsController(Request::create('/api/v1.0/tenant/t1/drug/d1/blocks', 'GET'));
        $this->assertEquals(400, $controller->getAll(Request::create('/api/v1.0/tenant/t1/drug/d1/blocks', 'GET'), 't1', 'd1')->getStatusCode());
    }

    public function test_shipping_method_controller_get_all_and_missing_get()
    {
        $controller = new ShippingMethodController(Request::create('/api/v1.0/shippingmethod', 'GET'));
        $this->assertEquals(200, $controller->getAll(Request::create('/api/v1.0/shippingmethod', 'GET'))->getStatusCode());
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/shippingmethod/missing', 'GET'), 'missing')->getStatusCode());
    }

    public function test_allergy_controller_get_all_and_missing_get()
    {
        $controller = new AllergyController(Request::create('/api/v1.0/allergies', 'GET'));
        $this->assertEquals(200, $controller->getAll(Request::create('/api/v1.0/allergies', 'GET'))->getStatusCode());
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/allergies/missing', 'GET'), 'missing')->getStatusCode());
    }

    public function test_medical_condition_controller_get_all_and_missing_get()
    {
        $controller = new MedicalConditionController(Request::create('/api/v1.0/medicalconditions', 'GET'));
        $this->assertEquals(200, $controller->getAll(Request::create('/api/v1.0/medicalconditions', 'GET'))->getStatusCode());
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/medicalconditions/missing', 'GET'), 'missing')->getStatusCode());
    }

    public function test_discount_controller_get_validates_request()
    {
        $controller = new DiscountController(Request::create('/api/v1.0/tenant/discount', 'POST'));
        $this->assertEquals(400, $controller->get(Request::create('/api/v1.0/tenant/discount', 'POST'))->getStatusCode());
    }
}
