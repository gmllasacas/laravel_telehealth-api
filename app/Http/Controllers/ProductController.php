<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Product;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Http\Request;
use DB;
use Auth;

class ProductController extends ApiController
{
	public function getAll(Request $request, $tenant_id) {
		$tenant = Tenant::find($tenant_id);
		if (!$tenant) {
			return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
		}

		if (Auth::user()->role == User::ROLE_PARTNER_ADMIN && Auth::user()->tenant_id != $tenant_id) {
            return $this->returnError("Access restricted", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = [
            'sort_by' => 'string|in:last_updated_by_tenant_at,display_name',
            'sort_order' => 'string|required_with:sort_by',
            'limit' => 'int|min:1',
            'offset' => 'int|min:0',
        ];

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;
            $filters['tenant_id'] = $tenant_id;

            $limit = trim($request->input('limit', 10));
            $offset = $request->input('offset') ? $request->input('offset') : 0;
            $data = Product::search($filters, $limit, $offset);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();

            return $this->returnError($errors, $this->status_bad_request);
        }
	}

    public function getAllNoAuth(Request $request) {
        $input = $request->input();
        $rules = [
            'medication_type' => 'nullable|in:'.Product::getMedTypes(true),
            'limit' => 'int|min:1',
        ];

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;

            $limit = trim($request->input('limit', 10));
            $data = Product::searchNoAuth($filters, $limit);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();

            return $this->returnError($errors, $this->status_bad_request);
        }
    }

	public function get(Request $request, $id) {
		$item = Product::find($id);

		if ($item) {
		    $data = Auth::guest() ? $item->getRestrictedData() : $item->getData();
			return $this->returnSuccess($data, $this->status_success);
		}

		return $this->returnError("Product Not Found - {$id}", $this->status_bad_request);
	}

	public function create(Request $request, $tenant_id) {
		$tenant = Tenant::find($tenant_id);
		if (!$tenant) {
			return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
		}

        if (Auth::user()->role == User::ROLE_PARTNER_ADMIN && Auth::user()->tenant_id != $tenant_id) {
            return $this->returnError("Access restricted", $this->status_bad_request);
        }

		$input = $request->input();
		$rules = array(
			'name' => 'string|required|unique:products,name',
			'display_name' => 'string|nullable',
			'labeler_name' => 'string|nullable',
			'type' => 'string|nullable',
			'price' => 'numeric|nullable',
			'drug_ids' => 'nullable|array',
			'drug_ids.*' => 'exists:drugs,id',
			'custom_pack_size' => 'string|nullable',
			'shipping_method_ids' => 'nullable|array',
			'shipping_method_ids.*' => 'exists:shipping_method,id',
			'description' => 'string|nullable',
			'instructions' => 'string|nullable',
			'prescription_information' => 'string|nullable',
			'custom_strength' => 'string|nullable',
			'days_supply_info' => 'nullable|array',
			'days_supply_info.*.daysSupply' => 'required|integer',
			'days_supply_info.*.price' => 'required|numeric',
            'medication_type' => 'required|in:'.Product::getMedTypes(true),
            'checkout_url' => 'nullable|string',
            'logo' => 'nullable|string',
            'background_photo' => 'nullable|string',
            'telehealth_enabled' => 'nullable|boolean',
            'geniemd_protocol_id' => 'nullable|string',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$input['tenant_id'] = $tenant_id;
				if (isset($input['drug_ids']) && $input['drug_ids']) {
					$input['drug_ids'] = json_encode($input['drug_ids']);
				}
				if (isset($input['shipping_method_ids']) && $input['shipping_method_ids']) {
					$input['shipping_method_ids'] = json_encode($input['shipping_method_ids']);
				}
				if (isset($input['days_supply_info']) && $input['days_supply_info']) {
					$input['days_supply_info'] = json_encode($input['days_supply_info']);
				}
				$item = Product::create($input);

				$item->refresh();

//				$peer_url = "/papi/v1.0/tenant/{$tenant_id}/product/{$item->id}";
//				$peer_data = [
//					"name" => $item->name,
//					"displayName" => $item->display_name,
//					"labelerName" => $item->labeler_name,
//					"type" => $item->type,
//					"price" => $item->price,
//					"customPackSize" => $item->custom_pack_size,
//					"description" => $item->description,
//					"instructions" => $item->instructions,
//					"prescriptionInformation" => $item->prescription_information,
//					"customStrength" => $item->custom_strength,
//				];
//				if ($item->drug_ids) {
//					$peer_data['drugIds'] = json_decode($item->drug_ids, true);
//				}
//				if ($item->shipping_method_ids) {
//					$peer_data['shippingMethodIds'] = json_decode($item->shipping_method_ids, true);
//				}
//				if ($item->days_supply_info) {
//					$peer_data['daysSupplyInfo'] = json_decode($item->days_supply_info, true);
//				}
//
//				peerRequest('PUT', $peer_url, $peer_data);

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

	public function update(Request $request, $tenant_id, $id) {
		$tenant = Tenant::find($tenant_id);
		if (!$tenant) {
			return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
		}

        if (Auth::user()->role == User::ROLE_PARTNER_ADMIN && Auth::user()->tenant_id != $tenant_id) {
            return $this->returnError("Access restricted", $this->status_bad_request);
        }

		$item = Product::find($id);
		if (!$item) {
			return $this->returnError("Product Not Found - {$id}", $this->status_bad_request);
		}

		$input = $request->input();
		$rules = array(
			'name' => 'string|required',
			'display_name' => 'string|nullable',
			'labeler_name' => 'string|nullable',
			'type' => 'string|nullable',
			'price' => 'numeric|nullable',
			'drug_ids' => 'nullable|array',
			'drug_ids.*' => 'exists:drugs,id',
			'custom_pack_size' => 'string|nullable',
			'shipping_method_ids' => 'nullable|array',
			'shipping_method_ids.*' => 'exists:shipping_method,id',
			'description' => 'string|nullable',
			'instructions' => 'string|nullable',
			'prescription_information' => 'string|nullable',
			'custom_strength' => 'string|nullable',
			'days_supply_info' => 'nullable|array',
			'days_supply_info.*.daysSupply' => 'required|integer',
			'days_supply_info.*.price' => 'required|numeric',
            'checkout_url' => 'nullable|string',
            'logo' => 'nullable|string',
            'background_photo' => 'nullable|string',
            'telehealth_enabled' => 'nullable|boolean',
            'geniemd_protocol_id' => 'nullable|string',
		);

		if (Auth::user()->role == User::ROLE_SUPER_USER) {
            $rules['medication_type'] = 'required|in:'.Product::getMedTypes(true);
        }


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$input['tenant_id'] = $tenant_id;
				if (isset($input['drug_ids']) && $input['drug_ids']) {
					$input['drug_ids'] = json_encode($input['drug_ids']);
				}
				if (isset($input['shipping_method_ids']) && $input['shipping_method_ids']) {
					$input['shipping_method_ids'] = json_encode($input['shipping_method_ids']);
				}
				if (isset($input['days_supply_info']) && $input['days_supply_info']) {
					$input['days_supply_info'] = json_encode($input['days_supply_info']);
				}

				if (in_array(Auth::user()->role, [User::ROLE_PARTNER_ADMIN])) {
                    $input['last_updated_by_tenant'] = Auth::user()->email;
                    $input['last_updated_by_tenant_at'] = date('Y-m-d H:i:s');
                }

                if (Auth::user()->role != User::ROLE_SUPER_USER && isset($input['medication_type'])) {
                    unset($input['medication_type']);
                }

				$item->fill($input);

				if ($item->isDirty()) {
                    AuditLog::createLog(AuditLog::TYPE_PRODUCT_EDIT, AuditLog::buildProductData($item));
                }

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

	public function delete(Request $request, $tenant_id, $id) {
		$item = Product::find($id);
		if (!$item) {
			return $this->returnError("Product Not Found For deletion", $this->status_bad_request);
		}

        if (Auth::user()->role == User::ROLE_PARTNER_ADMIN && Auth::user()->tenant_id != $tenant_id) {
            return $this->returnError("Access restricted", $this->status_bad_request);
        }

		try {
			DB::connection()->getPdo()->beginTransaction();

			$item->sites()->detach();
			$item->delete();

//			$peer_url = "/papi/v1.0/tenant/{$tenant_id}/product/{$id}";
//			peerRequest('DELETE', $peer_url);

			DB::connection()->getPdo()->commit();
		} catch (\Exception $e) {
			DB::connection()->getPdo()->rollBack();
			return $this->returnError($e->getMessage(), $this->status_bad_request);
		}

		return $this->returnSuccess('Success', $this->status_success);
	}
}
