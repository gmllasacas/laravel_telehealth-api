<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\UIBlock;
use Illuminate\Http\Request;
use DB;

class DrugUIParamsController extends ApiController
{
	public function create(Request $request, $tenant_id, $drug_id) {
		$drug = Drug::find($drug_id);
		if (!$drug) {
			return $this->returnError('Invalid drug Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$input = $request->input();
		$rules = array(
			'attributes' => 'required|string',
			'order' => 'integer|required',
			'status' => 'string|required',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$input['block_group_id'] = $drug->id;
				$item = UIBlock::create($input);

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

	public function update(Request $request, $tenant_id, $drug_id, $id) {
        $drug = Drug::find($drug_id);
		if (!$drug) {
			return $this->returnError('Invalid drug Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$item = UIBlock::getByGroupAndId($drug_id, $id);
		if (!$item) {
			return $this->returnError("UI param ". $id  ." for drug ". $drug_id ." not available", $this->status_bad_request);
		}

		$input = $request->input();
		$rules = array(
			'attributes' => 'required|string',
			'order' => 'integer|required',
			'status' => 'string|required',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$item->fill($input);
				$item->save();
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

	public function delete(Request $request, $tenant_id, $drug_id, $id) {
        $drug = Drug::find($drug_id);
		if (!$drug) {
			return $this->returnError('Invalid drug Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$item = UIBlock::getByGroupAndId($drug_id, $id);
		if (!$item) {
			return $this->returnError("Invalid drug or block Id", $this->status_bad_request);
		}

		$item->delete();

		return $this->returnSuccess('Success', $this->status_success);
	}

	public function getAll(Request $request, $tenant_id, $drug_id) {
        $drug = Drug::find($drug_id);
		if (!$drug) {
			return $this->returnError('Invalid drug Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$items = UIBlock::getAllByGroup($drug_id);
		$data = [];
		foreach ($items as $item) {
			$data[] = $item->getData();
		}

		return $this->returnSuccess($items, $this->status_success);
	}


	public function get(Request $request, $tenant_id, $drug_id, $id) {
        $drug = Drug::find($drug_id);
		if (!$drug) {
			return $this->returnError('Invalid drug Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$item = UIBlock::getByGroupAndId($drug_id, $id);
		if (!$item) {
			return $this->returnError("Invalid drug or block Id", $this->status_bad_request);
		}

		return $this->returnSuccess($item->getData(), $this->status_success);
	}
}
