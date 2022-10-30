<?php

namespace App\Http\Controllers;

use App\Models\LimboList;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use App\Repositories\LimboRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use DB;
use Auth;
use MedvantxIntegration\MedvantxIntegration;

class LimboListController extends ApiController
{
    public function listPatients(Request $request) {
        $input = $request->input();
        $rules = array(
            'email' => 'nullable|string',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'full_name' => 'nullable|string',
            'date_of_birth' => 'nullable|date|date_format:Y-m-d',
            'zip_code' => 'nullable|string',
            'join_date' => 'nullable|date|date_format:Y-m-d',
            'sort_by' => 'string|in:email,first_name,last_name,date_of_birth,zip_code,created_at',
            'sort_order' => 'string|required_with:sort_by',
            'limit' => 'int|min:1',
            'offset' => 'int|min:0',
        );

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;
            $limit = trim($request->input('limit', 10));
            $offset = $request->input('offset') ? $request->input('offset') : 0;

            $data = UserRepository::listForLimbo($filters, $limit, $offset);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function searchMatches(Request $request) {
        $input = $request->input();
        $rules = array(
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'date_of_birth' => 'nullable|date|date_format:Y-m-d',
            'zip_code' => 'nullable|string',
            'sort_by' => 'string|in:email,first_name,last_name,date_of_birth,zip_code,created_at',
            'sort_order' => 'string|required_with:sort_by',
            'limit' => 'int|min:1',
            'offset' => 'int|min:0',
        );

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;
            $limit = trim($request->input('limit', 10));
            $offset = $request->input('offset') ? $request->input('offset') : 0;


            $data = LimboRepository::listMatches($filters, $limit, $offset);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function link(Request $request, $patient_id, $limbo_id) {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }
        if ($patient && $patient->medvantx_id) {
            return $this->returnError("Patient already linked - {$patient_id}", $this->status_bad_request);
        }

        $limbo = LimboList::find($limbo_id);
        if (!$limbo) {
            return $this->returnError("Limbo List Not Found - {$limbo_id}", $this->status_bad_request);
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            $patient->medvantx_id = $limbo->medvantx_id;
            $patient->is_limbo = 0;
            $patient->save();

            $integration = new MedvantxIntegration();
            $integration->setPatient($patient, $patient->medvantx_id);

            Prescription::setPatientByLimbo($limbo_id, $patient_id);

            $limbo->delete();

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        return $this->returnSuccess('Success', $this->status_success);
    }

    public function addToLimbo(Request $request, $patient_id) {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }

        if (Auth::user()->role == User::ROLE_CONSUMER && Auth::user()->id != $patient_id) {
            return $this->returnError("Current user can't add patient {$patient_id} to Limbo List", $this->status_bad_request);
        }

        try {
            DB::connection()->getPdo()->beginTransaction();

            $patient->is_limbo = 1;
            $patient->save();

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        return $this->returnSuccess('Success', $this->status_success);
    }
}
