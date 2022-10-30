<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientAllergyLookup;
use Illuminate\Http\Request;
use DB;
use Auth;
use MedvantxIntegration\MedvantxIntegration;

class PatientAllergyController extends ApiController
{
	public function getPatientAllergies(Request $request, $patient_id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('get_patient', $patient->user) ) {
            return $this->returnError("Access denied to get patient {$patient_id}", $this->status_bad_request);
        }

		$data = [];
		$items = PatientAllergyLookup::getBy('patient_id', $patient->id);
		foreach ($items as $item) {
			$data[] = $item->getData();
		}

		return $this->returnSuccess($data, $this->status_success);
	}

	public function linkAllergy(Request $request, $patient_id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

		$input = $request->input();
		$rules = array(
			'allergy_id' => 'required|exists:allergies,id',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$patient->allergies()->sync([$request->input('allergy_id')], false);
				$item = PatientAllergyLookup::getByIds($patient_id, $request->input('allergy_id'));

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

	public function delinkAllergy(Request $request, $patient_id, $id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

		try {
			DB::connection()->getPdo()->beginTransaction();

			$item = PatientAllergyLookup::getByIds($patient_id, $id);
			if (!$item) {
				throw new \Exception("Allergy {$id} not linked with {$patient_id} patient");
			}

			$patient->allergies()->detach([$id]);

            $integration = new MedvantxIntegration();
            $integration->setPatient($patient, $patient->medvantx_id);

			DB::connection()->getPdo()->commit();
		} catch (\Exception $e) {
			DB::connection()->getPdo()->rollBack();
			return $this->returnError($e->getMessage(), $this->status_bad_request);
		}

		return $this->returnSuccess('Success', $this->status_success);
	}
}
