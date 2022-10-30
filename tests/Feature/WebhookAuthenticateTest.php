<?php

namespace Tests\Feature;

use App\Http\Middleware\WebhookAuthenticate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class WebhookAuthenticateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::post('/api/test-webhook/{partner_name}', function () {
            return response()->json(['status' => 'ok'], 200);
        })->middleware(WebhookAuthenticate::class);
    }

    public function test_unknown_partner_returns_404()
    {
        Config::set('webhooks.shared_key', []);

        $response = $this->postJson('/api/test-webhook/UnknownPartner', ['event' => 'test']);

        $response->assertStatus(404);
    }

    public function test_invalid_signature_returns_401()
    {
        Config::set('webhooks.shared_key.TestPartner', 'super-secret-key');
        Config::set('webhooks.signature_header', 'X-Webhook-Signature');

        $response = $this->postJson('/api/test-webhook/TestPartner', ['event' => 'test'], [
            'X-Webhook-Signature' => 'invalid-signature',
        ]);

        $response->assertStatus(401);
    }

    public function test_valid_hmac_signature_passes_middleware()
    {
        $secret = 'super-secret-key';
        Config::set('webhooks.shared_key.TestPartner', $secret);
        Config::set('webhooks.signature_header', 'X-Webhook-Signature');

        $payload = json_encode(['event' => 'encounter.updated', 'id' => '123']);
        $signature = hash_hmac('sha256', $payload, $secret);

        $response = $this->call(
            'POST',
            '/api/test-webhook/TestPartner',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X_WEBHOOK_SIGNATURE' => $signature,
            ],
            $payload
        );

        $response->assertStatus(200)
            ->assertJson(['status' => 'ok']);
    }
}
