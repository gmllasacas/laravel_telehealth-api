<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class DiscountUsage extends BaseModel
{
    protected $table = 'discount_usage';

    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
    protected $fillable = [
        'discount_id',
        'order_id',
    ];

    public function discount()
    {
        return $this->hasMany("App\Models\Discount");
    }
}
