<?php

namespace App\Models;

class PatientTypeSiteLookup extends BaseModel
{
	protected $table = 'patient_type_site_lookup';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	public $timestamps = false;

    protected $fillable = [
        'id', 'site_id',
    ];

	protected $visible = [
		'id', 'site_id',
	];
}
