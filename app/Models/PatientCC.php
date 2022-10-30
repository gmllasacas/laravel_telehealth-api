<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class PatientCC extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'patient_cc';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'patient_id', 'billing_addr', 'billing_id', 'billing_zip',
		'cc_expiry_date', 'cc_holder_name', 'cc_last_four_digit', 'cc_type',
		'grx_acct_id', 'grx_cc_id', 'is_active', 'is_default',
		'is_one_time',
    ];

	protected $visible = [
		'id', 'billing_addr', 'billing_id', 'billing_zip',
		'cc_expiry_date', 'cc_holder_name', 'cc_last_four_digit', 'cc_type',
		'is_active', 'is_default',
		'is_one_time', 'created_at', 'updated_at'
	];

	public static function getDefaultForPatient($patient_id) {
		return self::query()
			->where('patient_id', $patient_id)
			->where('is_default', 1)
			->first();
	}

	public static function listForPatient($patient_id) {
		return self::query()
			->where('patient_id', $patient_id)
			->where('is_active', 1)
			->where('is_one_time', 0)
			->get();
	}

	public static function getSupported($id) {
		return self::query()
			->where('id', $id)
			->where('is_active', 1)
			->where('is_one_time', 0)
			->first();
	}
}
