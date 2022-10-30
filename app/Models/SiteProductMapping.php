<?php

namespace App\Models;

class SiteProductMapping extends BaseModel
{
	protected $table = 'site_product_mapping';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	public $timestamps = false;

    protected $fillable = [
		'product_id', 'site_id', 'days_supplies', 'sort_index',
    ];

	protected $visible = [
		'site_id', 'days_supplies', 'sort_index',
	];

    public function product(){
        return $this->belongsTo(Product::class, "product_id");
    }

    public function site(){
        return $this->belongsTo(Site::class, "site_id");
    }

	public function getData() {
		$data = $this->toArray();
		$data['product'] = $this->product->getData();

		$data['days_supplies'] = $data['days_supplies'] ? json_decode($data['days_supplies'], true) : null;

		return $data;
	}

	public static function getByIds($product_id, $site_id) {
		return self::query()
			->where('product_id', $product_id)
			->where('site_id', $site_id)
			->first();
	}
}
