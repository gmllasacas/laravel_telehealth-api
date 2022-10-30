<?php

namespace App\Http\Controllers;

use App\Models\PRC;
use Illuminate\Http\Request;
use DB;

class PRCController extends ApiController
{
	public function add(Request $request) {
		$input = $request->input();
		$rules = array(
			'site_id' => 'string|required',
			'site_name' => 'string',
			'prc_media_uri' => 'string|required',
			'requested_by_email' => 'email|required',
			'requested_by' => 'string|required',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$prc = PRC::create($input);

				sendEmail($input['requested_by_email'], 'Store PRC', 'store_prc', ['input' => $input]);

				DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess($prc->getData(), $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

	public function getLast(Request $request) {
		$input = $request->input();
		$rules = array(
			'site_id' => 'string|required',
			'limit' => 'integer|min:1',
		);


		if ($this->validateRequest($input, $rules)) {
			$limit = $request->input('limit', 5);

			$data = PRC::getLast($input['site_id'], $limit);

			return $this->returnSuccess($data, $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}
}
