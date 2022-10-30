<h1 id='operator-core'>Operator (Core API)</h1>
	<h2 id='create-operator-core'>Create operator</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "firstName": "testTenantAdmin",
  "lastName": "testTenantAdmin",
  "role": "TENANT_ADMIN",
  "emailAddress": "tenant_admin@medvantx.com",
  "isDisabled": false,
  "password": null,
  "phoneNumber": null,
  "id": "071a1b2d-51cd-4017-bb33-918adbb0976c"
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
        'id' => 'create-operator-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/operator']],
            'token' => ['text'],
            'firstName' => ['text'],
            'lastName' => ['text'],
            'emailAddress' => ['text'],
            'role' => ['text'],
            'phoneNumber' => ['text'],
            'status' => ['text'],
    	],
    ))

    <h2 id='get-profile-core'>Get Profile</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "firstName": "default",
  "lastName": "superuser",
  "role": "SUPERUSER",
  "emailAddress": "default-superuser@medvantx.com",
  "domain": "medvantx",
  "tenantId": "00000000-0000-0000-0000-000000000001",
  "phoneNumber": "9999999999",
  "lastLogin": 1592919587263,
  "createdBy": "default-superuser@medvantx.com",
  "id": "9353a9fb-c902-486f-8460-a21f93c8a493"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-profile-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/api/v1.0/profile']],
            'token' => ['text'],
        ],
    ))

    <h2 id='delete-operator-tenant-core'>Delete operator under tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {operator_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">DEL {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'del',
        'id' => 'delete-operator-tenant-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/operator/{operator_id}']],
            'token' => ['text'],
        ],
    ))

    <h2 id='get-all-operator-tenant-core'>Get all operators under tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
[
  {
    "firstName": "testTenantAdmin",
    "lastName": "testTenantAdmin",
    "role": "TENANT_ADMIN",
    "emailAddress": "tenant_admin@medvantx.com",
    "isDisabled": false,
    "password": null,
    "phoneNumber": null,
    "id": "071a1b2d-51cd-4017-bb33-918adbb0976c"
  },
  {
    "firstName": "Sonal",
    "lastName": "Rajbhoj",
    "role": "USER",
    "emailAddress": "sonaltwo@medvantx.com",
    "isDisabled": false,
    "password": null,
    "phoneNumber": "9763550802",
    "id": "04394956-d538-4b25-b425-423d18d4c8a7"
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
        'id' => 'get-all-operator-tenant-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/operators']],
            'token' => ['text'],
        ],
    ))

    <h2 id='update-operator-core'>Update operator</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "firstName": "testTenantAdmin",
  "lastName": "testTenantAdmin",
  "role": "TENANT_ADMIN",
  "emailAddress": "tenant_admin@medvantx.com",
  "isDisabled": false,
  "password": null,
  "phoneNumber": null,
  "id": "071a1b2d-51cd-4017-bb33-918adbb0976c"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {operator_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">PUT {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'put',
        'id' => 'update-operator-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/operator/{operator_id}']],
            'token' => ['text'],
            'firstName' => ['text'],
            'lastName' => ['text'],
            'emailAddress' => ['text'],
            'role' => ['text'],
            'phoneNumber' => ['text'],
            'status' => ['text'],
        ],
    ))

    <h2 id='get-operator-core'>Get specific operator</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "firstName": "testTenantAdmin",
  "lastName": "testTenantAdmin",
  "role": "TENANT_ADMIN",
  "emailAddress": "tenant_admin@medvantx.com",
  "isDisabled": false,
  "password": null,
  "phoneNumber": null,
  "id": "071a1b2d-51cd-4017-bb33-918adbb0976c"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {operator_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-operator-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/tenant/{tenant_id}/operator/{operator_id}']],
            'token' => ['text'],
        ],
    ))