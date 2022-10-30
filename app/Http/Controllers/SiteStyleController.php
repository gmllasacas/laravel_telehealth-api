<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\SiteStyle;
use App\Models\User;
use Illuminate\Http\Request;
use DB;
use Auth;

class SiteStyleController extends ApiController
{
	public function store(Request $request, $tenant_id, $site_id) {
        if (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)
        {
            return $this->returnError("Access denied to update site for tenant {$tenant_id}", $this->status_bad_request);
        }

		$site = Site::find($site_id);
		if (!$site) {
			return $this->returnError('Invalid site Id', $this->status_bad_request);
		}

		if ($site->tenant_id != $tenant_id) {
			return $this->returnError('Invalid site Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$input = $request->input();
		$rules = array(
            'nav_link_hex' => 'nullable|string',
            'nav_active_link_hex' => 'nullable|string',
            'headline_hex' => 'nullable|string',
            'text_hex' => 'nullable|string',
            'text_link_hex' => 'nullable|string',
            'text_link_underline_hex' => 'nullable|string',
            'button_background_hex' => 'nullable|string',
            'button_text_hex' => 'nullable|string',
            'icons_hex' => 'nullable|string',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				if ($request->method() == 'POST') {
					if (SiteStyle::find($site->id)) {
						throw new \Exception('Site style already exists');
					}

					$input['id'] = $site->id;
					$item = SiteStyle::create($input);
				} elseif ($request->method() == 'PUT') {
					$item = SiteStyle::firstOrNew(['id' => $site->id]);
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

	public function get(Request $request, $tenant_id, $site_id) {
		$site = Site::find($site_id);
		if (!$site) {
			return $this->returnError('Invalid site Id', $this->status_bad_request);
		}

        if (!Auth::user() || (Auth::user()->tenant_id != $tenant_id && Auth::user()->role != User::ROLE_SUPER_USER)) {
            if ($site->demo && $request->input('access_code') != $site->access_code) {
                return $this->returnError("Valid access code required", $this->status_bad_request);
            }
        }

		if ($site->tenant_id != $tenant_id) {
			return $this->returnError('Invalid site Id, does not belongs to given tenantId', $this->status_bad_request);
		}

		$item = SiteStyle::find($site->id);
		if ($item) {
			return $this->returnSuccess($item->getData(), $this->status_success);
		}

		return $this->returnError('Site Style not found.', $this->status_bad_request);
	}
}
