<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NPIController;
use App\Http\Controllers\PdfController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class BaseAndUtilityControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_base_controller_can_be_instantiated()
    {
        $controller = new Controller();
        $this->assertInstanceOf(Controller::class, $controller);
    }

    public function test_api_controller_validate_request()
    {
        $controller = new ApiController(Request::create('/', 'GET'));

        $this->assertTrue($controller->validateRequest(['name' => 'Test'], ['name' => 'required|string']));
        $this->assertFalse($controller->validateRequest([], ['name' => 'required|string']));
    }

    public function test_docs_controller_logout_redirects()
    {
        $controller = new DocsController();
        $response = $controller->logout(Request::create('/docs_logout', 'GET'));

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function test_domain_controller_returns_error_when_domain_missing()
    {
        $controller = new DomainController(Request::create('/api/v1.0/site', 'GET'));
        $response = $controller->getDomainInfo(Request::create('/api/v1.0/site', 'GET'));

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_pdf_controller_generate_validates_request()
    {
        $controller = new PdfController(Request::create('/api/v1.0/pdf/generate', 'POST'));
        $response = $controller->generate(Request::create('/api/v1.0/pdf/generate', 'POST'));

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_npi_controller_search_doctors_validates_request()
    {
        $controller = new NPIController(Request::create('/api/v1.0/npi/search_doctors', 'GET'));
        $response = $controller->searchDoctors(Request::create('/api/v1.0/npi/search_doctors', 'GET'));

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_media_controller_get_demo_images_and_upload_validation()
    {
        $controller = new MediaController(Request::create('/api/v1.0/demo_medias/search', 'GET'));
        $demoResponse = $controller->getDemoImages(Request::create('/api/v1.0/demo_medias/search', 'GET'));
        $this->assertEquals(200, $demoResponse->getStatusCode());

        $uploadResponse = $controller->upload(Request::create('/api/v1.0/tenant/t1/media', 'POST'), 't1');
        $this->assertEquals(400, $uploadResponse->getStatusCode());
    }
}
