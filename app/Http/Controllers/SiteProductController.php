<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\SiteProductMapping;
use App\Models\User;
use Illuminate\Http\Request;
use DB;
use Auth;

class SiteProductController extends ApiController
{
	public function linkProduct(Request $request, $tenant_id, $site_id) {
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to tenant {$tenant_id}", $this->status_bad_request);
        }

		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError("Invalid site Id, does not belongs to given tenant Id", $this->status_bad_request);
		}

		$input = $request->input();
		$rules = array(
			'product_id' => 'required|exists:products,id',
			'sort_index' => 'required|integer',
			'days_supplies' => 'nullable|array',
			'days_supplies.*' => 'integer',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				if (isset($input['days_supplies']) && $input['days_supplies']) {
					$input['days_supplies'] = json_encode($input['days_supplies']);
				}

				$item = SiteProductMapping::getByIds($input['product_id'], $site_id);
				if (!$item) {
					$item = new SiteProductMapping(['site_id' => $site_id]);
				}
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

	public function getAll(Request $request, $tenant_id, $site_id) {
		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError("Invalid site Id, does not belongs to given tenant Id", $this->status_bad_request);
		}

        if (!Auth::user() || (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)) {
            if ($site->demo && $request->input('access_code') != $site->access_code) {
                return $this->returnError("Valid access code required", $this->status_bad_request);
            }
        }

		$data = [];
		$items = SiteProductMapping::getBy('site_id', $site_id);
		foreach ($items as $item) {
			$data[] = $item->getData();
		}

		return $this->returnSuccess($data, $this->status_success);
	}

	public function delink(Request $request, $tenant_id, $site_id, $id) {
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to tenant {$tenant_id}", $this->status_bad_request);
        }

		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError("Invalid site Id, does not belongs to given tenant Id", $this->status_bad_request);
		}

		try {
			DB::connection()->getPdo()->beginTransaction();

			$item = SiteProductMapping::getByIds($id, $site_id);
			if (!$item) {
				throw new \Exception("Product {$id} not linked with {$site_id} site");
			}

			$item->delete();

			$peer_url = "/papi/v1.0/tenant/{$tenant_id}/site/{$site_id}/product/{$id}";
			//peerRequest('DELETE', $peer_url);

			DB::connection()->getPdo()->commit();
		} catch (\Exception $e) {
			DB::connection()->getPdo()->rollBack();
			return $this->returnError($e->getMessage(), $this->status_bad_request);
		}

		return $this->returnSuccess('Success', $this->status_success);
	}
}
