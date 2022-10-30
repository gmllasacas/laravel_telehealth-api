<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class Discount extends BaseModel
{
    use Uuid;
    protected $keyType = 'string';
    public $incrementing = false;

    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
    protected $fillable = [
        'discount_type_id',
        'start_at',
        'expire_at',
        'code',
        'tenant_id',
        'product_id',
        'amount_type',
        'amount',
        'status',
        'usage_cap',
    ];

    protected $visible = [
        'id',
        'discount_type_id',
        'start_at',
        'expire_at',
        'code',
        'tenant_id',
        'product_id',
        'amount_type',
        'amount',
        'status',
        'usage_cap',
        'created_at',
        'updated_at',
    ];

    public function usage()
    {
        return $this->hasMany("App\Models\DiscountUsage");
    }
}
