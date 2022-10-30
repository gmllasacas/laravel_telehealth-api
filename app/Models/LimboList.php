<?php

namespace App\Models;

class LimboList extends BaseModel
{
	protected $table = 'limbo_list';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'medvantx_id', 'first_name', 'last_name',
        'date_of_birth', 'zip_code',
    ];

	protected $visible = [
		'id', 'medvantx_id', 'first_name', 'last_name',
        'date_of_birth', 'zip_code', 'created_at', 'updated_at'
	];

	public static function getFullMatch($fname, $lname, $dob, $zip) {
	    $limbo = self::query()
            ->where('first_name', $fname)
            ->where('last_name', $lname)
            ->where('date_of_birth', $dob)
            ->where('zip_code', $zip)
            ->first();

	    return $limbo;
    }
}
