<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Patient;
use Illuminate\Http\Request;
use DB;
use Auth;
use MedvantxIntegration\MedvantxIntegration;

class PatientAddressController extends ApiController
{
    public function create(Request $request, $patient_id) {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'primary_address' => 'required|string',
            'secondary_address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip_code' => 'required|string|max:5',
            'country' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_primary' => 'required|boolean',
            'type' => 'required|in:'.Address::getTypes(true),
        );


        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $input['user_id'] = $patient_id;

                if ($input['is_primary']) {
                    Address::setNotPrimary($patient_id, $input['type']);
                }

                $input['first_name'] = $request->input('first_name') ? $request->input('first_name') : $patient->user->first_name;
                $input['last_name'] = $request->input('last_name') ? $request->input('last_name') : $patient->user->last_name;
                $item = Address::create($input);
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

    public function update(Request $request, $patient_id, $id) {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

        $item = Address::getByIdAndUser($id, $patient_id);
        if (!$item) {
            return $this->returnError("Address Not Found - {$id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'primary_address' => 'required|string',
            'secondary_address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip_code' => 'required|string|max:5',
            'country' => 'nullable|string',
            'phone' => 'nullable|string',
            'is_primary' => 'required|boolean',
            'type' => 'required|in:'.Address::getTypes(true),
        );


        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                if ($input['is_primary']) {
                    Address::setNotPrimary($patient_id, $input['type']);
                }

                $item->fill($input);
                $item->first_name = $item->first_name ? $item->first_name : $patient->user->first_name;
                $item->last_name = $item->last_name ? $item->last_name : $patient->user->last_name;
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

    public function getAll(Request $request, $patient_id) {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }

        if (Auth::user()->cant('get_patient', $patient->user) ) {
            return $this->returnError("Access denied to get patient {$patient_id}", $this->status_bad_request);
        }

        $items = $patient->addresses;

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

        $item = Address::getByIdAndUser($id, $patient_id);
        if ($item) {
            return $this->returnSuccess($item->getData(), $this->status_success);
        }

        return $this->returnError("Address Not Found - {$id}", $this->status_bad_request);
    }

    public function delete(Request $request, $patient_id, $id) {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }

        if (Auth::user()->cant('update_patient', $patient->user) ) {
            return $this->returnError("Access denied to update patient {$patient_id}", $this->status_bad_request);
        }

        $item = Address::getByIdAndUser($id, $patient_id);
        if (!$item) {
            return $this->returnError("Address Not Found - {$id}", $this->status_bad_request);
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            $item->delete();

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
