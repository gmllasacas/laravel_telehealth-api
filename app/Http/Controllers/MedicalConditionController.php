<?php

namespace App\Http\Controllers;

use App\Models\MedicalCondition;
use Illuminate\Http\Request;
use DB;

class MedicalConditionController extends ApiController
{
	public function getAll(Request $request) {
		$items = MedicalCondition::all();
		$data = [];
		foreach ($items as $item) {
			$data[] = $item->getData();
		}

		return $this->returnSuccess($items, $this->status_success);
	}

	public function add(Request $request) {
		$input = $request->input();
		$rules = array(
			'name' => 'required|string',
			'description' => 'string|required',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$item = new MedicalCondition();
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

	public function get(Request $request, $id) {
		$item = MedicalCondition::find($id);
		if (!$item) {
			return $this->returnError("Medical Condition with {$id} ID does not present", $this->status_bad_request);
		}

		return $this->returnSuccess($item->getData(), $this->status_success);
	}

	public function delete(Request $request, $id) {
		$item = MedicalCondition::find($id);
		if (!$item) {
			return $this->returnError("Medical Condition with {$id} ID does not present", $this->status_bad_request);
		}

		try {
			DB::connection()->getPdo()->beginTransaction();

			$item->delete();

			DB::connection()->getPdo()->commit();
		} catch (\Exception $e) {
			DB::connection()->getPdo()->rollBack();
			return $this->returnError($e->getMessage(), $this->status_bad_request);
		}

		return $this->returnSuccess('Success', $this->status_success);
	}
}
