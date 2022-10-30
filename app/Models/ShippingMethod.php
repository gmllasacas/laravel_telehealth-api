<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class ShippingMethod extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'shipping_method';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'extra_option', 'grx_shipping_id', 'max_cost', 'max_days',
		'min_cost', 'min_days', 'shipping_vendor',
    ];

	protected $visible = [
		'id', 'extra_option', 'grx_shipping_id', 'max_cost', 'max_days',
		'min_cost', 'min_days', 'shipping_vendor', 'created_at', 'updated_at'
	];
}
