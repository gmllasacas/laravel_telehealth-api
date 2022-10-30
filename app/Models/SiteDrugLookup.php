<?php

namespace App\Models;

class SiteDrugLookup extends BaseModel
{
	protected $table = 'site_drug_lookup';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	protected $primaryKey = ['site_id', 'drug_id'];
	public $incrementing = false;
	public $timestamps = false;

    protected $fillable = [
		'site_id', 'drug_id',
    ];

	protected $visible = [
		'site_id', 'drug_id',
	];
}
