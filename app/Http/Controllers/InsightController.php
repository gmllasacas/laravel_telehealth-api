<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Tenant;
use Illuminate\Http\Request;
use DB;
use Auth;

class InsightController extends ApiController
{
	public function getPatientSummary(Request $request, $tenant_id) {
        $tenant = Tenant::find($tenant_id);
        if (!$tenant) {
            return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
        }

		$input = $request->input();
		$rules = array(
			'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d',
		);


		if ($this->validateRequest($input, $rules)) {
            $filters['tenant_id'] = $tenant_id;
            $filters['start_date'] = $request->input('start_date');
            $filters['end_date'] = $request->input('end_date');

		    $summary = Patient::getSummary($filters);

			return $this->returnSuccess($summary, $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}

    public function getPrescriptionSummary(Request $request, $tenant_id) {
        $tenant = Tenant::find($tenant_id);
        if (!$tenant) {
            return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d',
        );


        if ($this->validateRequest($input, $rules)) {
            $filters['tenant_id'] = $tenant_id;
            $filters['start_date'] = $request->input('start_date');
            $filters['end_date'] = $request->input('end_date');

            $summary = Prescription::getSummary($filters);

            return $this->returnSuccess($summary, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function getOrderSummary(Request $request, $tenant_id) {
        $tenant = Tenant::find($tenant_id);
        if (!$tenant) {
            return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d',
        );


        if ($this->validateRequest($input, $rules)) {
            $filters['tenant_id'] = $tenant_id;
            $filters['start_date'] = $request->input('start_date');
            $filters['end_date'] = $request->input('end_date');

            $summary = Order::getSummary($filters);

            return $this->returnSuccess($summary, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }
}
