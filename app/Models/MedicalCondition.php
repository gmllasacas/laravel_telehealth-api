<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class MedicalCondition extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'medical_conditions';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'name', 'description',
    ];

	protected $visible = [
		'id', 'name', 'description', 'created_at', 'updated_at'
	];
}
