<div class="horizontal-line"></div>
<h1 id='product'>Product</h1>
    <h2 id='all-products'>Get All Products</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "total": 15,
    "offset": 0,
    "limit": 10,
    "items": [
      "{Product objects}"
    ]
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all Products, you need to send
        <code class="prettyprint">GET</code> with tenant UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_all_products', ['tenant_id' => '|tenant_id|']) }}</code></p>

    <h3 id="all-products-parameters">Query Parameters</h3>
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
            <td>sort_by</td>
            <td>Yes</td>
            <td>
                Sort by fields. Available options:
                <ul>
                    <li><strong>last_updated_by_tenant_at</strong></li>
                    <li><strong>display_name</strong></li>
                </ul>
            </td>
        </tr>
        <tr>
            <td>sort_order</td>
            <td>Yes</td>
            <td>Required with sort_by. <strong>asc</strong> or <strong>desc</strong></td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_all_products', ['tenant_id' => '|tenant_id|']),
        'method' => 'get',
        'id' => 'all-products-form',
        'form' => [
            'access_token' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
            'limit' => ['text'],
            'offset' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='all-products-noauth'>Get All Products No Auth</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": [
    "{No auth product objects}"
  ],
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all Products for Marketing site, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'all_products_noauth') }}</code></p>

    <h3 id="all-products-noauth-parameters">Query Parameters</h3>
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
            <td>medication_type</td>
            <td>Yes</td>
            <td>
                Filter by medication type. Available options:
                <ul>
                    @foreach(\App\Models\Product::getMedTypes() as $item)
                    <li><strong>{{ $item }}</strong></li>
                    @endforeach
                </ul>
            </td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'all_products_noauth'),
        'method' => 'get',
        'id' => 'all-products-noauth-form',
        'form' => [
            'medication_type' => ['text'],
            'limit' => ['text'],
        ]]
    )

    <h2 id='get-product'>Get Specific Product</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "09e53b0d-e6ef-4474-8663-99cf12b9485e",
    "tenant_id": "14980848-3b32-4e6f-ae6d-9c4893ebb8d0",
    "name": "ALTRENO",
    "display_name": "ALTRENO",
    "labeler_name": "ALTRENO 0.05% LOTION",
    "description": "ALTRENO 0.05% LOTION",
    "custom_pack_size": "1",
    "custom_strength": "",
    "days_supply_info": [
      {
        "days_supply": 0,
        "price": 0
      }
    ],
    "drug_ids": [
      "727cc6d4-e1de-4d6c-b927-c2ed6d0caa2b"
    ],
    "instructions": "",
    "last_updated_by_tenant": "",
    "last_updated_by_tenant_at": null,
    "prescription_information": "Take this before waking up and after sleeping",
    "price": "0.00",
    "shipping_method_ids": [
      "04ad4aa5-bfa8-490d-b849-d0ce607bddfa"
    ],
    "type": "SINGLE",
    "medication_type": "OTC",
    "checkout_url": null,
    "created_at": "2020-12-16T08:37:31.000000Z",
    "updated_at": "2020-12-16T08:37:31.000000Z",
    "tenant_name":"esolisqatest",
    "link_to_sites": [
      {
        "id": "03025eca-7e9a-48cd-b13d-94d672038f87",
        "name": "testdevqa"
      }
    ],
    "is_linked_to_sites": 1,
    "medication_type": "OTC",
    "checkout_url": null,
    "logo": null,
    "background_photo": null,
    "telehealth_enabled": 0,
    "geniemd_protocol_id": null
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific Product, you need to send
        <code class="prettyprint">GET</code> request with tenant and product UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'get_product', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'get_product', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-product-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='get-product-noauth'>Get Specific Product No Auth</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "name": "HAND & BODY CREAM",
    "display_name": "",
    "type": "SINGLE",
    "medication_type": "OTC",
    "price": "5.00",
    "checkout_url": null,
    "logo": null,
    "background_photo": null,
    "domain":"test"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific Product for Marketing site, you need to send
        <code class="prettyprint">GET</code> request product UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'get_product', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'get_product', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-product-noauth-form',
        'form' => [
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='product-create'>Create New Product</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-product">Get Specific Product</a></p>
    </blockquote>

    <p>
        To create new product, you need to send
        <code class="prettyprint">POST</code> request with tenant UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.create_product', ['tenant_id' => '|tenant_id|']) }}</code></p>

    <h3 id="product-create-parameters">Query Parameters</h3>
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
            <td>name</td>
            <td>No</td>
            <td>Product name.</td>
        </tr>
        <tr>
            <td>display_name</td>
            <td>Yes</td>
            <td>Display Name</td>
        </tr>
        <tr>
            <td>labeler_name</td>
            <td>Yes</td>
            <td>Labeler Name</td>
        </tr>
        <tr>
            <td>type</td>
            <td>Yes</td>
            <td>Type</td>
        </tr>
        <tr>
            <td>price</td>
            <td>Yes</td>
            <td>Price</td>
        </tr>
        <tr>
            <td>drug_ids</td>
            <td>Yes</td>
            <td>List of drugs UUIDs</td>
        </tr>
        <tr>
            <td>custom_pack_size</td>
            <td>Yes</td>
            <td>Custom Pack Size</td>
        </tr>
        <tr>
            <td>shipping_method_ids</td>
            <td>Yes</td>
            <td>List of Shipping Method UUIDs</td>
        </tr>
        <tr>
            <td>description</td>
            <td>Yes</td>
            <td>Description</td>
        </tr>
        <tr>
            <td>instructions</td>
            <td>Yes</td>
            <td>Instructions</td>
        </tr>
        <tr>
            <td>prescription_information</td>
            <td>Yes</td>
            <td>Prescription information</td>
        </tr>
        <tr>
            <td>custom_strength</td>
            <td>Yes</td>
            <td>Custom strength</td>
        </tr>
        <tr>
            <td>days_supply_info</td>
            <td>Yes</td>
            <td>Days supply information</td>
        </tr>
        <tr>
            <td>medication_type</td>
            <td>No</td>
            <td>
                Medication Type.
                <ul>
                    @foreach(\App\Models\Product::getMedTypes() as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>checkout_url</td>
            <td>Yes</td>
            <td>Checkout URL</td>
        </tr>
        <tr>
            <td>logo</td>
            <td>Yes</td>
            <td>Logo URL</td>
        </tr>
        <tr>
            <td>background_photo</td>
            <td>Yes</td>
            <td>Background photo URL</td>
        </tr>
        <tr>
            <td>telehealth_enabled</td>
            <td>Yes</td>
            <td>1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>geniemd_protocol_id</td>
            <td>Yes</td>
            <td>Genie MD protocol ID</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.create_product', ['tenant_id' => '|tenant_id|']),
        'method' => 'post',
        'id' => 'product-create-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
			'display_name' => ['text'],
			'labeler_name' => ['text'],
			'type' => ['text'],
			'price' => ['text'],
			'drug_ids[0]' => ['text'],
			'drug_ids[1]' => ['text'],
			'custom_pack_size' => ['text'],
			'shipping_method_ids[0]' => ['text'],
			'shipping_method_ids[1]' => ['text'],
			'description' => ['text'],
			'instructions' => ['text'],
			'prescription_information' => ['text'],
			'custom_strength' => ['text'],
			'days_supply_info[0][daysSupply]' => ['text'],
			'days_supply_info[0][price]' => ['text'],
			'days_supply_info[1][daysSupply]' => ['text'],
			'days_supply_info[1][price]' => ['text'],
			'medication_type' => ['text'],
            'checkout_url' => ['text'],
            'logo' => ['text'],
            'background_photo' => ['text'],
            'telehealth_enabled' => ['text'],
            'geniemd_protocol_id' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='product-update'>Update Product</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-product">Get Specific Product</a></p>
    </blockquote>

    <p>
        To update product, you need to send
        <code class="prettyprint">PUT</code> request with tenant and product UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_tenant.update_product', ['tenant_id' => '|tenant_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.update_product', ['tenant_id' => '|tenant_id|', 'id' => '|id|']),
        'method' => 'put',
        'id' => 'product-update-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
			'display_name' => ['text'],
			'labeler_name' => ['text'],
			'type' => ['text'],
			'price' => ['text'],
			'drug_ids[0]' => ['text'],
			'drug_ids[1]' => ['text'],
			'custom_pack_size' => ['text'],
			'shipping_method_ids[0]' => ['text'],
			'shipping_method_ids[1]' => ['text'],
			'description' => ['text'],
			'instructions' => ['text'],
			'prescription_information' => ['text'],
			'custom_strength' => ['text'],
			'days_supply_info[0][daysSupply]' => ['text'],
			'days_supply_info[0][price]' => ['text'],
			'days_supply_info[1][daysSupply]' => ['text'],
			'days_supply_info[1][price]' => ['text'],
			'medication_type' => ['text'],
            'checkout_url' => ['text'],
            'logo' => ['text'],
            'background_photo' => ['text'],
            'telehealth_enabled' => ['text'],
            'geniemd_protocol_id' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'id']]
    )

    <h2 id='delete-product'>Delete Product</h2>
    @include('docs.responses.success')

    <p>
        To delete Product, you need to send
        <code class="prettyprint">DELETE</code> request with tenant and product UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_tenant.delete_product', ['tenant_id' => '|tenant_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.delete_product', ['tenant_id' => '|tenant_id|', 'id' => '|id|']),
        'method' => 'delete',
        'id' => 'delete-product-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'id']]
    )
