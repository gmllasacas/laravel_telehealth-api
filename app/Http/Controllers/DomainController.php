<?php

namespace App\Http\Controllers;

use App\Models\DomainToEntityLookup;
use App\Models\Site;
use Illuminate\Http\Request;
use DB;
use Auth;

class DomainController extends ApiController
{
	public function getDomainInfo(Request $request) {
		$input = $request->input();
		$rules = array(
			'domain' => 'required|exists:sites,domain',
		);


		if ($this->validateRequest($input, $rules)) {
			$item = Site::getOneBy('domain', $request->input('domain'));
            if ($item->demo && $request->input('access_code') != $item->access_code) {
                return $this->returnError("Valid access code required", $this->status_bad_request);
            }

			return $this->returnSuccess($item->getData(), $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}
}
