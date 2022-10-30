<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderLineItem;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderPricingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Queue::fake();
        Event::fake();
        putenv('GUEST_TOKEN=test-guest-token');
        $_ENV['GUEST_TOKEN'] = 'test-guest-token';
        $_SERVER['GUEST_TOKEN'] = 'test-guest-token';
    }

    private function baseOrderPayload(string $tenantId, string $productId, float $orderAmount, float $linePrice): array
    {
        return [
            'guest_token' => 'test-guest-token',
            'order_amount' => $orderAmount,
            'shipping_amount' => 0,
            'tenant_name' => 'Test Tenant',
            'tenant_id' => $tenantId,
            'shipping_method' => 'standard',
            'order_ship_city' => 'Austin',
            'order_ship_postal' => '78701',
            'order_ship_state' => 'TX',
            'order_ship_name' => 'Jane Doe',
            'order_ship_address1' => '123 Main St',
            'email' => 'jane@example.com',
            'first_name' => 'Jane',
            'rx_type' => Order::RX_TYPE_TRANSFER,
            'pharmacy_name' => 'Test Pharmacy',
            'pharmacy_address_1' => '456 Oak Ave',
            'pharmacy_city' => 'Austin',
            'pharmacy_state' => 'TX',
            'pharmacy_zipcode' => '78702',
            'line_items' => [
                [
                    'line_number' => 1,
                    'product_id' => $productId,
                    'product_ndc' => '00000-0000-00',
                    'quantity' => 2,
                    'price' => $linePrice,
                ],
            ],
            'payment' => [
                'cc_last4' => '4242',
                'cc_type' => 'Visa',
                'trans_uuid' => 'tx-uuid-123',
                'trans_type' => 'sale',
                'trans_amount' => (string) $orderAmount,
                'trans_number' => '10001',
                'trans_status' => 'approved',
                'trans_description' => 'Test payment',
                'trans_record_date' => '2026-12-14',
            ],
        ];
    }

    private function createTenant(string $name): Tenant
    {
        $tenant = new Tenant();
        $tenant->id = (string) Str::uuid();
        $tenant->name = $name;
        $tenant->save();

        return $tenant;
    }

    private function createProduct(string $tenantId, string $name, float $price): Product
    {
        $product = new Product();
        $product->id = (string) Str::uuid();
        $product->tenant_id = $tenantId;
        $product->name = $name;
        $product->price = $price;
        $product->save();

        return $product;
    }

    public function test_order_create_rejects_invalid_discount_id()
    {
        $tenant = $this->createTenant('Tenant A');
        $product = $this->createProduct($tenant->id, 'Prod A', 50.00);

        $payload = $this->baseOrderPayload($tenant->id, $product->id, 100.00, 50.00);
        $payload['discount_id'] = 'non-existent-discount';

        $response = $this->postJson('/api/v1.0/order/create', $payload);

        $response->assertStatus(400)
            ->assertJsonPath('error.0', 'Discount non-existent-discount is invalid.');
    }

    public function test_order_create_rejects_product_from_another_tenant()
    {
        $tenantA = $this->createTenant('Tenant A');
        $tenantB = $this->createTenant('Tenant B');
        $productB = $this->createProduct($tenantB->id, 'Prod B', 50.00);

        $payload = $this->baseOrderPayload($tenantA->id, $productB->id, 100.00, 50.00);

        $response = $this->postJson('/api/v1.0/order/create', $payload);

        $response->assertStatus(400)
            ->assertJsonPath('error.0', 'Product ' . $productB->id . ' not found for tenant.');
    }

    public function test_order_create_rejects_underpriced_order_amount()
    {
        $tenant = $this->createTenant('Tenant A');
        $product = $this->createProduct($tenant->id, 'Prod A', 50.00);

        // Quantity is 2, DB price is 50.00 -> subtotal 100.00; client tries 1.00
        $payload = $this->baseOrderPayload($tenant->id, $product->id, 1.00, 0.50);

        $response = $this->postJson('/api/v1.0/order/create', $payload);

        $response->assertStatus(400)
            ->assertJsonPath('error.0', 'Order amount cannot be less than product subtotal.');
    }

    public function test_order_create_enforces_database_product_price()
    {
        $tenant = $this->createTenant('Tenant A');
        $product = $this->createProduct($tenant->id, 'Prod A', 50.00);

        // Client submits tampered line_item price 1.00, but valid order_amount 100.00
        $payload = $this->baseOrderPayload($tenant->id, $product->id, 100.00, 1.00);

        $response = $this->postJson('/api/v1.0/order/create', $payload);

        $response->assertStatus(200);

        $lineItem = OrderLineItem::first();
        $this->assertNotNull($lineItem);
        $this->assertEquals(50.00, (float) $lineItem->price);
    }
}
