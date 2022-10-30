<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\PRC;
use Illuminate\Http\Request;
use DB;

class OTCController extends ApiController
{
	public function order(Request $request) {
		$input = $request->input();
		$rules = array(
			'order' => 'string|required',
			'product_id' => 'string|required',
			'tenant' => 'string|required',
			'shipping_method' => 'string|required',
			'quantity' => 'integer|required|min:1',
			'order_ship_city' => 'string|required',
			'order_ship_postal' => 'string|required',
			'order_ship_state' => 'string|nullable',
			'order_ship_name' => 'string|required|max:50',
			'order_ship_address1' => 'string|required|max:100',
			'order_ship_address2' => 'string|nullable|max:100',
		);


		if ($this->validateRequest($input, $rules)) {
			try {
				DB::connection()->getPdo()->beginTransaction();

				$inventory = Inventory::getByPartnerAndProduct($input['tenant'], $input['product_id']);
				if ($inventory && $inventory->quantity >= $input['quantity']) {
					$inventory->quantity -= $input['quantity'];
					$inventory->save();

					$data = [
						'platform_name' => config('app.name'),
						'platform_order_number' => $input['order'],
						'taxes_duties_paid_by' => "Receiver",
						'allow_courier_fallback' => false,
						'destination_country_alpha2' => "US",
						'destination_city' => $input['order_ship_city'],
						'destination_postal_code' => $input['order_ship_postal'],
						'destination_name' => $input['order_ship_name'],
						'destination_address_line_1' => $input['order_ship_address1'],
						'destination_phone_number' => "1-844-633-5400",
						'buyer_notes' => "Your health is our priority",
						'order_tag_list' => [$input['tenant'], $input['shipping_method']],
						'total_actual_weight' => $input['quantity'] * $inventory->weight,
						'items' => [
							[
								'description' => $inventory->description,
								'sku' => $input['product_id'],
								'category' => "health_beauty",
								'declared_currency' => "USD",
								'declared_customs_value' => 1,
								'quantity' => $input['quantity']
							]
						],
						'box' => [
							'length' => $inventory->length,
							'width' => $inventory->width,
							'height' => $inventory->height,
						],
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
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
					curl_setopt($ch, CURLOPT_HEADER, FALSE);
					curl_setopt($ch, CURLOPT_POST, TRUE);
					curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
					curl_setopt($ch, CURLOPT_HTTPHEADER, array(
						"Content-Type: application/json",
						"Authorization: Bearer ".config('app.easyship_token')
					));

					$response = curl_exec($ch);
					curl_close($ch);
				}

				DB::connection()->getPdo()->commit();
			} catch (\Exception $e) {
				DB::connection()->getPdo()->rollBack();
				return $this->returnError($e->getMessage(), $this->status_bad_request);
			}

			return $this->returnSuccess('Success', $this->status_success);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}
}
