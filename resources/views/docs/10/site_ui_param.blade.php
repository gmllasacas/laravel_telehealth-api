<div class="horizontal-line"></div>
<h1 id='site-ui-param'>Site UI Params</h1>
    <h2 id='site-ui-param-create'>Create UI param for site</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-site-ui-param">Get specific UI param for site</a></p>
    </blockquote>

    <p>
        To create new site UI parameter, you need to send
        <code class="prettyprint">POST</code> request with tenant UUID and site UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.create_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    <h3 id="site-ui-param-create-parameters">Query Parameters</h3>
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
            <td>attributes</td>
            <td>No</td>
            <td>Attributes json string</td>
        </tr>
        <tr>
            <td>order</td>
            <td>No</td>
            <td>Order number</td>
        </tr>
        <tr>
            <td>status</td>
            <td>No</td>
            <td>Status</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.create_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'post',
        'id' => 'site-ui-param-create-form',
        'form' => [
            'access_token' => ['text'],
            'attributes' => ['text'],
			'order' => ['text'],
			'status' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='site-ui-param-update'>Update UI param for site</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-site-ui-param">Get specific UI param for site</a></p>
    </blockquote>

    <p>
        To update site UI parameter, you need to send
        <code class="prettyprint">PUT</code> request with tenant UUID, site UUID and parameter UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_tenant.update_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']) }}</code></p>

    <h3 id="site-ui-param-update-parameters">Query Parameters</h3>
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
            <td>attributes</td>
            <td>No</td>
            <td>Attributes json string</td>
        </tr>
        <tr>
            <td>order</td>
            <td>No</td>
            <td>Order number</td>
        </tr>
        <tr>
            <td>status</td>
            <td>No</td>
            <td>Status</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.update_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']),
        'method' => 'put',
        'id' => 'site-ui-param-update-form',
        'form' => [
            'access_token' => ['text'],
            'attributes' => ['text'],
            'order' => ['text'],
            'status' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id', 'id']]
    )

    <h2 id='site-ui-param-delete'>Delete UI param for site</h2>

    @include('docs.responses.success')

    <p>
        To delete site UI parameter, you need to send
        <code class="prettyprint">DELETE</code> request with tenant UUID, site UUID and parameter UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_tenant.delete_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.delete_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']),
        'method' => 'delete',
        'id' => 'site-ui-param-delete-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id', 'id']]
    )

    <h2 id='get-all-site-ui-param'>Get all UI param for site</h2>
    <blockquote>
        <p>In successful response you'll see list of <a href="#get-site-ui-param">Get specific UI param for site</a></p>
    </blockquote>

    <p>
        To get all site UI parameters, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID and site UUID.
        Use <strong>access_code</strong> field to get Demo Site data.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_all_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_all_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'get',
        'id' => 'get-all-site-ui-param-form',
        'form' => [
            'access_code' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='get-site-ui-param'>Get specific UI param for site</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "1f2a71fc-bf4e-4de4-b41d-80b913eb37e2",
    "block_group_id": "9a66aae4-5ca1-4389-a84b-648e8c0c1e3c",
    "attributes": "{'headline': 'This is the headline','description': 'This is a mock description', 'media': 'azuremedia.com/thisisaniamge.png','questions': [{question: 'this is a question', answer: 'this is an answer'}],'type': 'headline-with-image'}",
    "order": 1,
    "status": "enabled",
    "created_at": "2020-10-29T09:20:37.000000Z",
    "updated_at": "2020-10-29T09:20:37.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific UI parameter for site, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID, site UUID and parameter UUID.
        Use <strong>access_code</strong> field to get Demo Site data.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_site_ui_param', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']),
        'method' => 'get',
        'id' => 'get-site-ui-param-form',
        'form' => [
            'access_code' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id', 'id']]
    )