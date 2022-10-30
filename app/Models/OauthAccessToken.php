<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OauthAccessToken extends Model
{
	protected $primaryKey = 'access_token';
	public $timestamps = false;
	
	public function client() {
		return $this->belongsTo('App\Models\OauthClient', 'client_id', 'client_id');
	}
}
