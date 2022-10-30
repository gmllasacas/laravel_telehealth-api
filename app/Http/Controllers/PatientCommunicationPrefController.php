<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientCommunicationPreference;
use Illuminate\Http\Request;
use DB;
use Auth;

class PatientCommunicationPrefController extends ApiController
{
	public function get(Request $request, $patient_id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('get_patient', $patient->user) ) {
            return $this->returnError("Access denied to get patient {$patient_id}", $this->status_bad_request);
        }

		$pref = PatientCommunicationPreference::firstOrNew(['id' => $patient_id]);
		if (!$pref->exists) {
			$pref->save();
			$pref->refresh();
		}

		return $this->returnSuccess($pref->getData(), $this->status_success);
	}

	public function update(Request $request, $patient_id) {
		$patient = Patient::find($patient_id);
		if (!$patient) {
			return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
		}

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

		$pref = PatientCommunicationPreference::firstOrNew(['id' => $patient_id]);

		$input = $request->input();
		$rules = array(
			'email_order_status_updates' => 'required|boolean',
			'email_prescription_available' => 'required|boolean',
			'email_prescription_renewals' => 'required|boolean',
            'sms_notifications' => 'required|boolean',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$sms_pref_old = $pref->sms_notifications;

				$pref->fill($input);
				$pref->save();
				$pref->refresh();

				if ($sms_pref_old != $request->input('sms_notifications') && $request->input('sms_notifications')) {
                    $text = 'Thanks for joining ' . config('app.name') . '! We\'ll send you an order update soon. Text "STOP" to opt out of text alerts';
                    sendSMS($patient->primary_phone, $text);
                }

				DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess($pref->getData(), $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}
}
