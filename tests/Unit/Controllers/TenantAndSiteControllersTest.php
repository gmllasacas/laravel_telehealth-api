<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\InsightController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SiteProductController;
use App\Http\Controllers\SiteStyleController;
use App\Http\Controllers\SiteUIParamsController;
use App\Http\Controllers\TenantController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class TenantAndSiteControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_controller_get_all_and_missing_tenant()
    {
        $controller = new TenantController(Request::create('/api/v1.0/tenant/all', 'GET'));

        $allResponse = $controller->getAllTenants(Request::create('/api/v1.0/tenant/all', 'GET'));
        $this->assertEquals(200, $allResponse->getStatusCode());

        $missingResponse = $controller->getTenant(Request::create('/api/v1.0/tenant/missing', 'GET'), 'missing');
        $this->assertEquals(400, $missingResponse->getStatusCode());
    }

    public function test_site_controller_returns_error_for_missing_tenant()
    {
        $controller = new SiteController(Request::create('/api/v1.0/tenant/missing/sites', 'GET'));
        $response = $controller->getAllSites(Request::create('/api/v1.0/tenant/missing/sites', 'GET'), 'missing');

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_site_product_controller_returns_error_for_missing_site()
    {
        $controller = new SiteProductController(Request::create('/api/v1.0/tenant/t1/site/s1/products', 'GET'));
        $response = $controller->getAll(Request::create('/api/v1.0/tenant/t1/site/s1/products', 'GET'), 't1', 's1');

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_site_style_controller_returns_error_for_missing_site()
    {
        $controller = new SiteStyleController(Request::create('/api/v1.0/tenant/t1/site/s1/style', 'GET'));
        $response = $controller->get(Request::create('/api/v1.0/tenant/t1/site/s1/style', 'GET'), 't1', 's1');

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_site_ui_params_controller_returns_error_for_missing_site()
    {
        $controller = new SiteUIParamsController(Request::create('/api/v1.0/tenant/t1/site/s1/blocks', 'GET'));
        $response = $controller->getAll(Request::create('/api/v1.0/tenant/t1/site/s1/blocks', 'GET'), 't1', 's1');

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_insight_controller_validates_summary_dates()
    {
        $controller = new InsightController(Request::create('/api/v1.0/tenant/t1/patientsummary', 'GET'));
        $response = $controller->getPatientSummary(Request::create('/api/v1.0/tenant/t1/patientsummary', 'GET'), 't1');

        $this->assertEquals(400, $response->getStatusCode());
    }
}
