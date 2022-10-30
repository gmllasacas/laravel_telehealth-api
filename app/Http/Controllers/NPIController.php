<?php

namespace App\Http\Controllers;

use function GuzzleHttp\Psr7\build_query;
use Illuminate\Http\Request;

class NPIController extends ApiController
{
	public function searchDoctors(Request $request) {
		$input = $request->input();
		$rules = array(
			'number' => 'nullable|string',
			'first_name' => 'nullable|string',
			'last_name' => 'nullable|string',
			'address_purpose' => 'nullable|string|in:LOCATION,MAILING,PRIMARY,SECONDARY',
			'city' => 'nullable|string',
			'state' => 'nullable|string',
			'postal_code' => 'nullable|string',
			'country_code' => 'nullable|string',
			'limit' => 'nullable|integer|max:200',
			'skip' => 'nullable|integer',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				$url = config('app.npi_api_url');
				$data = http_build_query($input);
				$url .= '&'.$data;
				$ch = curl_init();
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch, CURLOPT_HEADER, false);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
				curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
				$result = curl_exec($ch);
				curl_close($ch);
				$result = json_decode($result, true);
			} catch (\Exception $e) {
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			if (isset($result['Errors'])) {
				return $this->returnError($result['Errors'], $this->status_bad_request);
			}
			return $this->returnSuccess($result, $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}
}
