<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Uuid;

class Patient extends BaseModel
{
	use Uuid;
	protected $keyType = 'string';
	public $incrementing = false;
	protected $guarded = [];

	protected $table = 'patients';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'domain', 'date_of_birth', 'zip_code',
		'primary_phone', 'alternate_phone', 'gender',
		'group_id', 'patient_pointer', 'store_id', 'medvantx_id', 'is_limbo',
        //only for migration
        'email_address', 'first_name', 'last_name',

    ];

	protected $visible = [
		'id', 'date_of_birth', 'zip_code',
		'primary_phone', 'alternate_phone', 'gender',
		'group_id', 'patient_pointer', 'store_id',
        'medvantx_id', 'is_limbo', 'created_at', 'updated_at'
	];

	public function allergies(){
		return $this->belongsToMany("App\Models\Allergy", "patient_allergy_lookup", 'patient_id', 'allergy_id');
	}

	public function medicalconditions(){
		return $this->belongsToMany("App\Models\MedicalCondition", "patient_medicalcondition_lookup", 'patient_id', 'medical_condition_id');
	}

    public function addresses(){
        return $this->hasMany(Address::class, 'user_id');
    }

    public function credit_cards(){
        return $this->hasMany(PatientCC::class, 'patient_id');
    }

    public function medications(){
        return $this->hasMany(Medication::class, 'patient_id');
    }

    public function user(){
        return $this->belongsTo(User::class, "id", 'id');
    }

    public function communication_preference(){
        return $this->hasOne(PatientCommunicationPreference::class, 'id', 'id');
    }

    public function getData() {
        $data = $this->user->getProfile();

        return $data;
    }

    public function getProfileData() {
        $data = $this->toArray();

        $data['addresses'] = [];
        foreach ($this->addresses as $item) {
            $data['addresses'][] = $item->getData();
        }

        return $data;
    }

    public static function getSummary($filters) {
        $query = User::query()
            ->where('role', User::ROLE_CONSUMER);

        if (isset($filters['tenant_id'])) {
            $query->where('tenant_id', $filters['tenant_id']);
        }

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        $res = $query->count();

        $tmp = [
            'tenant_id' => $filters['tenant_id'],
            'patient_count' => $res,
            'start_date' => $filters['start_date'],
            'end_date' => $filters['end_date'],
        ];

        return $tmp;
    }
}
