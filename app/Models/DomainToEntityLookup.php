<?php

namespace App\Models;

class DomainToEntityLookup extends BaseModel
{
	protected $table = 'domain_to_entity_lookup';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	public $timestamps = false;

    protected $fillable = [
        'domain', 'site_id', 'tenant_id',
    ];

	protected $visible = [
		'id', 'domain', 'site_id', 'tenant_id',
	];

	public static function getBySiteAndTenant($site_id, $tenant_id) {
		return self::query()
			->where('site_id', $site_id)
			->where('tenant_id', $tenant_id)
			->first();
	}
}
