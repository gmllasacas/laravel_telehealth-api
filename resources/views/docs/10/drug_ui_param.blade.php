<div class="horizontal-line"></div>
<h1 id='drug-ui-param'>Drug UI Params</h1>
    <h2 id='drug-ui-param-create'>Create UI param for drug</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-drug-ui-param">Get specific UI param for drug</a></p>
    </blockquote>

    <p>
        To create new drug UI parameter, you need to send
        <code class="prettyprint">POST</code> request with tenant UUID and drug UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.create_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']) }}</code></p>

    <h3 id="drug-ui-param-create-parameters">Query Parameters</h3>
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
        'action' => route("v{$version}".'api_tenant.create_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']),
        'method' => 'post',
        'id' => 'drug-ui-param-create-form',
        'form' => [
            'access_token' => ['text'],
            'attributes' => ['text'],
			'order' => ['text'],
			'status' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'drug_id']]
    )

    <h2 id='drug-ui-param-update'>Update UI param for drug</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-drug-ui-param">Get specific UI param for drug</a></p>
    </blockquote>

    <p>
        To update drug UI parameter, you need to send
        <code class="prettyprint">PUT</code> request with tenant UUID, drug UUID and parameter UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_tenant.update_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|', 'id' => '|id|']) }}</code></p>

    <h3 id="drug-ui-param-update-parameters">Query Parameters</h3>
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
        'action' => route("v{$version}".'api_tenant.update_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|', 'id' => '|id|']),
        'method' => 'put',
        'id' => 'drug-ui-param-update-form',
        'form' => [
            'access_token' => ['text'],
            'attributes' => ['text'],
            'order' => ['text'],
            'status' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'drug_id', 'id']]
    )

    <h2 id='drug-ui-param-delete'>Delete UI param for drug</h2>

    @include('docs.responses.success')

    <p>
        To delete drug UI parameter, you need to send
        <code class="prettyprint">DELETE</code> request with tenant UUID, drug UUID and parameter UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_tenant.delete_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.delete_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|', 'id' => '|id|']),
        'method' => 'delete',
        'id' => 'drug-ui-param-delete-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'drug_id', 'id']]
    )

    <h2 id='get-all-drug-ui-param'>Get all UI param for drug</h2>
    <blockquote>
        <p>In successful response you'll see list of <a href="#get-drug-ui-param">Get specific UI param for drug</a></p>
    </blockquote>

    <p>
        To get all drug UI parameters, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID and drug UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_all_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_all_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']),
        'method' => 'get',
        'id' => 'get-all-drug-ui-param-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'drug_id']]
    )

    <h2 id='get-drug-ui-param'>Get specific UI param for drug</h2>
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
        To get specific UI parameter for drug, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID, drug UUID and parameter UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_drug_ui_param', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|', 'id' => '|id|']),
        'method' => 'get',
        'id' => 'get-drug-ui-param-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'drug_id', 'id']]
    )