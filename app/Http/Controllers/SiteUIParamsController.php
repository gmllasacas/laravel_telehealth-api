<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\UIBlock;
use App\Models\User;
use Illuminate\Http\Request;
use DB;
use Auth;

class SiteUIParamsController extends ApiController
{
	public function create(Request $request, $tenant_id, $site_id) {
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to update site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError('Invalid site Id, does not belongs to given tenantId', $this->status_bad_request);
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

				$input['block_group_id'] = $site->id;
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

	public function update(Request $request, $tenant_id, $site_id, $id) {
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to update site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError('Invalid site Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$item = UIBlock::getByGroupAndId($site_id, $id);
		if (!$item) {
			return $this->returnError("UI param ". $id  ." for site ". $site_id ." not available", $this->status_bad_request);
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

	public function delete(Request $request, $tenant_id, $site_id, $id) {
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to update site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError('Invalid site Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$item = UIBlock::getByGroupAndId($site_id, $id);
		if (!$item) {
			return $this->returnError("Invalid site or block Id", $this->status_bad_request);
		}

		$item->delete();

		return $this->returnSuccess('Success', $this->status_success);
	}

	public function getAll(Request $request, $tenant_id, $site_id) {
		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError('Invalid site Id, does not belongs to given tenantId', $this->status_bad_request);
		}

        if (!Auth::user() || (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)) {
            if ($site->demo && $request->input('access_code') != $site->access_code) {
                return $this->returnError("Valid access code required", $this->status_bad_request);
            }
        }

		$items = UIBlock::getAllByGroup($site_id);
		$data = [];
		foreach ($items as $item) {
			$data[] = $item->getData();
		}

		return $this->returnSuccess($items, $this->status_success);
	}


	public function get(Request $request, $tenant_id, $site_id, $id) {
		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError('Invalid site Id, does not belongs to given tenantId', $this->status_bad_request);
		}

        if ($site->demo && $request->input('access_code') != $site->access_code) {
            return $this->returnError("Valid access code required", $this->status_bad_request);
        }

		$item = UIBlock::getByGroupAndId($site_id, $id);
		if (!$item) {
			return $this->returnError("Invalid site or block Id", $this->status_bad_request);
		}

		return $this->returnSuccess($item->getData(), $this->status_success);
	}
}
