<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Medication;
use App\Models\Order;
use App\Models\Patient;
use App\Models\Site;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use DB;
use Auth;
use MedvantxIntegration\MedvantxIntegration;

class PatientController extends ApiController
{
	public function get(Request $request, $id) {
        $item = Patient::find($id);

        if ($item) {
            if (Auth::user()->cant('get_patient', $item->user) ) {
                return $this->returnError("Access denied to get patient {$id}", $this->status_bad_request);
            }
            return $this->returnSuccess($item->getData(), $this->status_success);
		}

		return $this->returnError("Patient Not Found - {$id}", $this->status_bad_request);
	}

	public function addMedication(Request $request, $id) {
		$patient = Patient::find($id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$id}", $this->status_bad_request);
        }

		$input = $request->input();
		$rules = array(
			'name' => 'required|string',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$item = new Medication();
				$item->patient_id = $id;
				$item->name = $request->input('name');
				$item->save();
				$item->refresh();

                $integration = new MedvantxIntegration();
                $integration->setPatient($patient, $patient->medvantx_id);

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

	public function getAllMedications(Request $request, $id) {
		$patient = Patient::find($id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('get_patient', $patient->user) ) {
            return $this->returnError("Access denied to get patient {$id}", $this->status_bad_request);
        }

		$items = Medication::getBy('patient_id', $id);

		$tmp = [];
		foreach ($items as $item) {
			$tmp[] = $item->getData();
		}

		return $this->returnSuccess($tmp, $this->status_success);
	}

	public function deleteMedication(Request $request, $patient_id, $medication_id) {
		$item = Medication::find($medication_id);
		if (!$item) {
			return $this->returnError("Medication Not Found - {$medication_id}", $this->status_bad_request);
		}

        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

		try {
			DB::connection()->getPdo()->beginTransaction();

			$item->delete();

            $patient = Patient::find($patient_id);
            $integration = new MedvantxIntegration();
            $integration->setPatient($patient, $patient->medvantx_id);

			DB::connection()->getPdo()->commit();
		} catch (\Exception $e) {
			DB::connection()->getPdo()->rollBack();
			return $this->returnError($e->getMessage(), $this->status_bad_request);
		}

		return $this->returnSuccess('Success', $this->status_success);
	}

	public function getAllPatientsForSite(Request $request, $tenant_id, $site_id) {
		$site = Site::getByIdAndTenant($site_id, $tenant_id);
		if (!$site) {
			return $this->returnError("Invalid site Id, does not belongs to given tenant Id", $this->status_bad_request);
		}

		$data = [];
		$items = Patient::getBy('domain', $site->domain);
		foreach ($items as $item) {
			$data[] = $item->getData();
		}

		return $this->returnSuccess($data, $this->status_success);
	}

	public function update(Request $request, $id) {
		$patient = Patient::find($id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$id}", $this->status_bad_request);
        }

		$input = $request->input();
		$rules = array(
//			'email_address' => 'nullable|email',
			'primary_phone' => 'nullable|string',
			'alternate_phone' => 'nullable|string',
            'zip_code' => 'nullable|string|max:5',
			'group_id' => 'nullable|integer',
			'patient_pointer' => 'nullable|integer',
            'gender' => 'nullable|string',
            'addresses' => 'nullable|array',
            'addresses.*.primary_address' => 'required|string',
            'addresses.*.secondary_address' => 'nullable|string',
            'addresses.*.city' => 'required|string',
            'addresses.*.state' => 'required|string',
            'addresses.*.zip_code' => 'required|string',
            'addresses.*.country' => 'nullable|string',
            'addresses.*.phone' => 'nullable|string',
            'addresses.*.is_primary' => 'nullable|boolean',
            'addresses.*.type' => 'required|in:'.Address::getTypes(true),
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$fields = [
				    'domain', 'primary_phone', 'alternate_phone',
                    'group_id', 'patient_pointer', 'gender',
                    'zip_code',
                ];

				foreach ($fields as $field) {
					$patient->$field = $request->input($field) ? $request->input($field) : null;
				}
				$patient->save();
				$patient->refresh();

				if (isset($input['addresses']) && $input['addresses']) {
                    $patient->addresses()->delete();

                    foreach ($input['addresses'] as $addr) {
                        $addr['user_id'] = $patient->id;
                        if (count($input['addresses']) == 1) {
                            $addr['is_primary'] = 1;
                        }

                        $addr['first_name'] = $patient->user->first_name;
                        $addr['last_name'] = $patient->user->last_name;
                        Address::create($addr);
                    }
                }

                $patient->refresh();

                $data = $patient->getData();

                $integration = new MedvantxIntegration();
                $integration->setPatient($patient, $patient->medvantx_id);

                DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess($data, $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

	public function getAll(Request $request) {
        $input = $request->input();
        $rules = array(
            'tenant_id' => 'nullable|exists:tenants,id',
            'search' => 'nullable|string',
            'active' => 'nullable|boolean',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'date_of_birth' => 'nullable|date|date_format:Y-m-d',
            'zip_code' => 'nullable|string',
            'sort_by' => 'string|in:email,first_name,last_name,last_activity,created_at',
            'sort_order' => 'string|required_with:sort_by',
            'limit' => 'int|min:1',
            'offset' => 'int|min:0',
        );

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;
            $limit = trim($request->input('limit', 10));
            $offset = $request->input('offset') ? $request->input('offset') : 0;

            $data = UserRepository::listPatients($filters, $limit, $offset);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
	}

	public function postSignup(Request $request, $id) {
		//TODO uncomment this once syncing problem will be solved
		$patient = Patient::find($id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$id}", $this->status_bad_request);
        }

		$input = $request->input();
		$rules = array(
			'email' => 'required|email',
			'shipping_address_id' => 'nullable|string',
			'billing_address_id' => 'nullable|string',
		);

		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				Order::updateGuestToPatient($input['email'], [
					'user_id' => $id,
					'shipping_address_id' => $request->input('shipping_address_id'),
					'billing_address_id' => $request->input('billing_address_id')
				]);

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
}
