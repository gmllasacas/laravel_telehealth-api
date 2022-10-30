<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use Illuminate\Http\Request;
use DB;
use Auth;

class DrugController extends ApiController
{
    public function create(Request $request) {
        $input = $request->input();
        $rules = array(
            'active_ingredient' => 'nullable|string',
            'brand_name' => 'nullable|string',
            'description' => 'nullable|string',
            'gcn' => 'nullable|string',
            'group_id' => 'nullable|integer',
            'image_url' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'labeler_name' => 'nullable|string',
            'name' => 'required|string',
            'ndc' => 'required|string',
            'pack_form' => 'nullable|string',
            'pack_size' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'route' => 'nullable|string',
            'strength' => 'nullable|string',
            'type' => 'nullable|string',
            'medication_type' => 'required|string',
        );


        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $item = Drug::create($input);
                $item->is_active = $request->input('is_active', 1);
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
        $item = Drug::find($id);
        if (!$item) {
            return $this->returnError("Drug Not Found - {$id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'active_ingredient' => 'nullable|string',
            'brand_name' => 'nullable|string',
            'description' => 'nullable|string',
            'gcn' => 'nullable|string',
            'group_id' => 'nullable|integer',
            'image_url' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'labeler_name' => 'nullable|string',
            'name' => 'required|string',
            'ndc' => 'required|string',
            'pack_form' => 'nullable|string',
            'pack_size' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'route' => 'nullable|string',
            'strength' => 'nullable|string',
            'type' => 'nullable|string',
            'medication_type' => 'required|string',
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
        $items = Drug::all();

        $tmp = [];
        foreach ($items as $item) {
            $tmp[] = $item->getData();
        }

        return $this->returnSuccess($tmp, $this->status_success);
    }

    public function get(Request $request, $id) {
        $item = Drug::find($id);
        if ($item) {
            return $this->returnSuccess($item->getData(), $this->status_success);
        }

        return $this->returnError("Drug Not Found - {$id}", $this->status_bad_request);
    }

    public function delete(Request $request, $id) {
        $item = Drug::find($id);
        if (!$item) {
            return $this->returnError("Drug Not Found - {$id}", $this->status_bad_request);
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
