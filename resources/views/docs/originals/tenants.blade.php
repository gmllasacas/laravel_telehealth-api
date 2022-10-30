<h1 id='tenants-core'>Tenant (Core API)</h1>
	<h2 id='get-drug-tenant-core'>Get Specific Drug for Tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "id": "338dfe39-caba-4c40-b42d-a38170574fa7",
  "tenantId": "44f87862-0bb7-4b0c-ac2b-e4b208b9dfe5",
  "ndc": "00187000545",
  "name": "ALTRENO",
  "description": "ALTRENO 0.05% LOTION",
  "brandName": "ALTRENO",
  "imageUrl": null,
  "activeIngredient": null,
  "strength": "0.5mg/g",
  "quantity": "5",
  "price": 0,
  "packForm": "TUBE",
  "packSize": null,
  "dateCreated": 1592841811316,
  "dateModified": 1592841811316,
  "labelerName": "ALTRENO 0.05% LOTION",
  "groupID": null,
  "gcn": null,
  "route": "TOPICAL",
  "type": "Regular",
  "active": true
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {drug_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>
    
    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-drug-tenant-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/drug/{drug_id}']],
            'token' => ['text'],
    	],
    ))

    <h2 id='get-all-drugs-tenant-core'>Get All Drugs for Tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
[
  {
    "id": "338dfe39-caba-4c40-b42d-a38170574fa7",
    "tenantId": "44f87862-0bb7-4b0c-ac2b-e4b208b9dfe5",
    "ndc": "00187000545",
    "name": "ALTRENO",
    "description": "ALTRENO 0.05% LOTION",
    "brandName": "ALTRENO",
    "imageUrl": null,
    "activeIngredient": null,
    "strength": "0.5mg/g",
    "quantity": "5",
    "price": 0,
    "packForm": "TUBE",
    "packSize": null,
    "dateCreated": 1592841811316,
    "dateModified": 1592841811316,
    "labelerName": "ALTRENO 0.05% LOTION",
    "groupID": null,
    "gcn": null,
    "route": "TOPICAL",
    "type": "Regular",
    "active": true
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
        'id' => 'get-all-drugs-tenant-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/drugs']],
            'token' => ['text'],
        ],
    ))

    <h2 id='get-all-tenants-core'>Get All Tenants</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
[
  {
    "name": "altreno",
    "storeId": "aa1abdff-fd76-4342-bac5-e47ef02c70d0",
    "enabled": true,
    "dateCreated": 1592840274384,
    "dateModified": 1592840274384,
    "id": "44f87862-0bb7-4b0c-ac2b-e4b208b9dfe5"
  },
  {
    "name": "medvantx",
    "storeId": "00000000-0000-0000-0000-000000000000",
    "enabled": true,
    "dateCreated": 1592836967226,
    "dateModified": 1592836967226,
    "id": "00000000-0000-0000-0000-000000000001"
  }
]
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-all-tenants-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenants']],
            'token' => ['text'],
        ],
    ))

    <h2 id='create-new-tenant-core'>Create New Tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "name": "qsymia",
  "storeId": "aa1abdff-fd76-4342-bac5-e47ef02c70d0",
  "enabled": true,
  "dateCreated": 1592919513672,
  "dateModified": 1592919513672,
  "id": "85641300-4ff6-4c14-9e6e-c4e51419a5b9"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'create-new-tenant-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant']],
            'token' => ['text'],
            'name' => ['text'],
            'store_id' => ['text'],
            'enabled' => ['text'],
        ],
    ))

    <h2 id='update-drug-tenant-core'>Update Drug For Tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "id": "db430d0d-2d1b-4a4b-9578-c0fd410d4918",
  "tenantId": "85641300-4ff6-4c14-9e6e-c4e51419a5b9",
  "ndc": "6254120114",
  "name": "QSYMIA",
  "description": "QSYMIA 100 MG TABLET",
  "brandName": "QSYMIA",
  "imageUrl": null,
  "activeIngredient": null,
  "strength": "0.5mg/g",
  "quantity": "1",
  "price": 30,
  "packForm": "Tablets",
  "packSize": null,
  "dateCreated": 1592919802138,
  "dateModified": 1592919802138,
  "labelerName": "QSYMIA 100 MG TABLET",
  "groupID": null,
  "gcn": null,
  "route": "TOPICAL",
  "type": "Regular",
  "active": true
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {drug_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">PUT {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'put',
        'id' => 'update-drug-tenant-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/drug/{drug_id}']],
            'token' => ['text'],
            'ndc' => ['text'],
            'brandName' => ['text'],
            'activeIngredient' => ['text'],
            'description' => ['text'],
            'labelerName' => ['text'],
            'packForm' => ['text'],
            'packSize' => ['text'],
            'price' => ['text'],
            'quantity' => ['text'],
            'route' => ['text'],
            'strength' => ['text'],
            'name' => ['text'],
            'type' => ['text'],
            'prescriberInformation' => ['text'],
            'termsAndConditions' => ['text'],
        ],
    ))

    <h2 id='get-tenant-core'>Get Specific Tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "name": "qsymia",
  "storeId": "aa1abdff-fd76-4342-bac5-e47ef02c70d0",
  "enabled": true,
  "dateCreated": 1592919513672,
  "dateModified": 1592919513672,
  "id": "85641300-4ff6-4c14-9e6e-c4e51419a5b9"
}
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
        'id' => 'get-tenant-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenantId}']],
            'token' => ['text'],
        ],
    ))

    <h2 id='delete-drug-tenant-core'>Delete Drug For Tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {drug_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">DEL {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'del',
        'id' => 'delete-drug-tenant-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/drug/{drug_id}']],
            'token' => ['text'],
        ],
    ))

    <h2 id='create-drug-tenant-core'>Create Drug For Tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "id": "db430d0d-2d1b-4a4b-9578-c0fd410d4918",
  "tenantId": "85641300-4ff6-4c14-9e6e-c4e51419a5b9",
  "ndc": "6254120114",
  "name": "QSYMIA",
  "description": "QSYMIA 100 MG TABLET",
  "brandName": "QSYMIA",
  "imageUrl": null,
  "activeIngredient": null,
  "strength": "0.5mg/g",
  "quantity": "1",
  "price": 30,
  "packForm": "Tablets",
  "packSize": null,
  "dateCreated": 1592919802138,
  "dateModified": 1592919802138,
  "labelerName": "QSYMIA 100 MG TABLET",
  "groupID": null,
  "gcn": null,
  "route": "TOPICAL",
  "type": "Regular",
  "active": true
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
        'id' => 'create-drug-tenant-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/drug']],
            'token' => ['text'],
            'ndc' => ['text'],
            'brandName' => ['text'],
            'activeIngredient' => ['text'],
            'description' => ['text'],
            'labelerName' => ['text'],
            'packForm' => ['text'],
            'packSize' => ['text'],
            'price' => ['text'],
            'quantity' => ['text'],
            'route' => ['text'],
            'strength' => ['text'],
            'name' => ['text'],
            'type' => ['text'],
            'prescriberInformation' => ['text'],
            'termsAndConditions' => ['text'],
        ],
    ))
