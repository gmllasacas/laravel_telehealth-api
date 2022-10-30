<?php

namespace App\Http\Controllers;

use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use DB;

class ShippingMethodController extends ApiController
{
	public function add(Request $request) {
		$input = $request->input();
		$rules = array(
			'extra_option' => 'required|boolean',
			'grx_shipping_id' => 'integer|required',
			'max_cost' => 'numeric|required|min:0',
			'max_days' => 'integer|required|min:0',
			'min_cost' => 'numeric|required|min:0',
			'min_days' => 'integer|required|min:0',
			'shipping_vendor' => 'string|required',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$item = new ShippingMethod();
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

	public function getAll(Request $request) {
		$items = ShippingMethod::all();
		$data = [];
		foreach ($items as $item) {
			$data[] = $item->getData();
		}

		return $this->returnSuccess($items, $this->status_success);
	}

	public function get(Request $request, $id) {
		$item = ShippingMethod::find($id);
		if (!$item) {
			return $this->returnError("Shipping method with {$id} ID does not present", $this->status_bad_request);
		}

		return $this->returnSuccess($item->getData(), $this->status_success);
	}

	public function delete(Request $request, $id) {
		$item = ShippingMethod::find($id);
		if (!$item) {
			return $this->returnError("Shipping method with {$id} ID does not present", $this->status_bad_request);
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
