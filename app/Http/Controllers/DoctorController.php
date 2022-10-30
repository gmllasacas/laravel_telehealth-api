<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use DB;
use Auth;

class DoctorController extends ApiController
{
    public function create(Request $request) {
        $input = $request->input();
        $rules = array(
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'number' => 'required|string',
            'address_1' => 'required|string',
            'address_2' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip_code' => 'required|string',
            'phone_number' => 'nullable|string',
        );


        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $item = Doctor::create($input);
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

    public function update(Request $request, $id) {
        $item = Doctor::find($id);
        if (!$item) {
            return $this->returnError("Doctor Not Found - {$id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'number' => 'required|string',
            'address' => 'nullable|string',
            'phone_number' => 'nullable|string',
        );


        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $item->fill($input);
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

    public function getAll(Request $request) {
        $items = Doctor::all();

        $tmp = [];
        foreach ($items as $item) {
            $tmp[] = $item->getData();
        }

        return $this->returnSuccess($tmp, $this->status_success);
    }

    public function get(Request $request, $id) {
        $item = Doctor::find($id);
        if ($item) {
            return $this->returnSuccess($item->getData(), $this->status_success);
        }

        return $this->returnError("Doctor Not Found - {$id}", $this->status_bad_request);
    }

    public function delete(Request $request, $id) {
        $item = Doctor::find($id);
        if (!$item) {
            return $this->returnError("Doctor Not Found - {$id}", $this->status_bad_request);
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
}
