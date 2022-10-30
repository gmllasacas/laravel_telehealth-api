<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\LimboList;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use DB;
use Auth;

class PrescriptionController extends ApiController
{
    public function create(Request $request)
    {
        $input = $request->input();
        $rules = array(
            'active' => 'nullable',
            'patient_id' => 'nullable|exists:patients,id',
            'patient_medvantx_id' => 'nullable|string|required_without:patient_id',
            'patient_first_name' => 'nullable|string|required_without:patient_id',
            'patient_last_name' => 'nullable|string|required_without:patient_id',
            'patient_date_of_birth' => 'nullable|date|date_format:Y-m-d',
            'patient_zip_code' => 'nullable|string',
            'quantity_written' => 'nullable|integer',
            'quantity_remaining' => 'nullable|integer',
            'dose' => 'nullable|string',
            'instructions' => 'nullable|string',
            'refills' => 'nullable|integer',
            'script_number' => 'nullable|string',
            'date_expires' => 'nullable|date_format:Y-m-d',
            'date_filled' => 'nullable|date_format:Y-m-d',
            'date_refill_after' => 'nullable|date_format:Y-m-d',
            'doctor_npi' => 'nullable|string',
            'ndc' => 'required|string',
            'available_to_refill' => 'nullable|boolean',
            'days_supply' => 'nullable|integer',
            'medvantx_id' => 'nullable|string',
        );

        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $user = Auth::user();
                $tenant_id = $user->tenant ? $user->tenant->id : null;
                $active = $request->input('active');

                if ($active == '0' || $active == '1' ||  is_null($active)) {
                    $input['active'] = 1;
                } else {
                    $input['active'] = 0;
                }

                $item = new Prescription();

                if ($request->input('medvantx_id')) {
                    $item = Prescription::firstOrNew(['medvantx_id' => $request->input('medvantx_id')]);
                }

                $product = getUniqueProductByNDC($request->input('ndc'), $tenant_id);

                $input['product_id'] = $product ? $product->id : null;

                $item->fill($input);

                if ($request->input('patient_medvantx_id')) {
                    $limbo = LimboList::firstOrNew(['medvantx_id' => $request->input('patient_medvantx_id')]);
                    $limbo->first_name = $request->input('patient_first_name');
                    $limbo->last_name = $request->input('patient_last_name');
                    $limbo->date_of_birth = $request->input('patient_date_of_birth') ? $request->input('patient_date_of_birth') : $limbo->date_of_birth;
                    $limbo->zip_code = $request->input('patient_zip_code') ? $request->input('patient_zip_code') : $limbo->zip_code;
                    $limbo->save();

                    $item->limbo_id = $limbo->id;
                }

                $item->save();
                $item->refresh();

                AuditLog::createLog(AuditLog::TYPE_CREATE_PRESCRIPTION, AuditLog::buildPrescriptionData($item, $active));

                DB::connection()->getPdo()->commit();
            } catch (\Exception $e) {
                $errors = $e->getMessage();
                DB::connection()->getPdo()->rollBack();
                AuditLog::createLog(AuditLog::TYPE_FAILED_PRESCRIPTION, ['request' => $request->input(), 'errors' => $errors]);
                return $this->returnError($errors, 500);
            }

            return $this->returnSuccess($item->getData(), $this->status_success);
        } else {
            $errors = $this->validationErrors();
            AuditLog::createLog(AuditLog::TYPE_FAILED_VAL_PRESCRIPTION, ['request' => $request->input(), 'errors' => $errors]);
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function getByPatient(Request $request, $patient_id)
    {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            //'product_ids' => 'nullable|array',
            //'product_ids.*' => 'exists:products,id',
        );


        if ($this->validateRequest($input, $rules)) {
            $filters = [];
            $filters['patient_id'] = $patient_id;
            // if ($request->input('product_ids')) {
            //     $filters['product_ids'] = $request->input('product_ids');
            // }

            $items = Prescription::filter($filters);

            $tmp = [];
            foreach ($items as $item) {
                $tmp[] = $item->getData();
            }

            return $this->returnSuccess($tmp, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function get(Request $request, $patient_id, $id)
    {
        $patient = Patient::find($patient_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$patient_id}", $this->status_bad_request);
        }

        $item = Prescription::find($id);
        if ($item) {
            return $this->returnSuccess($item->getData(), $this->status_success);
        }

        return $this->returnError("Prescription Not Found - {$id}", $this->status_bad_request);
    }

    public function triggerEvent(Request $request, $id)
    {
        $prescription = Prescription::find($id);
        if (!$prescription) {
            return $this->returnError("Prescription Not Found - {$id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'event' => 'required|string|in:renewal,refill',
        );

        if ($this->validateRequest($input, $rules)) {
            $drug = Drug::getOneBy('ndc', $prescription->ndc);
            $user = $prescription->user;
            if ($user) {
                if ($request->input('event') == 'renewal') {
                    sendEmail($user->email, "It's time to renew your prescription!", 'rx_renew_reminder', [
                        'name' => $user->first_name,
                        'drug_name' => $drug ? $drug->labeler_name : '',
                        'id' => $id,
                    ]);
                } elseif ($request->input('event') == 'refill') {
                    sendEmail($user->email, "Your prescription is ready for a refill!", 'rx_refill_reminder', [
                        'name' => $user->first_name,
                        'drug_name' => $drug ? $drug->labeler_name : '',
                        'quantity' => $prescription->quantity_written,
                        'id' => $id,
                    ]);
                }
            }

            return $this->returnSuccess('Success', $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }
}
