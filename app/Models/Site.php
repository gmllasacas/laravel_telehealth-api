<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class Site extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'sites';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'domain', 'enabled', 'name',
		'tenant_id', 'date_published', 'faq_tag', 'terms_and_conditions', 'access_code', 'demo',
    ];

	protected $visible = [
		'id', 'domain', 'enabled', 'name',
		'tenant_id', 'date_published', 'faq_tag', 'terms_and_conditions', 'access_code',  'demo', 'created_at', 'updated_at'
	];

	public function drugs(){
		return $this->belongsToMany("App\Models\Drug", "site_drug_lookup", "site_id", "drug_id");
	}

	public static function getByIdAndTenant($id, $tenant_id) {
		return self::query()
			->where('id', $id)
			->where('tenant_id', $tenant_id)
			->first();
	}

    public function getData() {
        $data = $this->toArray();

        $items = SiteProductMapping::getBy('site_id', $this->id);
        $data['product_ids'] = [];
        foreach ($items as $item) {
            $data['product_ids'][] = $item->product_id;
        }
        $data['prc'] = PRC::getLast($this->id, 1);

        return $data;
    }

    public static function getAllByTenant($tenant_id) {
        $q = self::query()
            ->where('tenant_id', $tenant_id);

        return $q->get();
    }
}
