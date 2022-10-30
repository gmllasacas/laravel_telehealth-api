<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OauthUser extends Model
{
	protected $primaryKey = 'username';
	public $incrementing = false;
	public $timestamps = false;
	
	protected $fillable = [
			'username', 'password', 'first_name', 'last_name'
	];
	
	public function user() {
		return $this->belongsTo('App\Models\User', 'username', 'username');
	}
	
// 	public function token() {
// 		return $this->hasOne('App\Models\OauthAccessToken', 'client_id', 'client_id');
// 	}
}
