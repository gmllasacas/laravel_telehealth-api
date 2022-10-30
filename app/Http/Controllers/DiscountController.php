<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use DB;
use Auth;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class DiscountController extends ApiController
{
    public function create(Request $request, $tenant_id)
    {
        $tenant = Tenant::find($tenant_id);
        if (!$tenant) {
            return $this->returnError("Tenant Not Found - {$tenant_id}", $this->status_bad_request);
        }

        if (Auth::user()->role == User::ROLE_PARTNER_ADMIN && Auth::user()->tenant_id != $tenant_id) {
            return $this->returnError("Access restricted", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'discount_type_id' => 'required|exists:discount_types,id',
            'start_at' => 'required|date|date_format:Y-m-d',
            'expire_at' => 'required|date|date_format:Y-m-d',
            'code' => 'required|string',
            'product_id' => [
                'nullable',
                'string',
                Rule::requiredIf($input['discount_type_id'] == 1 || $input['discount_type_id'] == 2),
                'exists:products,id',
            ],
            'amount_type' => 'nullable|string',
            'amount' => 'required|numeric',
            'usage_cap' => 'required|numeric',
        );

        if ($this->validateRequest($input, $rules)) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $start_at = Carbon::createFromFormat('Y-m-d', $input['start_at']);
                $expire_at = Carbon::createFromFormat('Y-m-d', $input['expire_at']);

                if ($start_at->gt($expire_at)) {
                    return $this->returnError("The Expiration Date is Invalid", $this->status_bad_request);
                }

                $where = [
                    ['status', 1],
                    ['discount_type_id', $input['discount_type_id']],
                    ['code', $input['code']]
                ];

                switch ($input['discount_type_id']) {
                    case 1:
                        $input['tenant_id'] = $tenant_id;
                        $input['product_id'] = $input['product_id'];
                        \array_push($where, ['tenant_id', $input['tenant_id']]);
                        \array_push($where, ['product_id', $input['product_id']]);
                        break;
                    case 2:
                        $input['tenant_id'] = null;
                        $input['product_id'] = $input['product_id'];
                        \array_push($where, ['product_id', $input['product_id']]);
                        break;
                    case 3:
                        $input['tenant_id'] = $tenant_id;
                        $input['product_id'] = null;
                        \array_push($where, ['tenant_id', $input['tenant_id']]);
                        break;
                    case 4:
                        $input['tenant_id'] = null;
                        $input['product_id'] = null;
                        break;
                    default:
                        return $this->returnError("Discount Type Not Defined", $this->status_bad_request);
                        break;
                }

                $existing = Discount::where($where)->first();
                if ($existing) {
                    return $this->returnError("Discount Code Already Exists - {" . $input['code'] . "}", $this->status_bad_request);
                }

                $item = Discount::create($input);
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

    public function get(Request $request)
    {
        $input = $request->input();
        $discount_type_id = 4;
        $rules = array(
            'code' => 'required|string',
            'tenant_id' => 'nullable|string',
            'product_id' => 'nullable|string'
        );

        if ($this->validateRequest($input, $rules)) {
            $where = [
                ['status', 1],
                ['code', $input['code']],
            ];

            if (isset($input['tenant_id'])) {
                $discount_type_id = 3;
                \array_push($where, ['tenant_id', $input['tenant_id']]);
            }

            if (isset($input['product_id'])) {
                $discount_type_id = 2;
                \array_push($where, ['product_id', $input['product_id']]);
            }

            if (isset($input['tenant_id']) && isset($input['product_id'])) {
                $discount_type_id = 1;
            }

            \array_push($where, ['discount_type_id', $discount_type_id]);

            if (Discount::where($where)->count() == 0) {
                $discount = Discount::where([
                    ['status', 1],
                    ['code', $input['code']],
                ])
                ->where(function ($query) use ($input) {
                    if (isset($input['tenant_id'])) {
                        $query->orWhere('tenant_id', $input['tenant_id']);
                    }
                    if (isset($input['product_id'])) {
                        $query->orWhere('product_id', $input['product_id']);
                    }
                })
                ->orderByDesc('discount_type_id')->first();
            } else {
                $discount = Discount::where($where)->orderByDesc('discount_type_id')->first();
            }

            if ($discount) {
                $start_at = Carbon::createFromFormat('Y-m-d H:i:s', $discount->start_at . ' 00:00:00');
                $expire_at = Carbon::createFromFormat('Y-m-d H:i:s', $discount->expire_at . ' 23:59:59');
                $now = Carbon::now()->format('Y-m-d H:i:s');

                if ($expire_at->lte($now)) {
                    return $this->returnError("Discount Code is expired.", $this->status_bad_request);
                }

                if ($start_at->gte($now)) {
                    return $this->returnError("Discount Code is not yet available to use.", $this->status_bad_request);
                }

                if ($discount->usage->count() >= $discount->usage_cap) {
                    return $this->returnError('Discount Code completely used.', $this->status_bad_request);
                }

                return $this->returnSuccess($discount, $this->status_success);
            }

            return $this->returnError("Discount Code Not Found - {" . $input['code'] . "}", $this->status_bad_request);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function deactivate(Request $request)
    {
        $input = $request->input();
        \Illuminate\Support\Facades\Log::info(json_encode($request->all()));

        $rules = array(
            'code' => 'required|string',
            'tenant_id' => 'nullable|string',
            'product_id' => 'nullable|string'
        );

        if ($this->validateRequest($input, $rules)) {
            $where = [
                ['status', 1],
                ['code', $input['code']],
            ];

            $discount_type_id = 4;

            if (isset($input['tenant_id'])) {
                $discount_type_id = 3;
                \array_push($where, ['tenant_id', $input['tenant_id']]);
            }

            if (isset($input['product_id'])) {
                $discount_type_id = 2;
                \array_push($where, ['product_id', $input['product_id']]);
            }

            if (isset($input['tenant_id']) && isset($input['product_id'])) {
                $discount_type_id = 1;
            }

            \array_push($where, ['discount_type_id', $discount_type_id]);

            \Illuminate\Support\Facades\Log::info(json_encode($where));

            $item = Discount::where($where)->first();
            if ($item) {
                $item->fill(['status' => 2]);
                $item->save();

                $item->refresh();

                return $this->returnSuccess('Success', $this->status_success);
            }

            return $this->returnError("Discount Code Not Found - {" . $input['code'] . "}", $this->status_bad_request);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }
}
