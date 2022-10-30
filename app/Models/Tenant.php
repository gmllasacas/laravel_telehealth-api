<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;
use Storage;

class Tenant extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'tenants';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'enabled', 'name', 'demo',
    ];

	protected $visible = [
		'id', 'enabled', 'demo', 'name', 'created_at', 'updated_at'
	];

    public function shipping_methods(){
        return $this->belongsToMany(ShippingMethod::class, "tenant_shipping", "tenant_id", "shipping_method_id");
    }

    public function sites() {
        return $this->hasMany(Site::class, 'tenant_id');
    }

    public function getData() {
        $data = $this->toArray();
        $data['sites'] = [];

        foreach ($this->sites as $site) {
            $data['sites'][] = $site->getData();
        }

        return $data;
    }

    public function generateDemoData() {
        $shippings = ShippingMethod::query()->where('main', 1)->get();
        foreach ($shippings as $shipping) {
            $this->shipping_methods()->sync([$shipping->id], false);
        }

        $data = [
            [
                'drug' => [
                    'active_ingredient' => 'Active ingredient',
                    'brand_name' => 'Brand Name',
                    'description' => 'Description',
                    'gcn' => 'GCN',
                    'image_url' => Storage::disk('azure_demo')->url('Medicine Bottle.jpg'),
                    'is_active' => 1,
                    'labeler_name' => 'Manufacturer',
                    'name' => 'Demo Medication',
                    'ndc' => 'Demo-'.rand(100000, 999999),
                    'pack_form' => 'Bottle',
                    'pack_size' => '100',
                    'quantity' => '1',
                    'route' => 'Oral',
                    'strength' => '300mg',
                    'type' => 'Single',
                    'medication_type' => Product::MED_TYPE_RX,
                ],
                'product' => [
                    'tenant_id' => $this->id,
                    'name' => 'Demo Medication',
                    'display_name' => 'Demo Medication',
                    'labeler_name' => 'Manufacturer',
                    'type' => 'Single',
                    'price' => 50,
                    'custom_pack_size' => '100 Tablets',
                    'description' => 'Description',
                    'instructions' => 'Instructions',
                    'prescription_information' => 'Prescription information',
                    'custom_strength' => '300mg',
                    'medication_type' => Product::MED_TYPE_RX,
                    'checkout_url' => Storage::disk('azure_demo')->url('Medicine Bottle.jpg'),
                    'telehealth_enabled' => 0,
                ]
            ],
            [
                'drug' => [
                    'active_ingredient' => 'Active ingredient',
                    'brand_name' => 'Brand Name',
                    'description' => 'Description',
                    'gcn' => 'GCN',
                    'image_url' => Storage::disk('azure_demo')->url('Small Dropper.jpg'),
                    'is_active' => 1,
                    'labeler_name' => 'Manufacturer',
                    'name' => 'Demo Medication Dropper',
                    'ndc' => 'Demo-'.rand(100000, 999999),
                    'pack_form' => 'Dropper',
                    'pack_size' => '1oz',
                    'quantity' => '1',
                    'route' => 'Oral',
                    'strength' => '100mg',
                    'type' => 'Single',
                    'medication_type' => Product::MED_TYPE_RX,
                ],
                'product' => [
                    'tenant_id' => $this->id,
                    'name' => 'Demo Medication Dropper',
                    'display_name' => 'Demo Medication Dropper',
                    'labeler_name' => 'Manufacturer',
                    'type' => 'Single',
                    'price' => 75,
                    'custom_pack_size' => '1oz',
                    'description' => 'Description',
                    'instructions' => 'Instructions',
                    'prescription_information' => 'Prescription information',
                    'custom_strength' => '100mg',
                    'medication_type' => Product::MED_TYPE_RX,
                    'checkout_url' => Storage::disk('azure_demo')->url('Small Dropper.jpg'),
                    'telehealth_enabled' => 0,
                ]
            ],
            [
                'drug' => [
                    'active_ingredient' => 'Active ingredient',
                    'brand_name' => 'Brand Name',
                    'description' => 'Description',
                    'gcn' => 'GCN',
                    'image_url' => Storage::disk('azure_demo')->url('Cream Jar.jpg'),
                    'is_active' => 1,
                    'labeler_name' => 'Manufacturer',
                    'name' => 'Demo Medication Cream',
                    'ndc' => 'Demo-'.rand(100000, 999999),
                    'pack_form' => 'Jar',
                    'pack_size' => '3oz',
                    'quantity' => '1',
                    'route' => 'Topical',
                    'strength' => '200mg',
                    'type' => 'Single',
                    'medication_type' => Product::MED_TYPE_RX,
                ],
                'product' => [
                    'tenant_id' => $this->id,
                    'name' => 'Demo Medication Cream',
                    'display_name' => 'Demo Medication Cream',
                    'labeler_name' => 'Manufacturer',
                    'type' => 'Single',
                    'price' => 50,
                    'custom_pack_size' => '3oz',
                    'description' => 'Description',
                    'instructions' => 'Instructions',
                    'prescription_information' => 'Prescription information',
                    'custom_strength' => '200mg',
                    'medication_type' => Product::MED_TYPE_RX,
                    'checkout_url' => Storage::disk('azure_demo')->url('Cream Jar.jpg'),
                    'telehealth_enabled' => 0,
                ]
            ]
        ];

        foreach ($data as $item) {
            $drug = Drug::create($item['drug']);
            $item['product']['drug_ids'] = json_encode([$drug->id]);
            $product = Product::create($item['product']);
        }
    }
}
