<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderLineItem;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Discount;
use App\Models\DiscountUsage;
use DevelopersIntegration\DevelopersIntegration;
use Illuminate\Http\Request;
use DB;
use Auth;
use MedvantxIntegration\MedvantxIntegration;
use Carbon\Carbon;

class OrderController extends ApiController
{
    public function create(Request $request)
    {
        $telehealth_enabled = 0;
        if ($request->input('line_items.0.product_id')) {
            $product = Product::find($request->input('line_items.0.product_id'));
            $telehealth_enabled = $product ? $product->telehealth_enabled : 0;
        }

        $doctor_validation = $telehealth_enabled ? 'string' : 'required_if:rx_type,' . Order::RX_TYPE_REQUEST;
        $inv_validation = $request->input('rx_type') ? '' : '|exists:inventories,product_id';

        $input = $request->input();
        $rules = array(
            'order_amount' => 'required|numeric|min:0',
            'shipping_amount' => 'required|numeric|min:0',
            'user_id' => 'string|nullable',
            'shipping_address_id' => Auth::guard('api')->guest() ? 'string|nullable|exists:addresses,id' : 'string|required|exists:addresses,id',
            'billing_address_id' => Auth::guard('api')->guest() ? 'string|nullable|exists:addresses,id' : 'string|required|exists:addresses,id',
            'tenant_name' => 'string|required',
            'tenant_id' => 'required|exists:tenants,id',
            'shipping_method' => 'string|required',
            'order_ship_city' => 'string|required',
            'order_ship_postal' => 'string|required',
            'order_ship_state' => 'string|nullable',
            'order_ship_name' => 'string|required|max:50',
            'order_ship_address1' => 'string|required|max:100',
            'order_ship_address2' => 'string|nullable|max:100',
            'email' => 'email|required',
            'first_name' => 'string|required',
            'line_items' => 'array|required',
            'line_items.*.line_number' => 'integer|required|min:0',
            'line_items.*.product_id' => 'string|required',
            'line_items.*.product_ndc' => 'string|required' . $inv_validation,
            'line_items.*.product_display_name' => 'nullable|string',
            'line_items.*.quantity' => 'integer|required|min:1',
            'line_items.*.price' => 'numeric|required|min:0',
            'payment' => 'array|required',
            'payment.cc_last4' => 'string|required',
            'payment.cc_type' => 'string|required',
            'payment.cc_id' => 'string|nullable',
            'payment.trans_uuid' => 'string|required',
            'payment.trans_type' => 'string|required',
            'payment.trans_amount' => 'string|required',
            'payment.trans_number' => 'string|required',
            'payment.trans_status' => 'string|required',
            'payment.trans_description' => 'string|required',
            'payment.trans_record_date' => 'date|required',
            'prescription_id' => 'exists:prescriptions,id|nullable',
            'refill' => 'boolean|nullable|required_with:prescription_id',
            'rx_renew' => 'boolean|nullable',
            'rx_type' => 'nullable|required_with:prescription_id,doctor_npi,pharmacy_name|in:' . Order::getRXTypes(true),
            'doctor_npi' => 'nullable|' . $doctor_validation,
            'doctor_first_name' => 'nullable|' . $doctor_validation,
            'doctor_last_name' => 'nullable|' . $doctor_validation,
            'doctor_reg_number' => 'nullable|string',
            'doctor_address' => 'nullable|' . $doctor_validation,
            'doctor_city' => 'nullable|' . $doctor_validation,
            'doctor_state' => 'nullable|' . $doctor_validation,
            'doctor_zip' => 'nullable|' . $doctor_validation,
            'doctor_phone' => 'nullable|string',
            'doctor_fax' => 'nullable|string',
            'doctor_email' => 'nullable|string',
            'pharmacy_name' => 'nullable|string|required_if:rx_type,' . Order::RX_TYPE_TRANSFER,
            'pharmacy_address_1' => 'nullable|string|required_if:rx_type,' . Order::RX_TYPE_TRANSFER,
            'pharmacy_address_2' => 'string|nullable',
            'pharmacy_city' => 'nullable|string|required_if:rx_type,' . Order::RX_TYPE_TRANSFER,
            'pharmacy_state' => 'nullable|string|required_if:rx_type,' . Order::RX_TYPE_TRANSFER,
            'pharmacy_zipcode' => 'nullable|string|required_if:rx_type,' . Order::RX_TYPE_TRANSFER,
            'pharmacy_phone' => 'string|nullable',
            'medvantx_shipping_id' => 'string|nullable',
            'assessment_id' => 'string|nullable',
            'encounter_id' => 'string|nullable',
            'min_delivery_time' => 'int|nullable|min:1',
            'max_delivery_time' => 'int|nullable|min:1',
            'discount_id' => 'string|nullable',
        );

        if ($this->validateRequest($input, $rules)) {
            $discount = null;
            if ($request->input('discount_id')) {
                $discount = Discount::find($request->input('discount_id'));

                if (!$discount || ($discount->tenant_id && $discount->tenant_id !== $request->input('tenant_id'))) {
                    return $this->returnError('Discount ' . $request->input('discount_id') . ' is invalid.', $this->status_bad_request);
                }

                $start_at = Carbon::createFromFormat('Y-m-d H:i:s', $discount->start_at . ' 00:00:00');
                $expire_at = Carbon::createFromFormat('Y-m-d H:i:s', $discount->expire_at . ' 23:59:59');
                $now = Carbon::now()->format('Y-m-d H:i:s');

                if ($expire_at->lte($now)) {
                    return $this->returnError('Discount ' . $request->input('discount_id') . ' is expired.', $this->status_bad_request);
                }

                if ($start_at->gte($now)) {
                    return $this->returnError('Discount ' . $request->input('discount_id') . ' is not yet available to use.', $this->status_bad_request);
                }

                if ($discount->usage->count() >= $discount->usage_cap) {
                    return $this->returnError('Discount ' . $request->input('discount_id') . ' completely used.', $this->status_bad_request);
                }
            }

            try {
                DB::connection()->getPdo()->beginTransaction();

                $order_number = Order::generateOrderNumber((bool) $request->input('rx_type'));

                if ($request->input('rx_type') && Auth::user()) {
                    $input['user_id'] = $request->input('user_id') ? $request->input('user_id') : Auth::user()->id;
                }
                $order = new Order();
                $order->fill($input);
                $order->status = $request->input('rx_type') ? Order::STATUS_RECEIVED : Order::STATUS_PENDING;
                $order->order_number = $order_number;
                $order->save();
                $order->refresh();

                if ($prescription = $order->prescription) {
                    $prescription->available_to_refill = 0;
                    $prescription->save();
                }

                $ship_items = [];
                $total_weight = 0;
                $calculated_subtotal = 0.0;

                if (isset($input['line_items'])) {
                    foreach ($input['line_items'] as $item) {
                        $product = Product::getByIdAndTenantId($item['product_id'], $input['tenant_id']);
                        if (!$product) {
                            DB::connection()->getPdo()->rollBack();
                            return $this->returnError('Product ' . $item['product_id'] . ' not found for tenant.', $this->status_bad_request);
                        }

                        $unit_price = $product->price !== null ? (float) $product->price : (float) $item['price'];
                        $calculated_subtotal += $unit_price * (int) $item['quantity'];

                        $line_item = new OrderLineItem();
                        $line_item->fill($item);
                        $line_item->price = $unit_price;
                        $line_item->order_id = $order->id;
                        $line_item->save();

                        $inventory = Inventory::getOneBy('product_id', $item['product_ndc']);

                        if ($inventory) {
                            $ship_items[] = [
                                'description' => $inventory->description,
                                'sku' => $item['product_ndc'],
                                'category' => "health_beauty",
                                'declared_currency' => "USD",
                                'declared_customs_value' => 1,
                                'quantity' => $item['quantity'],
                                'length' => $inventory->length,
                                'width' => $inventory->width,
                                'height' => $inventory->height,
                            ];
                            $total_weight += $item['quantity'] * $inventory->weight;
                        }
                    }
                }

                if (!$discount && (float) $order->order_amount < $calculated_subtotal) {
                    DB::connection()->getPdo()->rollBack();
                    return $this->returnError('Order amount cannot be less than product subtotal.', $this->status_bad_request);
                }

                if (isset($input['payment'])) {
                    $payment = new Payment();
                    $payment->fill($input['payment']);
                    $payment->order_id = $order->id;
                    $payment->save();

                    $order->cc_last4 = $payment->cc_last4;
                    $order->save();
                }

                if (isset($input['discount_id'])) {
                    $dataDiscountUsage = [
                        'discount_id' => $input['discount_id'],
                        'order_id' => $order->id,
                    ];
                    $discountUsage = new DiscountUsage();
                    $discountUsage->fill($dataDiscountUsage);
                    $discountUsage->save();
                }

                if (!$request->input('rx_type')) {
                    $data = [
                        'platform_name' => config('app.name'),
                        'platform_order_number' => $order->order_number,
                        'taxes_duties_paid_by' => "Receiver",
                        'allow_courier_fallback' => false,
                        'destination_country_alpha2' => "US",
                        'destination_city' => $input['order_ship_city'],
                        'destination_postal_code' => $input['order_ship_postal'],
                        'destination_name' => $input['order_ship_name'],
                        'destination_address_line_1' => $input['order_ship_address1'],
                        'destination_phone_number' => "1-844-633-5400",
                        'buyer_notes' => "Your health is our priority",
                        'order_tag_list' => [$input['tenant_name'], $input['shipping_method']],
                        'total_actual_weight' => $total_weight,
                        'items' => $ship_items,
                    ];

                    if ($request->input('order_ship_state')) {
                        $data['destination_state'] = $request->input('order_ship_state');
                    }

                    if ($request->input('order_ship_address2')) {
                        $data['destination_address_line_2'] = $request->input('order_ship_address2');
                    }

                    $data = json_encode($data);

                    $ch = curl_init();

                    curl_setopt($ch, CURLOPT_URL, "https://api.easyship.com/shipment/v1/shipments");
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HEADER, false);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                        "Content-Type: application/json",
                        "Authorization: Bearer " . config('app.easyship_token')
                    ));


                    $response = curl_exec($ch);
                    $response = json_decode($response, true);
                    if ($response && isset($response['shipment'])) {
                        $order->easyship_shipment_id = $response['shipment']['easyship_shipment_id'];

                        if (isset($response['shipment']['rates'][0])) {
                            $order->min_delivery_time = $response['shipment']['rates'][0]['min_delivery_time'];
                            $order->max_delivery_time = $response['shipment']['rates'][0]['max_delivery_time'];
                        }

                        $order->save();
                    }

                    curl_close($ch);
                } else {
                    $order->save();
                }

                // echo view('emails.order_created', [
                //      'name' => $input['first_name'],
                //      'order_number' => $order->order_number,
                // ]);
                // die();
                if ($request->input('email') && !$request->input('rx_type')) {
                    sendEmail($input['email'], 'Your ' . config('app.name') . ' order has been placed!', 'order_created', [
                        'name' => $input['first_name'],
                        'order_number' => $order->order_number,
                    ]);
                } elseif ($request->input('email') && $request->input('rx_type')) {
                    sendEmail($input['email'], 'Your order has been placed with ' . config('app.name') . '!', 'rx_order_created', [
                        'name' => $input['first_name'],
                        'order_number' => $order->order_number,
                    ]);
                }

                $sms_pref = false;
                if (isset($order->patient->communication_preference) && $order->patient->communication_preference) {
                    $sms_pref = $order->patient->communication_preference->sms_notifications;
                }
                if ($order->patient && $order->patient->primary_phone && $sms_pref) {
                    $text = 'Your ' . config('app.name') . ' order has been placed! Click the link below to view your order. '
                        . env('ECOMMERCE_PORTAL_BASE_URL') . '/orders/' . $order->order_number
                        . ' Text "STOP" to opt out of text alerts';
                    sendSMS($order->patient->primary_phone, $text);
                }

                if (Auth::user() && ($order->rx_type || $order->refill || $order->rx_renew)) { //send only if RX
                    $integration = new MedvantxIntegration();

                    $patient = Auth::user()->patient ? Auth::user()->patient : null;

                    if (!$patient && $request->input('user_id')) {
                        $patient = Patient::find($request->input('user_id'));
                    }

                    if ($patient) {
                        if (!$patient->medvantx_id) {
                            $integration->setPatient($patient);
                        }

                        $order->medvantx_id = $integration->createOrder($order, $patient, $input);
                        $order->save();
                    }
                }

                AuditLog::createLog(AuditLog::TYPE_CREATE_ORDER, AuditLog::buildOrderData($order));

                DB::connection()->getPdo()->commit();
            } catch (\Exception $e) {
                $errors = $e->getMessage();
                DB::connection()->getPdo()->rollBack();
                AuditLog::createLog(AuditLog::TYPE_FAILED_ORDER, ['request' => $request->input(), 'errors' => $errors]);
                return $this->returnError($errors, $this->status_bad_request);
            }

            return $this->returnSuccess($order->order_number, $this->status_success);
        } else {
            $errors = $this->validationErrors();
            AuditLog::createLog(AuditLog::TYPE_FAILED_VAL_ORDER, ['request' => $request->input(), 'errors' => $errors]);
            return $this->returnError($errors, $this->status_bad_request);
        }
    }

    public function get(Request $request, $order_number)
    {

        if (Auth::user()->role == 'consumer') {
            $order = Order::where('order_number', $order_number)
                ->where('user_id', Auth::user()->id)
                ->first();
        } else {
            $order = Order::getOneBy('order_number', $order_number);
        }

        if ($order) {
            return $this->returnSuccess($order->getData(), $this->status_success);
        }

        return $this->returnError("Order Not Found - {$order_number}", $this->status_bad_request);
    }

    public function getAllByUser(Request $request, $user_id)
    {
        $patient = Patient::find($user_id);
        if (!$patient) {
            return $this->returnError("Patient Not Found - {$user_id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
        );

        if ($this->validateRequest($input, $rules)) {
            $filters = [];
            $filters['user_id'] = $user_id;
            if ($request->input('product_ids')) {
                $filters['product_ids'] = $request->input('product_ids');
            }

            $items = Order::filter($filters);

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

    public function easyshipWebhook(Request $request)
    {
        $input = $request->input();

        try {
            DB::connection()->getPdo()->beginTransaction();

            if (isset($input['event_type'])) {
                if ($input['event_type'] == "shipment.tracking.status.changed") {
                    $shipment_id = $input['tracking_status']['easyship_shipment_id'];
                    $order = Order::getOneBy('easyship_shipment_id', $shipment_id);

                    if ($order && $input['tracking_status']['status'] == 'In Transit To Customer') {
                        $order->status = Order::STATUS_SHIPPED;
                        $order->tracking_number = $input['tracking_status']['tracking_number'];
                        $order->save();

                        sendEmail($order->email, 'Your ' . config('app.name') . ' order has been shipped!', 'order_shipped', [
                            'name' => $order->first_name,
                            'tracking_number' => $order->tracking_number,
                            'order_number' => $order->order_number,
                            'order' => $order,
                        ]);

                        $sms_pref = false;
                        if (isset($order->patient->communication_preference) && $order->patient->communication_preference) {
                            $sms_pref = $order->patient->communication_preference->sms_notifications;
                        }
                        if ($order->patient && $order->patient->primary_phone && $sms_pref) {
                            $text = 'Your ' . config('app.name') . ' order has shipped. Track its status here. '
                                . $order->getTrackingLink()
                                . ' Text "STOP" to opt out of text alerts';
                            sendSMS($order->patient->primary_phone, $text);
                        }
                    }
                }
            }

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();
            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }

        return $this->returnSuccess('Success', $this->status_success);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);
        if (!$order) {
            return $this->returnError("Order Not Found - {$id}", $this->status_bad_request);
        }

        $input = $request->input();
        $rules = array(
            'status' => 'required|string|in:OrderReceived,OrderProcessing,Cancelled,Shipped',
            'tracking_number' => 'nullable|string',
            'prescription_id' => 'exists:prescriptions,id|nullable',
        );

        if ($this->validateRequest($input, $rules)) {
            $old_status = $order->status;

            $email_pref = true;
            $sms_pref = false;

            if (isset($order->patient->communication_preference) && $order->patient->communication_preference) {
                $email_pref = $order->patient->communication_preference->email_order_status_updates;
                $sms_pref = $order->patient->communication_preference->sms_notifications;
            }

            $order->fill($input);
            $order->status = strtolower($order->status);
            $order->save();

            if ($old_status != $order->status) {
                if ($request->input('status') == 'Cancelled') {
                    if ($email_pref) {
                        sendEmail($order->email, 'You order has been cancelled!', 'rx_order_cancelled', [
                            'name' => $order->first_name,
                            'order_number' => $order->order_number,
                        ]);
                    }
                    if ($order->patient && $order->patient->primary_phone && $sms_pref) {
                        $text = 'We have not received your prescription and have cancelled your order. See order details here. '
                            . env('ECOMMERCE_PORTAL_BASE_URL') . '/orders/' . $order->order_number
                            . ' Text "STOP" to opt out of text alerts';
                        sendSMS($order->patient->primary_phone, $text);
                    }
                } elseif ($request->input('status') == 'OrderProcessing') {
                    if ($email_pref) {
                        sendEmail($order->email, 'Your prescription has been received', 'rx_order_received', [
                            'name' => $order->first_name,
                            'order_number' => $order->order_number,
                        ]);
                    }

                    if ($order->patient && $order->patient->primary_phone && $sms_pref) {
                        $text = 'We have received your prescription and will fill your order. See order details here. '
                            . env('ECOMMERCE_PORTAL_BASE_URL') . '/orders/' . $order->order_number
                            . ' Text "STOP" to opt out of text alerts';
                        sendSMS($order->patient->primary_phone, $text);
                    }
                } elseif ($request->input('status') == 'Shipped') {
                    if ($email_pref) {
                        sendEmail($order->email, 'Your order has been shipped!', 'rx_order_shipped', [
                            'name' => $order->first_name,
                            'order_number' => $order->order_number,
                            'tracking_number' => $order->tracking_number,
                            'order' => $order,
                        ]);
                    }

                    if ($order->patient && $order->patient->primary_phone && $sms_pref) {
                        $text = 'Your ' . config('app.name') . ' order has shipped. Track its status here. '
                            . $order->getTrackingLink()
                            . ' Text "STOP" to opt out of text alerts';
                        sendSMS($order->patient->primary_phone, $text);
                    }
                }

                if ($order->checkReviveNDCList()) {
                    $integration = new DevelopersIntegration();
                    $integration->setEvent($order->order_number, $order->status, $order->tracking_number);
                }
            }


            return $this->returnSuccess('Success', $this->status_success);
        } else {
            $errors = $this->validationErrors();
            return $this->returnError($errors, $this->status_bad_request);
        }
    }
}
