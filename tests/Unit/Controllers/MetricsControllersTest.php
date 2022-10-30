<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\Metrics\MetricsPartnersController;
use App\Http\Controllers\Metrics\MetricsPatientsController;
use App\Http\Controllers\Metrics\MetricsProductsController;
use App\Http\Controllers\Metrics\MetricsTransfersController;
use App\Http\Controllers\MetricsController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class MetricsControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_metrics_controller_can_be_instantiated()
    {
        $controller = new MetricsController(Request::create('/api/v1.0/metrics', 'GET'));
        $this->assertInstanceOf(MetricsController::class, $controller);
    }

    public function test_metrics_partners_controller_returns_200()
    {
        $controller = new MetricsPartnersController(Request::create('/api/v1.0/metrics/partners/total', 'GET'));
        $this->assertEquals(200, $controller->getTotalPartners(Request::create('/api/v1.0/metrics/partners/total', 'GET'))->getStatusCode());
        $this->assertEquals(200, $controller->getTotalNewPartnersLastWeek()->getStatusCode());
        $this->assertEquals(200, $controller->getTotalNewPartnersLastMonth()->getStatusCode());
    }

    public function test_metrics_patients_controller_returns_200()
    {
        $controller = new MetricsPatientsController(Request::create('/api/v1.0/metrics/patients/total', 'GET'));
        $this->assertEquals(200, $controller->getTotalPatients(Request::create('/api/v1.0/metrics/patients/total', 'GET'))->getStatusCode());
        $this->assertEquals(200, $controller->getTotalNewPatientsLastWeek()->getStatusCode());
        $this->assertEquals(200, $controller->getTotalNewPatientsLastMonth()->getStatusCode());
    }

    public function test_metrics_products_controller_returns_200()
    {
        $controller = new MetricsProductsController(Request::create('/api/v1.0/metrics/products/sold/total', 'GET'));
        $this->assertEquals(200, $controller->getTotalSoldProducts(Request::create('/api/v1.0/metrics/products/sold/total', 'GET'))->getStatusCode());
        $this->assertEquals(200, $controller->getTotalSoldProductsLastWeek(Request::create('/api/v1.0/metrics/products/sold/total_last_week', 'GET'))->getStatusCode());
    }

    public function test_metrics_transfers_controller_returns_200()
    {
        $controller = new MetricsTransfersController(Request::create('/api/v1.0/metrics/products/transfers/total', 'GET'));
        $this->assertEquals(200, $controller->getTotalTransfers(Request::create('/api/v1.0/metrics/products/transfers/total', 'GET'))->getStatusCode());
        $this->assertEquals(200, $controller->getTotalTransfersLastWeek()->getStatusCode());
    }
}
