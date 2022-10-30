<?php

namespace App\Http\Controllers;

use App\Models\DomainToEntityLookup;
use App\Models\ShippingMethod;
use App\Models\Tenant;
use App\Repositories\TenantRepository;
use Illuminate\Http\Request;
use DB;
use Auth;

class TenantController extends ApiController
{
	public function create(Request $request) {
		$input = $request->input();
		$rules = array(
			'name' => 'string|required|unique:tenants,name',
			'enabled' => 'boolean|required',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$item = Tenant::create($input);

				$lookup = new DomainToEntityLookup();
				$lookup->domain = $item->name;
				$lookup->tenant_id = $item->id;
				$lookup->save();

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

	public function getTenant(Request $request, $id) {
		$item = Tenant::find($id);

		if ($item) {
			return $this->returnSuccess($item->getData(), $this->status_success);
		}

		return $this->returnError('Wrong Tenant uuid.', $this->status_bad_request);
	}

	public function getAllTenants(Request $request) {
        $input = $request->input();
        $rules = array(
            'search' => 'nullable|string',
            'enabled' => 'nullable|boolean',
            'sort_by' => 'string|in:id,name,created_at,updated_at',
            'sort_order' => 'string|required_with:sort_by',
            'limit' => 'int|min:1',
            'offset' => 'int|min:0',
        );

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;
            $limit = trim($request->input('limit', 10));
            $offset = $request->input('offset') ? $request->input('offset') : 0;

            $data = TenantRepository::listTenants($filters, $limit, $offset);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
	}

    public function getShippingMethod(Request $request, $tenant_id) {
        $item = Tenant::find($tenant_id);

        if ($item) {
            $data = [];
            foreach ($item->shipping_methods as $shipping) {
                $data[] = $shipping->getData();
            }

            return $this->returnSuccess($data, $this->status_success);
        }

        return $this->returnError('Wrong Tenant uuid.', $this->status_bad_request);
    }

    public function setShippingMethod(Request $request, $tenant_id) {
        $tenant = Tenant::find($tenant_id);
        if (!$tenant) {
            return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'shipping_method_id' => 'required|exists:shipping_method,id',
        );


        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $shipping = ShippingMethod::find($request->input('shipping_method_id'));
                $tenant->shipping_methods()->sync([$request->input('shipping_method_id')], false);

                DB::connection()->getPdo()->commit();
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                return $this->returnError($e->getMessage(), $this->status_bad_request);
            }

            return $this->returnSuccess($shipping->getData(), $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function deleteShippingMethod(Request $request, $tenant_id, $shipping_id) {
        $tenant = Tenant::find($tenant_id);
        if (!$tenant) {
            return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            $tenant->shipping_methods()->detach([$shipping_id]);

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        return $this->returnSuccess('Success', $this->status_success);
    }
}
