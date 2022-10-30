<div class="horizontal-line"></div>
<h1 id='tenant'>Tenant</h1>
    <h2 id='tenant-create'>Create New Tenant</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-tenant">Get Specific Tenant</a></p>
    </blockquote>

    <p>
        To create new tenant, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.create') }}</code></p>

    <h3 id="tenant-create-parameters">Query Parameters</h3>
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
            <td>Tenant name.</td>
        </tr>
        <tr>
            <td>enabled</td>
            <td>No</td>
            <td>1 - Enabled, 0 - Disabled.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.create'),
        'method' => 'post',
        'id' => 'tenant-create-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
			'enabled' => ['text'],
        ]]
    )

    <h2 id='get-tenant'>Get Specific Tenant</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "b1add95d-fc13-4adf-93b2-f5ae291c2c7f",
    "enabled": 1,
    "name": "Test",
    "demo": 0,
    "created_at": "2020-10-28T16:58:29.000000Z",
    "updated_at": "2020-10-28T16:58:29.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific Tenant, you need to send
        <code class="prettyprint">GET</code> request with UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-tenant-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='all-tenants'>Get All Tenants</h2>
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
      "{Tenant objects}"
    ]
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all Tenants, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_all') }}</code></p>

    <h3 id="all-tenants-parameters">Query Parameters</h3>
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
            <td>search</td>
            <td>Yes</td>
            <td>Search term</td>
        </tr>
        <tr>
            <td>enabled</td>
            <td>Yes</td>
            <td>1 - Enabled, 0 - Disabled</td>
        </tr>
        <tr>
            <td>sort_by</td>
            <td>Yes</td>
            <td>
                Sort by fields. Available options:
                <ul>
                    <li><strong>id</strong></li>
                    <li><strong>name</strong></li>
                    <li><strong>created_at</strong></li>
                    <li><strong>updated_at</strong></li>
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
        'action' => route("v{$version}".'api_tenant.get_all'),
        'method' => 'get',
        'id' => 'all-tenants-form',
        'form' => [
            'access_token' => ['text'],
            'search' => ['text'],
            'enabled' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
            'limit' => ['text'],
            'offset' => ['text'],
        ],
        ]
    )