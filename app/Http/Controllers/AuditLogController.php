<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use DB;
use Auth;

class AuditLogController extends ApiController
{
	public function getAll(Request $request) {
        $input = $request->input();
        $rules = [
            'user_id' => 'nullable|exists:users,id',
            'type' => 'nullable|in:'.AuditLog::getTypes(true),
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
            'sort_by' => 'string|in:user_id,type',
            'sort_order' => 'string|required_with:sort_by',
            'limit' => 'int|min:1',
            'offset' => 'int|min:0',
        ];

        if ($this->validateRequest($input, $rules)) {
            $filters = $input;

            $limit = trim($request->input('limit', 10));
            $offset = $request->input('offset') ? $request->input('offset') : 0;
            $data = AuditLog::search($filters, $limit, $offset);

            return $this->returnSuccess($data, $this->status_success);
        } else {
            $errors = $this->validationErrors();

            return $this->returnError($errors, $this->status_bad_request);
        }
	}
}
