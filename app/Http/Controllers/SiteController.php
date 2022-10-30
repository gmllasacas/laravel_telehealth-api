<?php

namespace App\Http\Controllers;

use App\Helpers\Calculators\carveOut;
use App\Models\DomainToEntityLookup;
use App\Models\Drug;
use App\Models\PatientTypeSiteLookup;
use App\Models\Site;
use App\Models\SiteDrugLookup;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use DB;
use Auth;
use Str;

class SiteController extends ApiController
{
	public function create(Request $request, $tenant_id) {
		$tenant = Tenant::find($tenant_id);
		if (!$tenant)
		{
			return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
		}

		if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
		{
            return $this->returnError("Access denied to create site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$input = $request->input();
		$rules = array(
			'name' => 'string|required|max:60',
			'domain' => 'regex:/^((?!-)[A-Za-z0-9-.]{1,63}(?<!-))+$/|required|unique:sites,domain',
			'enabled' => 'boolean|required',
			'date_published' => 'nullable|date_format:Y-m-d',
			'faq_tag' => 'nullable|string',
			'terms_and_conditions' => 'nullable|string',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$input['tenant_id'] = $tenant_id;
				$input['demo'] = $tenant->demo;
				if ($input['demo']) {
                    $input['access_code'] = Str::random(10);
                }
				$item = Site::create($input);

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

	public function update(Request $request, $tenant_id, $id) {
		$tenant = Tenant::find($tenant_id);
		if (!$tenant) {
			return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
		}

        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to update site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$item = Site::find($id);
		if (!$item) {
			return $this->returnError("Site Not Found - {$id}", $this->status_bad_request);
		}

		$input = $request->input();
		$rules = array(
			'name' => 'string|nullable|max:60',
			'enabled' => 'boolean|nullable',
			'terms_and_conditions' => 'nullable|string',
			'date_published' => 'nullable|date_format:Y-m-d',
			'faq_tag' => 'nullable|string',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				if ($request->input('domain') && $request->input('domain') != $item->domain) {
					throw new \Exception('Site domain update is not allowed, please delete the site and create new one');
				}

				foreach ($rules as $field => $rule) {
					if (isset($input[$field]) && $item->$field != $input[$field]) {
						$item->$field = $input[$field];
					}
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
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to delete site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$item = Site::find($id);
		if (!$item) {
			return $this->returnError("Site Not Found For deletion", $this->status_bad_request);
		}

		if (count($item->drugs)) {
			return $this->returnError("Site can not be deleted as drugs are linked. {$id}", $this->status_bad_request);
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

	public function linkDrug(Request $request, $tenant_id, $site_id) {
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to update site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$item = Site::find($site_id);
		if (!$item) {
			return $this->returnError("Site Not Found - {$site_id}", $this->status_bad_request);
		}

		$input = $request->input();
		$rules = array(
			'drug_id' => 'required|exists:drugs,id',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$drug = Drug::find($input['drug_id']);
				if (count($drug->sites)) {
					throw new \Exception('Drug already linked to a site');
				}

				$item->drugs()->sync([$request->input('drug_id')], false);

				DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess('Success', $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

	public function delinkDrug(Request $request, $tenant_id, $site_id, $id) {
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to update site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$item = Site::find($site_id);
		if (!$item) {
			return $this->returnError("Site Not Found - {$site_id}", $this->status_bad_request);
		}

		try {
			DB::connection()->getPdo()->beginTransaction();

			$drug = Drug::find($id);
			if (!count($drug->sites)) {
				throw new \Exception('Drug is not linked to any site');
			}

			$item->drugs()->detach([$id]);

			DB::connection()->getPdo()->commit();
		} catch (\Exception $e) {
			DB::connection()->getPdo()->rollBack();
			return $this->returnError($e->getMessage(), $this->status_bad_request);
		}

		return $this->returnSuccess('Success', $this->status_success);
	}

	public function getAllSites(Request $request, $tenant_id) {
		$tenant = Tenant::find($tenant_id);
		if (!$tenant) {
			return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
		}

        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to get all sites for tenant {$tenant_id}", $this->status_bad_request);
        }

		$items = Site::getAllByTenant($tenant_id);

		$tmp = [];
		foreach ($items as $item) {
			$tmp[] = $item->getData();
		}

		return $this->returnSuccess($tmp, $this->status_success);
	}

	public function get(Request $request, $tenant_id, $id) {
		$tenant = Tenant::find($tenant_id);
		if (!$tenant) {
			return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
		}

		$item = Site::find($id);

		if (!Auth::user() || (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)) {
            if ($item->demo && $request->input('access_code') != $item->access_code) {
                return $this->returnError("Valid access code required", $this->status_bad_request);
            }
        }

		if ($item) {
			return $this->returnSuccess($item->getData(), $this->status_success);
		}

		return $this->returnError("Site Not Found - {$id}", $this->status_bad_request);
	}

	public function getLinkedDrugs(Request $request, $tenant_id, $id) {
		$tenant = Tenant::find($tenant_id);
		if (!$tenant) {
			return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
		}

		$site = Site::find($id);
		if (!$site) {
			return $this->returnError("Site Not Found - {$id}", $this->status_bad_request);
		}

        if (!Auth::user() || (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)) {
            if ($site->demo && $request->input('access_code') != $site->access_code) {
                return $this->returnError("Valid access code required", $this->status_bad_request);
            }
        }

		$data = [];
		$items = SiteDrugLookup::getBy('site_id', $id);
		foreach ($items as $item) {
			$data[] = $item->getData();
		}

		return $this->returnSuccess($data, $this->status_success);
	}
}
