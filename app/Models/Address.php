<?php

namespace App\Models;

class Address extends BaseModel
{
	protected $table = 'addresses';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'user_id', 'first_name', 'last_name', 'primary_address', 'secondary_address', 'city', 'state', 'zip_code',
		'country', 'phone', 'is_primary', 'type'
    ];

	protected $visible = [
		'id', 'user_id', 'first_name', 'last_name', 'primary_address', 'secondary_address', 'city', 'state', 'zip_code',
        'country', 'phone', 'is_primary', 'type', 'created_at', 'updated_at'
	];

	const TYPE_RESIDENTIAL = 'residential';
    const TYPE_BILLING = 'billing';
    const TYPE_SHIPPING = 'shipping';

    public function user(){
        return $this->belongsTo(User::class, "user_id");
    }

    public static function getTypes($string = false) {
        $arr = [self::TYPE_RESIDENTIAL, self::TYPE_BILLING, self::TYPE_SHIPPING];

        return $string ? implode(',', $arr) : $arr;
    }

    public static function getByIdAndUser($id, $user_id) {
        return self::query()
            ->where('id', $id)
            ->where('user_id', $user_id)
            ->first();
    }

    public static function setNotPrimary($user_id, $type) {
        self::query()
            ->where('user_id', $user_id)
            ->where('type', $type)
            ->update(['is_primary' => 0]);
    }
}
