<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class SiteStyle extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'site_styles';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'nav_link_hex', 'nav_active_link_hex', 'headline_hex', 'text_hex', 'text_link_hex',
        'text_link_underline_hex', 'button_background_hex', 'button_text_hex', 'icons_hex',
    ];

	protected $visible = [
        'id', 'nav_link_hex', 'nav_active_link_hex', 'headline_hex', 'text_hex', 'text_link_hex',
        'text_link_underline_hex', 'button_background_hex', 'button_text_hex', 'icons_hex',
		'created_at', 'updated_at'
	];
}
