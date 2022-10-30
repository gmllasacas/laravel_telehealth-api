<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OauthClient extends BaseModel
{
	protected $primaryKey = 'client_id';
	public $incrementing = false;
	public $timestamps = false;
	
	protected $fillable = [
			'client_id', 'client_secret', 'redirect_uri',
			'grand_types', 'scope', 'user_id',
	];
	
    public function user() {
    	return $this->belongsTo('App\Models\User');
    }
    
    public function token() {
    	return $this->hasOne('App\Models\OauthAccessToken', 'client_id', 'client_id');
    }
}
