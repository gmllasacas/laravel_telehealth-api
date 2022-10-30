<?php

namespace App\Models;

class Doctor extends BaseModel
{
	protected $table = 'doctors';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name', 'last_name', 'number',
		'address_1', 'address_2', 'city', 'state',
        'zip_code', 'phone_number',
    ];

	protected $visible = [
		'id', 'first_name', 'last_name', 'number',
        'address_1', 'address_2', 'city', 'state',
        'zip_code', 'phone_number', 'created_at', 'updated_at'
	];
}
