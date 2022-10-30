<div class="horizontal-line"></div>
<h1 id='order'>Order</h1>
    <h2 id='order-create'>Create</h2>

    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data":"otc-10000",
  "status":200
}
        </code>
    </pre>

    <p>
        To create order
        <code class="prettyprint">POST</code> request. In the response you'll get order number
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_order.create') }}</code></p>

    <h3 id="order-create-parameters">Query Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Optional?</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>order_amount</td>
            <td>No</td>
            <td>Order amount.</td>
        </tr>
        <tr>
            <td>shipping_amount</td>
            <td>No</td>
            <td>Shipping amount.</td>
        </tr>
        <tr>
            <td>user_id</td>
            <td>Yes</td>
            <td>User id.</td>
        </tr>
        <tr>
            <td>shipping_address_id</td>
            <td>No</td>
            <td>Shipping address id. <strong>Optional for Guest Checkout</strong></td>
        </tr>
        <tr>
            <td>billing_address_id</td>
            <td>No</td>
            <td>Billing address id. <strong>Optional for Guest Checkout</strong></td>
        </tr>
        <tr>
            <td>tenant_name</td>
            <td>No</td>
            <td>Tenant Name.</td>
        </tr>
        <tr>
            <td>tenant_id</td>
            <td>No</td>
            <td>Tenant UUID.</td>
        </tr>
        <tr>
            <td>shipping_method</td>
            <td>No</td>
            <td>Shipping method. For example: "quicker"</td>
        </tr>
        <tr>
            <td>order_ship_city</td>
            <td>No</td>
            <td>Destination City</td>
        </tr>
        <tr>
            <td>order_ship_postal</td>
            <td>No</td>
            <td>Destination postal code. Mandatory for most countries (if not applicable, leave null or 0)</td>
        </tr>
        <tr>
            <td>order_ship_state</td>
            <td>Yes</td>
            <td>Destination state. Mandatory for some countries (AU, CA, CN, MX, MY, US). Ideally, use the abbreviations (2 letters)</td>
        </tr>
        <tr>
            <td>order_ship_name</td>
            <td>No</td>
            <td>Receiver's name. Maximum: 50 characters</td>
        </tr>
        <tr>
            <td>order_ship_address1</td>
            <td>No</td>
            <td>Receiver's address line 1. Maximum: 100 characters</td>
        </tr>
        <tr>
            <td>order_ship_address2</td>
            <td>Yes</td>
            <td>Receiver's address line 2. Maximum: 100 characters</td>
        </tr>
        <tr>
            <td>email</td>
            <td>No</td>
            <td>Receiver's email.</td>
        </tr>
        <tr>
            <td>first_name</td>
            <td>No</td>
            <td>Receiver's first name</td>
        </tr>
        <tr>
            <td>line_items</td>
            <td>No</td>
            <td>Line items list..</td>
        </tr>
        <tr>
            <td>line_items => line_number</td>
            <td>No</td>
            <td>Line number.</td>
        </tr>
        <tr>
            <td>line_items => product_id</td>
            <td>No</td>
            <td>Product UUID.</td>
        </tr>
        <tr>
            <td>line_items => product_ndc</td>
            <td>No</td>
            <td>Product NDC.</td>
        </tr>
        <tr>
            <td>line_items => product_display_name</td>
            <td>Yes</td>
            <td>Product display name.</td>
        </tr>
        <tr>
            <td>line_items => quantity</td>
            <td>No</td>
            <td>Quantity.</td>
        </tr>
        <tr>
            <td>line_items => price</td>
            <td>No</td>
            <td>Price.</td>
        </tr>
        <tr>
            <td>payment => cc_last4</td>
            <td>No</td>
            <td>Credit card last 4 digits.</td>
        </tr>
        <tr>
            <td>payment => cc_type</td>
            <td>No</td>
            <td>Credit card type.</td>
        </tr>
        <tr>
            <td>payment => cc_id</td>
            <td>Yes</td>
            <td>Credit card id.</td>
        </tr>
        <tr>
            <td>payment => trans_uuid</td>
            <td>No</td>
            <td>Transaction uuid.</td>
        </tr>
        <tr>
            <td>payment => trans_type</td>
            <td>No</td>
            <td>Transaction type.</td>
        </tr>
        <tr>
            <td>payment => trans_amount</td>
            <td>No</td>
            <td>Transaction amount.</td>
        </tr>
        <tr>
            <td>payment => trans_number</td>
            <td>No</td>
            <td>Transaction number.</td>
        </tr>
        <tr>
            <td>payment => trans_status</td>
            <td>No</td>
            <td>Transaction status.</td>
        </tr>
        <tr>
            <td>payment => trans_description</td>
            <td>No</td>
            <td>Transaction description.</td>
        </tr>
        <tr>
            <td>payment => trans_record_date</td>
            <td>No</td>
            <td>Transaction record date time.</td>
        </tr>
        <tr>
            <td>prescription_id</td>
            <td>Yes</td>
            <td>Prescription UUID.</td>
        </tr>
        <tr>
            <td>refill</td>
            <td>Yes</td>
            <td>1 - Yes, 0 - No. Required with <strong>prescription_id</strong></td>
        </tr>
        <tr>
            <td>rx_renew</td>
            <td>Yes</td>
            <td>1 - Yes, 0 - No.</td>
        </tr>
        <tr>
            <td>rx_type</td>
            <td>Yes</td>
            <td>
                RX type.
                <ul>
                    @foreach(\App\Models\Order::getRXTypes() as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>doctor_npi</td>
            <td>Yes</td>
            <td>Doctor NPI. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_REQUEST }}</strong>. Optional for Telehealth enabled products.</td>
        </tr>
        <tr>
            <td>doctor_first_name</td>
            <td>Yes</td>
            <td>Doctor first name. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_REQUEST }}</strong>. Optional for Telehealth enabled products.</td>
        </tr>
        <tr>
            <td>doctor_last_name</td>
            <td>Yes</td>
            <td>Doctor last name. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_REQUEST }}</strong>. Optional for Telehealth enabled products.</td>
        </tr>
        <tr>
            <td>doctor_reg_number</td>
            <td>Yes</td>
            <td>Doctor registration name.</td>
        </tr>
        <tr>
            <td>doctor_address</td>
            <td>Yes</td>
            <td>Doctor address. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_REQUEST }}</strong>. Optional for Telehealth enabled products.</td>
        </tr>
        <tr>
            <td>doctor_city</td>
            <td>Yes</td>
            <td>Doctor city. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_REQUEST }}</strong>. Optional for Telehealth enabled products.</td>
        </tr>
        <tr>
            <td>doctor_state</td>
            <td>Yes</td>
            <td>Doctor state. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_REQUEST }}</strong>. Optional for Telehealth enabled products.</td>
        </tr>
        <tr>
            <td>doctor_zip</td>
            <td>Yes</td>
            <td>Doctor zip. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_REQUEST }}</strong>. Optional for Telehealth enabled products.</td>
        </tr>
        <tr>
            <td>doctor_phone</td>
            <td>Yes</td>
            <td>Doctor phone number.</td>
        </tr>
        <tr>
            <td>doctor_fax</td>
            <td>Yes</td>
            <td>Doctor fax.</td>
        </tr>
        <tr>
            <td>doctor_email</td>
            <td>Yes</td>
            <td>Doctor email address.</td>
        </tr>
        <tr>
            <td>pharmacy_name</td>
            <td>Yes</td>
            <td>Pharmacy name. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_TRANSFER }}</strong></td>
        </tr>
        <tr>
            <td>pharmacy_address_1</td>
            <td>Yes</td>
            <td>Pharmacy address 1. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_TRANSFER }}</strong></td>
        </tr>
        <tr>
            <td>pharmacy_address_2</td>
            <td>Yes</td>
            <td>Pharmacy address 2.</td>
        </tr>
        <tr>
            <td>pharmacy_city</td>
            <td>Yes</td>
            <td>Pharmacy city. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_TRANSFER }}</strong></td>
        </tr>
        <tr>
            <td>pharmacy_state</td>
            <td>Yes</td>
            <td>Pharmacy state. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_TRANSFER }}</strong></td>
        </tr>
        <tr>
            <td>pharmacy_zipcode</td>
            <td>Yes</td>
            <td>Pharmacy zip code. Required if <strong>rx_type={{ \App\Models\Order::RX_TYPE_TRANSFER }}</strong></td>
        </tr>
        <tr>
            <td>pharmacy_phone</td>
            <td>Yes</td>
            <td>Pharmacy phone.</td>
        </tr>
        <tr>
            <td>medvantx_shipping_id</td>
            <td>Yes</td>
            <td>Mevantx shipping ID.</td>
        </tr>
        <tr>
            <td>assessment_id</td>
            <td>Yes</td>
            <td>Telehealth assessment ID.</td>
        </tr>
        <tr>
            <td>encounter_id</td>
            <td>Yes</td>
            <td>Encounter ID.</td>
        </tr>
        <tr>
            <td>min_delivery_time</td>
            <td>Yes</td>
            <td>Minimum amount of days to delivery</td>
        </tr>
        <tr>
            <td>max_delivery_time</td>
            <td>Yes</td>
            <td>Maximum amount of days to delivery</td>
        </tr>
        <tr>
            <td>discount_id</td>
            <td>Yes</td>
            <td>Discount ID.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_order.create'),
        'method' => 'post',
        'id' => 'order-create-form',
        'form' => [
            'access_token' => ['text'],
            'guest_token' => ['text'],
            'order_amount' => ['text'],
			'shipping_amount' => ['text'],
			'user_id' => ['text']    ,
			'shipping_address_id' => ['text'],
			'billing_address_id' => ['text'],
			'tenant_name' => ['text'],
			'tenant_id' => ['text'],
			'shipping_method' => ['text'],
			'order_ship_city' => ['text'],
			'order_ship_postal' => ['text'],
			'order_ship_state' => ['text'],
			'order_ship_name' => ['text'],
			'order_ship_address1' => ['text'],
			'order_ship_address2' => ['text'],
			'email' => ['text'],
			'first_name' => ['text'],
			'line_items[0][line_number]' => ['text'],
			'line_items[0][product_id]' => ['text'],
			'line_items[0][product_ndc]' => ['text'],
			'line_items[0][product_display_name]' => ['text'],
			'line_items[0][quantity]' => ['text'],
			'line_items[0][price]' => ['text'],
			'line_items[1][line_number]' => ['text'],
			'line_items[1][product_id]' => ['text'],
			'line_items[1][product_ndc]' => ['text'],
			'line_items[1][product_display_name]' => ['text'],
			'line_items[1][quantity]' => ['text'],
			'line_items[1][price]' => ['text'],
			'payment[cc_last4]' => ['text'],
			'payment[cc_type]' => ['text'],
			'payment[cc_id]' => ['text'],
			'payment[trans_uuid]' => ['text'],
			'payment[trans_type]' => ['text'],
			'payment[trans_amount]' => ['text'],
			'payment[trans_number]' => ['text'],
			'payment[trans_status]' => ['text'],
			'payment[trans_description]' => ['text'],
			'payment[trans_record_date]' => ['text'],
			'prescription_id' => ['text'],
            'refill' => ['text'],
            'rx_renew' => ['text'],
            'rx_type' => ['text'],
            'doctor_npi' => ['text'],
            'doctor_first_name' => ['text'],
            'doctor_last_name' => ['text'],
            'doctor_reg_number' => ['text'],
            'doctor_address' => ['text'],
            'doctor_city' => ['text'],
            'doctor_state' => ['text'],
            'doctor_zip' => ['text'],
            'doctor_phone' => ['text'],
            'doctor_fax' => ['text'],
            'doctor_email' => ['text'],
            'pharmacy_name' => ['text'],
            'pharmacy_address_1' => ['text'],
            'pharmacy_address_2' => ['text'],
            'pharmacy_city' => ['text'],
            'pharmacy_state' => ['text'],
            'pharmacy_zipcode' => ['text'],
            'pharmacy_phone' => ['text'],
            'medvantx_shipping_id' => ['text'],
            'assessment_id' => ['text'],
            'encounter_id' => ['text'],
            'min_delivery_time' => ['text'],
            'max_delivery_time' => ['text'],
            'discount_id' => ['text'],
        ]]
    )

    <h2 id='get-order'>Get Specific Order</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "order_number": "otc-10000",
    "order_amount": 50.2,
    "shipping_amount": 10.05,
    "user_id": "253c804b-ed1e-4b37-9861-f3b397da996a",
    "email": null,
    "first_name": null,
    "cc_last4": null,
    "shipping_address_id": "test",
    "billing_address_id": "test",
    "tenant_id": "59625056-1cf1-4b07-a04e-68b44567d830",
    "status": "pending",
    "easyship_shipment_id": null,
    "tracking_number": null,
    "min_delivery_time": null,
    "max_delivery_time": null,
    "prescription_id": "59625056-1cf1-4b07-a04e-68b44567d830",
    "refill": 0,
    "rx_renew": 0,
    "rx_type": "rx_normal",
    "doctor_npi": null,
    "pharmacy_name": null,
    "pharmacy_address_1": null,
    "pharmacy_address_2": null,
    "pharmacy_city": null,
    "pharmacy_state": null,
    "pharmacy_phone": null,
    "pharmacy_zipcode": null,
    "medvantx_shipping_id": null,
    "assessment_id": null,
    "encounter_id": null,
    "created_at": "2021-03-16T10:14:10.000000Z",
    "updated_at": "2021-03-16T10:14:10.000000Z",
    "tenant_name": "medvantx",
    "line_items": [
      {
        "id": 3,
        "line_number": 1,
        "product_id": "test",
        "product_ndc": null,
        "quantity": 5,
        "price": 20,
        "created_at": "2021-03-16T10:14:10.000000Z",
        "updated_at": "2021-03-16T10:14:10.000000Z",
        "product_name": null
      },
      {
        "id": 4,
        "line_number": 2,
        "product_id": "test",
        "product_ndc": null,
        "quantity": 7,
        "price": 20.15,
        "created_at": "2021-03-16T10:14:10.000000Z",
        "updated_at": "2021-03-16T10:14:10.000000Z",
        "product_name": null
      }
    ],
    "prescription": "{Prescription object}"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific Order, you need to send
        <code class="prettyprint">GET</code> request with order number.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_order.get', ['order_number' => '|order_number|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_order.get', ['order_number' => '|order_number|']),
        'method' => 'get',
        'id' => 'get-order-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['order_number']]
    )

    <h2 id='all-orders-by-user'>Get All By User</h2>
    <blockquote>
        <p>
            In successful response you'll get list of items same as <a href="#get-order">Get Specific Order</a>.
            Optionally you can use product ids filter
        </p>
    </blockquote>

    <p>
        To get all Orders by user, you need to send
        <code class="prettyprint">GET</code> with Patient UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_order.all_by_user', ['user_id' => '|user_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_order.all_by_user', ['user_id' => '|user_id|']),
        'method' => 'get',
        'id' => 'all-orders-by-user-form',
        'form' => [
            'access_token' => ['text'],
            'product_ids[0]' => ['text'],
            'product_ids[1]' => ['text'],
        ],
        'add_url_parameters' => ['user_id']]
    )

    <h2 id='order-update-status'>Update Status</h2>
    @include('docs.responses.success')

    <p>
        To update order status, you need to send
        <code class="prettyprint">POST</code> with Order UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_order.update_status', ['id' => '|id|']) }}</code></p>

    <h3 id="order-update-status">Query Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Optional?</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>status</td>
            <td>No</td>
            <td>
                Order status.
                <ul>
                    <li>OrderReceived</li>
                    <li>OrderProcessing</li>
                    <li>Cancelled</li>
                    <li>Shipped</li>
                </ul>
            </td>
        </tr>
        <tr>
            <td>tracking_number</td>
            <td>Yes</td>
            <td>Tracking number</td>
        </tr>
        <tr>
            <td>prescription_id</td>
            <td>Yes</td>
            <td>Prescription UUID.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_order.update_status', ['id' => '|id|']),
        'method' => 'post',
        'id' => 'order-update-status-form',
        'form' => [
            'access_token' => ['text'],
            'status' => ['text'],
            'tracking_number' => ['text'],
            'prescription_id' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )
