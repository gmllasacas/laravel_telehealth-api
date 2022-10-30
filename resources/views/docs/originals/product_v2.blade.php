<h1 id='product-v2-core'>Product - V2.0 (Core API)</h1>
	<h2 id='get-product-v2-core'>Product Details</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "tenantId": "4bf7dba0-23a8-40ce-a7dd-4f5e757c6d93",
  "id": "a3ab53f2-4751-41c1-b9b6-cec49a6239af",
  "name": "ALTRENO",
  "displayName": "ALTRENO",
  "labelerName": "ALTRENO 0.05% LOTION",
  "type": "SINGLE",
  "price": 3,
  "drugIds": [
    "727cc6d4-e1de-4d6c-b927-c2ed6d0caa2b"
  ],
  "customPackSize": "1",
  "shippingMethodIds": null,
  "description": "ALTRENO 0.05% LOTION",
  "instructions": null,
  "prescriptionInformation": "Take this before waking up and after sleeping",
  "linkToSites": [
    {
      "id": "57bb8776-bc63-4dfc-b35b-f51677e22171",
      "name": "Max"
    }
  ],
  "dateCreated": 1605624751859,
  "dateModified": 1605624751859,
  "isLinkedToSites": true,
  "daysSupplyInfo": [
    {
      "daysSupply": 30,
      "price": 10
    }
  ]
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {product_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>
    
    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-product-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/product/{product_id}/details']],
            'token' => ['text'],
    	],
    ))

    <h2 id='update-product-details-v2-core'>Update Product Details</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "tenantId": "4bf7dba0-23a8-40ce-a7dd-4f5e757c6d93",
  "id": "a3ab53f2-4751-41c1-b9b6-cec49a6239af",
  "name": "ALTRENO",
  "displayName": "ALTRENO",
  "labelerName": "ALTRENO 0.05% LOTION",
  "type": "SINGLE",
  "price": 3,
  "drugIds": [
    "727cc6d4-e1de-4d6c-b927-c2ed6d0caa2b"
  ],
  "customPackSize": "1",
  "shippingMethodIds": null,
  "description": "ALTRENO 0.05% LOTION",
  "instructions": null,
  "prescriptionInformation": "Take this before waking up and after sleeping",
  "linkToSites": [
    {
      "id": "57bb8776-bc63-4dfc-b35b-f51677e22171",
      "name": "Max"
    }
  ],
  "dateCreated": 1605624751859,
  "dateModified": 1605624751859,
  "isLinkedToSites": true,
  "daysSupplyInfo": [
    {
      "daysSupply": 30,
      "price": 10
    }
  ]
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {product_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">PUT {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'put',
        'id' => 'update-product-details-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/product/{product_id}/details']],
            'token' => ['text'],
            'displayName' => ['text'],
            'description' => ['text'],
            'instructions' => ['text'],
            'prescriptionInformation' => ['text'],
        ],
    ))

    <h2 id='get-products-v2-core'>Get Products</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
[
  {
    "tenantId": "4bf7dba0-23a8-40ce-a7dd-4f5e757c6d93",
    "id": "a3ab53f2-4751-41c1-b9b6-cec49a6239af",
    "name": "ALTRENO",
    "displayName": "ALTRENO",
    "labelerName": "ALTRENO 0.05% LOTION",
    "type": "SINGLE",
    "price": 3,
    "drugIds": [
      "727cc6d4-e1de-4d6c-b927-c2ed6d0caa2b"
    ],
    "customPackSize": "1",
    "shippingMethodIds": null,
    "description": "ALTRENO 0.05% LOTION",
    "instructions": null,
    "prescriptionInformation": "Take this before waking up and after sleeping",
    "linkToSites": [
      {
        "id": "57bb8776-bc63-4dfc-b35b-f51677e22171",
        "name": "Max"
      }
    ],
    "dateCreated": 1605624751859,
    "dateModified": 1605624751859,
    "linkedToSites": true,
    "customStrength": "0.25mg/g",
    "daysSupplyInfo": [
      {
        "daysSupply": 30,
        "price": 11
      }
    ]
  }
]
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-products-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/products']],
            'token' => ['text'],
        ],
    ))

    <h2 id='get-product-v2-core'>Get Product</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "tenantId": "4bf7dba0-23a8-40ce-a7dd-4f5e757c6d93",
  "id": "a3ab53f2-4751-41c1-b9b6-cec49a6239af",
  "name": "ALTRENO",
  "displayName": "ALTRENO",
  "labelerName": "ALTRENO 0.05% LOTION",
  "type": "SINGLE",
  "price": 3,
  "drugIds": [
    "727cc6d4-e1de-4d6c-b927-c2ed6d0caa2b"
  ],
  "customPackSize": "1",
  "shippingMethodIds": null,
  "description": "ALTRENO 0.05% LOTION",
  "instructions": null,
  "prescriptionInformation": "Take this before waking up and after sleeping",
  "linkToSites": [
    {
      "id": "57bb8776-bc63-4dfc-b35b-f51677e22171",
      "name": "Max"
    }
  ],
  "dateCreated": 1605624751859,
  "dateModified": 1605624751859,
  "linkedToSites": true,
  "customStrength": "0.25mg/g",
  "daysSupplyInfo": [
    {
      "daysSupply": 40,
      "price": 3
    }
  ]
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {product_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-product-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/product/{product_id}']],
            'token' => ['text'],
        ],
    ))

    <h2 id='create-product-v2-core'>Create Product</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "tenantId": "4bf7dba0-23a8-40ce-a7dd-4f5e757c6d93",
  "id": "a3ab53f2-4751-41c1-b9b6-cec49a6239af",
  "name": "ALTRENO",
  "displayName": "ALTRENO",
  "labelerName": "ALTRENO 0.05% LOTION",
  "type": "SINGLE",
  "price": 3,
  "drugIds": [
    "727cc6d4-e1de-4d6c-b927-c2ed6d0caa2b"
  ],
  "customPackSize": "1",
  "shippingMethodIds": null,
  "description": "ALTRENO 0.05% LOTION",
  "instructions": null,
  "prescriptionInformation": "Take this before waking up and after sleeping",
  "linkToSites": [
    {
      "id": "57bb8776-bc63-4dfc-b35b-f51677e22171",
      "name": "Max"
    }
  ],
  "dateCreated": 1605624751859,
  "dateModified": 1605624751859,
  "linkedToSites": true,
  "customStrength": "0.25mg/g",
  "daysSupplyInfo": [
    {
      "daysSupply": 40,
      "price": 3
    }
  ]
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'create-product-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/product']],
            'token' => ['text'],
            'tenantId' => ['text'],
            'name' => ['text'],
            'displayName' => ['text'],
            'labelerName' => ['text'],
            'type' => ['text'],
            'price' => ['text'],
            'drugIds[0]' => ['text'],
            'customPackSize' => ['text'],
            'shippingMethodIds[0]' => ['text'],
            'description' => ['text'],
            'instructions' => ['text'],
            'prescriptionInformation' => ['text'],
            'linkToSites[0][id]' => ['text'],
            'linkToSites[0][name]' => ['text'],
            'dateCreated' => ['text'],
            'dateModified' => ['text'],
            'linkedToSites' => ['text'],
            'customStrength' => ['text'],
            'daysSupplyInfo[0][daysSupply]' => ['text'],
            'daysSupplyInfo[0][price]' => ['text'],
        ],
    ))

    <h2 id='update-product-v2-core'>Update Product</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "tenantId": "4bf7dba0-23a8-40ce-a7dd-4f5e757c6d93",
  "id": "a3ab53f2-4751-41c1-b9b6-cec49a6239af",
  "name": "ALTRENO",
  "displayName": "ALTRENO",
  "labelerName": "ALTRENO 0.05% LOTION",
  "type": "SINGLE",
  "price": 3,
  "drugIds": [
    "727cc6d4-e1de-4d6c-b927-c2ed6d0caa2b"
  ],
  "customPackSize": "1",
  "shippingMethodIds": null,
  "description": "ALTRENO 0.05% LOTION",
  "instructions": null,
  "prescriptionInformation": "Take this before waking up and after sleeping",
  "linkToSites": [
    {
      "id": "57bb8776-bc63-4dfc-b35b-f51677e22171",
      "name": "Max"
    }
  ],
  "dateCreated": 1605624751859,
  "dateModified": 1605624751859,
  "linkedToSites": true,
  "customStrength": "0.25mg/g",
  "daysSupplyInfo": [
    {
      "daysSupply": 40,
      "price": 3
    }
  ]
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {product_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">PUT {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'put',
        'id' => 'update-product-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/product/{product_id}']],
            'token' => ['text'],
            'tenantId' => ['text'],
            'name' => ['text'],
            'displayName' => ['text'],
            'labelerName' => ['text'],
            'type' => ['text'],
            'price' => ['text'],
            'drugIds[0]' => ['text'],
            'customPackSize' => ['text'],
            'shippingMethodIds[0]' => ['text'],
            'description' => ['text'],
            'instructions' => ['text'],
            'prescriptionInformation' => ['text'],
            'linkToSites[0][id]' => ['text'],
            'linkToSites[0][name]' => ['text'],
            'dateCreated' => ['text'],
            'dateModified' => ['text'],
            'linkedToSites' => ['text'],
            'customStrength' => ['text'],
            'daysSupplyInfo[0][daysSupply]' => ['text'],
            'daysSupplyInfo[0][price]' => ['text'],
        ],
    ))

    <h2 id='delete-product-v2-core'>Delete Product</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {product_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">DEL {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'del',
        'id' => 'delete-product-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/product/{product_id}']],
            'token' => ['text'],
        ],
    ))
