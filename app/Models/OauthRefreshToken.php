<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OauthRefreshToken extends Model
{
    protected $primaryKey = 'refresh_token';
	public $incrementing = false;
	public $timestamps = false;
	
	public function client() {
		return $this->belongsTo('App\Models\OauthClient', 'client_id', 'client_id');
	}
}
