<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientCC;
use Illuminate\Http\Request;
use DB;
use Auth;
use MedvantxIntegration\MedvantxIntegration;

class PatientCardController extends ApiController
{
	public function add(Request $request, $patient_id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

		$input = $request->input();
		$rules = array(
			'cc_holder_name' => 'required|string',
			'cc_last_four_digit' => 'required|numeric|min:0|max:9999',
			'cc_expiry_date' => 'required|date_format:m/y',
			'cc_type' => 'required|in:VISA,MASTER_CARD,AMEX,DISCOVER',
			'billing_addr' => 'nullable|string',
			'billing_zip' => 'nullable|string',
			'billing_id' => 'nullable|string|required_if:is_one_time,0|required_without:is_one_time|unique:patient_cc,billing_id',
			'is_default' => 'nullable|string',
			'is_one_time' => 'nullable|string',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				if ($request->input('is_default') && !$request->input('is_one_time')) {
					$default = PatientCC::getDefaultForPatient($patient_id);
					if ($default) {
						$default->is_default = 0;
						$default->save();
					}
				}

				if ($request->input('is_one_time')) {
					$input['is_default'] = 0;
				}

				$input['patient_id'] = $patient_id;
				$item = PatientCC::create($input);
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

	public function getAll(Request $request, $patient_id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('get_patient', $patient->user) ) {
            return $this->returnError("Access denied to get patient {$patient_id}", $this->status_bad_request);
        }

		$items = PatientCC::listForPatient($patient_id);
		$tmp = [];
		foreach ($items as $item) {
			$tmp[] = $item->getData();
		}

		return $this->returnSuccess($tmp, $this->status_success);
	}

	public function get(Request $request, $patient_id, $id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('get_patient', $patient->user) ) {
            return $this->returnError("Access denied to get patient {$patient_id}", $this->status_bad_request);
        }

		$item = PatientCC::getSupported($id);

		if ($item) {
			if ($item->patient_id != $patient_id) {
				return $this->returnError("Card {$id} does not belong to Patient {$patient_id}", $this->status_bad_request);
			}

			return $this->returnSuccess($item->getData(), $this->status_success);
		}

		return $this->returnError("Card Not Found - {$id}", $this->status_bad_request);
	}

	public function makeDefault(Request $request, $patient_id, $id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

		$item = PatientCC::getSupported($id);

		if ($item) {
			if ($item->patient_id != $patient_id) {
				return $this->returnError("Card {$id} does not belong to Patient {$patient_id}", $this->status_bad_request);
			}

			try {
				DB::connection()->getPdo()->beginTransaction();

				$default = PatientCC::getDefaultForPatient($patient_id);
				if ($default) {
					$default->is_default = 0;
					$default->save();
				}

				$item->is_default = 1;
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
		}

		return $this->returnError("Card Not Found - {$id}", $this->status_bad_request);
	}

	public function deactivateCC(Request $request, $patient_id, $id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

		$item = PatientCC::getSupported($id);

		if ($item) {
			if ($item->patient_id != $patient_id) {
				return $this->returnError("Card {$id} does not belong to Patient {$patient_id}", $this->status_bad_request);
			}

			try {
				DB::connection()->getPdo()->beginTransaction();

				$item->is_active = 0;
				$item->save();

                $integration = new MedvantxIntegration();
                $integration->setPatient($patient, $patient->medvantx_id);

				DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess('Success', $this->status_success);
		}

		return $this->returnError("Card Not Found - {$id}", $this->status_bad_request);
	}
}
