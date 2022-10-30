<div class="horizontal-line"></div>
<h1 id='shipping-method'>Shipping Methods</h1>
    <h2 id='shipping-method-add'>Add new Shipping method</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-shipping-method">Get Shipping Method Details</a></p>
    </blockquote>

    <p>
        To create new Shipping method, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_shippingmethod.add') }}</code></p>

    <h3 id="shipping-method-add-parameters">Query Parameters</h3>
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
            <td>extra_option</td>
            <td>No</td>
            <td>Extra option? 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>grx_shipping_id</td>
            <td>No</td>
            <td>GRX Shipping ID.</td>
        </tr>
        <tr>
            <td>max_cost</td>
            <td>No</td>
            <td>Max cost.</td>
        </tr>
        <tr>
            <td>max_days</td>
            <td>No</td>
            <td>Max days number.</td>
        </tr>
        <tr>
            <td>min_cost</td>
            <td>No</td>
            <td>Min cost.</td>
        </tr>
        <tr>
            <td>min_days</td>
            <td>No</td>
            <td>Min days number.</td>
        </tr>
        <tr>
            <td>shipping_vendor</td>
            <td>No</td>
            <td>Shipping vendor text.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_shippingmethod.add'),
        'method' => 'post',
        'id' => 'shipping-method-add-form',
        'form' => [
            'access_token' => ['text'],
            'extra_option' => ['text'],
			'grx_shipping_id' => ['text'],
			'max_cost' => ['text'],
			'max_days' => ['text'],
			'min_cost' => ['text'],
			'min_days' => ['text'],
			'shipping_vendor' => ['text'],
        ]]
    )

    <h2 id='all-shipping-methods'>Get Shipping Method List</h2>
    <blockquote>
        <p>In successful response you'll get list of items same as <a href="#get-shipping-method">Get Shipping Method Details</a></p>
    </blockquote>

    <p>
        To get all Shipping Methods, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_shippingmethod.get_all') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_shippingmethod.get_all'),
        'method' => 'get',
        'id' => 'all-shipping-methods-form',
        'form' => [],
        ]
    )

    <h2 id='get-shipping-method'>Get Shipping Method Details</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "39084519-529a-4e39-9133-834fad5459a2",
    "extra_option": 0,
    "grx_shipping_id": 1111,
    "max_cost": "150.50",
    "max_days": 5,
    "min_cost": "10.00",
    "min_days": 1,
    "shipping_vendor": "Some text",
    "created_at": "2020-11-03T08:13:19.000000Z",
    "updated_at": "2020-11-03T08:13:19.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get Shipping Method details, you need to send
        <code class="prettyprint">GET</code> request with UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_shippingmethod.get', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_shippingmethod.get', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-shipping-method-form',
        'form' => [],
        'add_url_parameters' => ['id']]
    )

    <h2 id='delete-shipping-method'>Delete Shipping Method</h2>
    @include('docs.responses.success')

    <p>
        To delete Shipping Method, you need to send
        <code class="prettyprint">DELETE</code> request with UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_shippingmethod.delete', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_shippingmethod.delete', ['id' => '|id|']),
        'method' => 'delete',
        'id' => 'delete-shipping-method-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )