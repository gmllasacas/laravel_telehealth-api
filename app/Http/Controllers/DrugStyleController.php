<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\DrugStyle;
use Illuminate\Http\Request;
use DB;

class DrugStyleController extends ApiController
{
	public function store(Request $request, $tenant_id, $drug_id) {
        $drug = Drug::find($drug_id);
		if (!$drug) {
			return $this->returnError('Invalid drug Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$input = $request->input();
		$rules = array(
			'account_created_url' => 'string|nullable',
			'checkout_url' => 'string|nullable',
			'get_started_url' => 'string|nullable',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				if ($request->method() == 'POST') {
					if (DrugStyle::find($drug->id)) {
						throw new \Exception('Drug style already exists');
					}

					$input['id'] = $drug->id;
					$item = DrugStyle::create($input);
				} elseif ($request->method() == 'PUT') {
					$item = DrugStyle::firstOrNew(['id' => $drug->id]);
					foreach ($rules as $field => $rule) {
						$item->$field = isset($input[$field]) ? $input[$field] : null;
					}
					$item->save();
				}
				$item->refresh();

				DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess($item->getData(), $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

	public function get(Request $request, $tenant_id, $drug_id) {
        $drug = Drug::find($drug_id);
		if (!$drug) {
			return $this->returnError('Invalid drug Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$item = DrugStyle::find($drug->id);
		if ($item) {
			return $this->returnSuccess($item->getData(), $this->status_success);
		}

		return $this->returnError('Drug Style not found.', $this->status_bad_request);
	}
}
