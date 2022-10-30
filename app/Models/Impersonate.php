<?php

namespace App\Models;

class Impersonate extends BaseModel
{
	protected $table = 'impersonates';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id', 'access_token',
    ];

	protected $visible = [
		'id', 'user_id', 'access_token', 'created_at', 'updated_at'
	];
}
