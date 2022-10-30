<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;
use function MongoDB\BSON\toJSON;

class Product extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'products';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'tenant_id', 'name', 'display_name', 'labeler_name',
		'description', 'custom_pack_size', 'custom_strength', 'days_supply_info', 'drug_ids', 'instructions',
		'last_updated_by_tenant', 'last_updated_by_tenant_at', 'prescription_information', 'price',
		'shipping_method_ids', 'type', 'medication_type', 'checkout_url', 'logo', 'background_photo',
        'telehealth_enabled', 'geniemd_protocol_id',
    ];

	protected $visible = [
		'id', 'tenant_id', 'name', 'display_name', 'labeler_name',
		'description', 'custom_pack_size', 'custom_strength', 'days_supply_info', 'drug_ids', 'instructions',
		'last_updated_by_tenant', 'last_updated_by_tenant_at', 'prescription_information', 'price',
		'type', 'medication_type', 'checkout_url', 'logo', 'background_photo',
        'telehealth_enabled', 'geniemd_protocol_id', 'created_at', 'updated_at'
	];

	const MED_TYPE_RX = 'Rx';
    const MED_TYPE_OTC = 'OTC';

    public function tenant(){
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function getDrugIdsAttribute($value)
    {
        return $value ? json_decode($value, true) : $value;
    }

    public function getDaysSupplyInfoAttribute($value)
    {
        return $value ? json_decode($value, true) : $value;
    }

    public static function getByIdAndTenantId($id, $tenant_id) {
		$query = self::query()
			->where('id', $id)
			->where('tenant_id', $tenant_id)
			->first();

		return $query;
	}

    public function sites(){
        return $this->belongsToMany("App\Models\Site", "site_product_mapping", "product_id", "site_id");
    }

    public function getData() {
		$data = $this->toArray();

        $data['tenant_name'] = $this->tenant ? $this->tenant->name : null;

        $data['drugs'] = [];
        if ($data['drug_ids']) {
            $drugs = Drug::getByIn('id', $data['drug_ids']);

            foreach ($drugs as $drug) {
                $data['drugs'][] = $drug->getData();
            }

        }
//		$data['shipping_method_ids'] = $data['shipping_method_ids'] ? json_decode($data['shipping_method_ids'], true) : null;
		$data['link_to_sites'] = [];
		$data['is_linked_to_sites'] = 0;

		foreach ($this->sites as $site) {
            $tmp = [
                'id' => $site->id,
                'name' => $site->name,
            ];

            $data['link_to_sites'][] = $tmp;
            $data['is_linked_to_sites'] = 1;
        }

		return $data;
	}

	public function getRestrictedData() {
        $tmp = [
            'id', 'name', 'display_name', 'type', 'medication_type',
            'price', 'checkout_url', 'logo',
        ];

        $data = [];
        foreach ($tmp as $field) {
            $data[$field] = $this->$field;
        }

        $data['domain'] = null;
        if (count($this->sites)) {
            $data['domain'] = $this->sites[0]->domain;
        }

        return $data;
    }

    public static function getMedTypes($string = false) {
        $tmp = [
            self::MED_TYPE_RX, self::MED_TYPE_OTC,
        ];

        return $string ? implode(',', $tmp) : $tmp;
    }

    public static function search($filters, $limit, $offset) {
        $sort_by = isset($filters['sort_by']) ? strtolower($filters['sort_by']) : null;
        $sort_order = isset($filters['sort_order']) && strtolower($filters['sort_order']) == 'asc' ? 'asc' : 'desc';

        $query = self::query();

        if (isset($filters['tenant_id'])) {
            $query->where('tenant_id', $filters['tenant_id']);
        }

        if ($sort_by) {
            $query->orderBy($sort_by, $sort_order);
        }

        $tpl = getAPIMultipleDataTemplate();
        $tpl['total'] = $query->count();

        if ($limit) {
            $query->limit($limit)
                ->offset($offset);
        }

        $items = [];
        foreach ($query->get() as $item) {
            $items[] = $item->getData();
        }

        $tpl['offset'] = $offset;
        $tpl['limit'] = $limit;
        $tpl['items'] = $items;

        return $tpl;
    }

    public static function searchNoAuth($filters, $limit) {
        $query = self::query();

        if (isset($filters['medication_type'])) {
            $query->where('medication_type', $filters['medication_type']);
        }

        $query->orderBy('created_at', 'DESC');
        $query->limit($limit);

        $items = [];
        foreach ($query->get() as $item) {
            $items[] = $item->getRestrictedData();
        }

        return $items;
    }
}
