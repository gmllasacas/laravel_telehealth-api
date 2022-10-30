<?php

namespace App\Models;

class PatientAllergyLookup extends BaseModel
{
	protected $table = 'patient_allergy_lookup';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
	protected $primaryKey = ['patient_id', 'allergy_id'];
	public $incrementing = false;
	public $timestamps = false;

    protected $fillable = [
		'patient_id', 'allergy_id',
    ];

	protected $visible = [
		'patient_id', 'allergy_id',
	];

    public function allergy() {
        return $this->belongsTo(Allergy::class, 'allergy_id');
    }

	public static function getByIds($patient_id, $allergy_id) {
		return self::query()
			->where('patient_id', $patient_id)
			->where('allergy_id', $allergy_id)
			->first();
	}

    public function getData() {
        $data = $this->toArray();
        $data['name'] = $this->allergy ? $this->allergy->name : null;

        return $data;
    }
}
