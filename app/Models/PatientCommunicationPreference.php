<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class PatientCommunicationPreference extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'patient_communication_preferences';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'email_order_status_updates', 'email_prescription_available', 'email_prescription_renewals',
        'sms_notifications',
    ];

	protected $visible = [
		'id', 'email_order_status_updates', 'email_prescription_available', 'email_prescription_renewals',
        'sms_notifications', 'created_at', 'updated_at'
	];
}
