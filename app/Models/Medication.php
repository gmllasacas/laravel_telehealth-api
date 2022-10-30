<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class Medication extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'medications';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'patient_id', 'name',
    ];

	protected $visible = [
		'id', 'name', 'created_at', 'updated_at'
	];
}
