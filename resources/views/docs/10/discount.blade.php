<div class="horizontal-line"></div>
<h1 id='discount'>Discount</h1>
    <h2 id='discount-create'>Create Discount</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-discount">Get Discount by Code</a></p>
    </blockquote>

    <p>
        To create new discount, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.create_discount', ['tenant_id' => '|tenant_id|']) }}</code></p>

    <h3 id="discount-create-parameters">Query Parameters</h3>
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
            <td>discount_type_id</td>
            <td>No</td>
            <td>Discount Type ID:
                <ul>
                    <li><strong>1 - Product</strong></li>
                    <li><strong>2 - Global Product</strong></li>
                    <li><strong>3 - Global Tenant</strong></li>
                    <li><strong>4 - Global</strong></li>
                </ul>
            </td>
        </tr>
        <tr>
            <td>start_at</td>
            <td>No</td>
            <td>Start At. Date format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>expire_at</td>
            <td>No</td>
            <td>Expire At. Date format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>code</td>
            <td>No</td>
            <td>Discount Code</td>
        </tr>
        <tr>
            <td>product_id</td>
            <td>Yes</td>
            <td>Product ID. <strong>Use this field if the discount_type_id is: 1 or 2</strong></td>
        </tr>
        <tr>
            <td>amount_type</td>
            <td>No</td>
            <td>Amount Type. <strong>% or empty</strong></td>
        </tr>
        <tr>
            <td>amount</td>
            <td>No</td>
            <td>Amount</td>
        </tr>
        <tr>
            <td>usage_cap</td>
            <td>No</td>
            <td>Usage Cap</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.create_discount', ['tenant_id' => '|tenant_id|']),
        'method' => 'post',
        'id' => 'discount-create-form',
        'form' => [
            'access_token' => ['text'],
            'discount_type_id' => ['text'],
            'start_at' => ['text'],
            'expire_at' => ['text'],
            'code' => ['text'],
            'product_id' => ['text'],
            'amount_type' => ['text'],
            'amount' => ['text'],
            'usage_cap' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='get-discount'>Get Discount by Code</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "id": "1dbbb5ca-ca8a-4c97-ab88-747406e9f96c",
        "discount_type_id": 3,
        "start_at": "2022-04-01",
        "expire_at": "2022-04-29",
        "code": "TEST005",
        "tenant_id": "00000000-0000-0000-0000-000000000001",
        "product_id": null,
        "amount_type": "%",
        "amount": 25,
        "usage_cap": 5,
        "status": "1",
        "created_at": "2022-04-28T13:36:42.000000Z",
        "updated_at": "2022-04-28T13:36:42.000000Z"
    },
    "status": 200
}
        </code>
    </pre>

    <p>
        To get the discount by code, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'get_discount') }}</code></p>

    <h3 id="discount-create-parameters">Query Parameters</h3>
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
            <td>code</td>
            <td>No</td>
            <td>Discount Code</td>
        </tr>
        <tr>
            <td>tenant_id</td>
            <td>Yes</td>
            <td>Tenant ID</td>
        </tr>
        <tr>
            <td>product_id</td>
            <td>Yes</td>
            <td>Product ID</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'get_discount'),
        'method' => 'post',
        'id' => 'discount-get-form',
        'form' => [
            'access_token' => ['text'],
            'tenant_id' => ['text'],
            'product_id' => ['text'],
            'code' => ['text'],
        ]]
    )

    <h2 id='deactivate-discount'>Deactivate Discount</h2>
    @include('docs.responses.success')

    <p>
        To deactivate a Discount, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'deactivate_discount') }}</code></p>

    <h3 id="discount-deactivate-parameters">Query Parameters</h3>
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
            <td>code</td>
            <td>No</td>
            <td>Discount Code</td>
        </tr>
        <tr>
            <td>tenant_id</td>
            <td>Yes</td>
            <td>Tenant ID</td>
        </tr>
        <tr>
            <td>product_id</td>
            <td>Yes</td>
            <td>Product ID</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'deactivate_discount'),
        'method' => 'post',
        'id' => 'discount-deactivate-form',
        'form' => [
            'access_token' => ['text'],
            'tenant_id' => ['text'],
            'product_id' => ['text'],
            'code' => ['text'],
        ]]
    )