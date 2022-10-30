<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class DrugStyle extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'drug_styles';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'account_created_url', 'checkout_url', 'get_started_url',
    ];

	protected $visible = [
		'id', 'account_created_url', 'checkout_url', 'get_started_url', 'created_at', 'updated_at'
	];
}
