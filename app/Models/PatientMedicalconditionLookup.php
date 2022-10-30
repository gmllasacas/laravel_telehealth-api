<?php

namespace App\Models;

class PatientMedicalconditionLookup extends BaseModel
{
	protected $table = 'patient_medicalcondition_lookup';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	protected $primaryKey = ['patient_id', 'medical_condition_id'];
	public $incrementing = false;
	public $timestamps = false;

    protected $fillable = [
		'patient_id', 'medical_condition_id',
    ];

	protected $visible = [
		'patient_id', 'medical_condition_id',
	];

    public function medicalcondition() {
        return $this->belongsTo(MedicalCondition::class, 'medical_condition_id');
    }

	public static function getByIds($patient_id, $medical_condition_id) {
		return self::query()
			->where('patient_id', $patient_id)
			->where('medical_condition_id', $medical_condition_id)
			->first();
	}

    public function getData() {
        $data = $this->toArray();
        $data['name'] = $this->medicalcondition ? $this->medicalcondition->name : null;

        return $data;
    }
}
