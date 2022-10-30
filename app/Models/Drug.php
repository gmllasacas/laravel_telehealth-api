<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class Drug extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'drugs';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'active_ingredient', 'brand_name', 'description',
		'gcn', 'group_id', 'image_url', 'is_active', 'labeler_name',
		'name', 'ndc', 'pack_form', 'pack_size', 'quantity', 'route',
		'strength', 'type', 'medication_type',
    ];

	protected $visible = [
		'id', 'active_ingredient', 'brand_name', 'description',
        'gcn', 'group_id', 'image_url', 'is_active', 'labeler_name',
        'name', 'ndc', 'pack_form', 'pack_size', 'quantity', 'route',
        'strength', 'type', 'medication_type', 'created_at', 'updated_at'
	];

	public function sites(){
		return $this->belongsToMany("App\Models\Site", "site_drug_lookup", "drug_id", "site_id");
	}
}
