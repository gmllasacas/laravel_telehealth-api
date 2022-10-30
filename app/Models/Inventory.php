<?php

namespace App\Models;

class Inventory extends BaseModel
{
	protected $table = 'inventories';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'partner_id', 'product_id', 'description', 'quantity', 'weight',
		'box_size', 'max_per_box',
    ];

	protected $visible = [
		'id', 'partner_id', 'product_id', 'description', 'quantity', 'weight',
		'box_size', 'max_per_box', 'created_at', 'updated_at'
	];

	public static function getByPartnerAndProduct($partner_id, $product_id) {
		return self::query()
			->where('partner_id', $partner_id)
			->where('product_id', $product_id)
			->first();
	}
}
