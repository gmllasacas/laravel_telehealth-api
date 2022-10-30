<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class BaseModel extends Model
{
	public static function boot()
	{
		static::creating(function ($model) {
			if (Auth::guard('api')->user() && in_array('created_by', $model->fillable)) {
				$model->created_by = Auth::guard('api')->user()->id;
			}
		});

		static::updating(function ($model) {
			if (Auth::guard('api')->user() && in_array('updated_by', $model->fillable)) {
				$model->updated_by = Auth::guard('api')->user()->id;
			}
		});

		parent::boot();
	}

	public static function getOneBy($field, $value) {
		return self::where($field, $value)->first();
	}
	
	public static function getBy($field, $value) {
		return self::where($field, $value)->get();
	}

	public static function getByIn($field, $value) {
		return self::whereIn($field, $value)->get();
	}
	
	public function getData() {
		$data = $this->toArray();
	
		return $data;
	}
}
