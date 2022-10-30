<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class Partner extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'partners';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'phone', 'show_onboarding_step3', 'show_onboarding_step4', 'onboarding_tour',
    ];

	protected $visible = [
		'id', 'phone', 'show_onboarding_step3', 'show_onboarding_step4', 'onboarding_tour',
        'created_at', 'updated_at'
	];

    public function getOnboardingTourAttribute($value)
    {
        return $value ? json_decode($value, true) : $value;
    }

    public function user(){
        return $this->belongsTo(User::class, "id", 'id');
    }
}
