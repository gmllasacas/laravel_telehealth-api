<div class="horizontal-line"></div>
<h1 id='otc'>OTC</h1>
    <h2 id='otc-order'>Order</h2>
    @include('docs.responses.success')

    <p>
        To create order
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_otc.order') }}</code></p>

    <h3 id="otc-order-parameters">Query Parameters</h3>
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
            <td>order</td>
            <td>No</td>
            <td>Order Number.</td>
        </tr>
        <tr>
            <td>product_id</td>
            <td>No</td>
            <td>Product ID (NDC).</td>
        </tr>
        <tr>
            <td>tenant</td>
            <td>No</td>
            <td>Tenant Name.</td>
        </tr>
        <tr>
            <td>shipping_method</td>
            <td>No</td>
            <td>Shipping method. For example: "quicker"</td>
        </tr>
        <tr>
            <td>quantity</td>
            <td>No</td>
            <td>Quantity.</td>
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
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_otc.order'),
        'method' => 'post',
        'id' => 'otc-order-form',
        'form' => [
            'order' => ['text'],
			'product_id' => ['text'],
			'tenant' => ['text']    ,
			'shipping_method' => ['text'],
			'quantity' => ['text'],
			'order_ship_city' => ['text'],
			'order_ship_postal' => ['text'],
			'order_ship_state' => ['text'],
			'order_ship_name' => ['text'],
			'order_ship_address1' => ['text'],
			'order_ship_address2' => ['text'],
        ]]
    )