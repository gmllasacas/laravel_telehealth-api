<div class="horizontal-line"></div>
<h1 id='drug-style'>Drug style</h1>
    <h2 id='drug-style-create'>Create Drug Style</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-drug-style">Get Drug Style</a></p>
    </blockquote>

    <p>
        To create new drug style, you need to send
        <code class="prettyprint">POST</code> request with tenant UUID and drug UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.create_drug_style', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']) }}</code></p>

    <h3 id="drug-style-create-parameters">Query Parameters</h3>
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
            <td>account_created_url</td>
            <td>Yes</td>
            <td>Account created URL.</td>
        </tr>
        <tr>
            <td>checkout_url</td>
            <td>Yes</td>
            <td>Checkout URL.</td>
        </tr>
        <tr>
            <td>get_started_url</td>
            <td>Yes</td>
            <td>Get started URL.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.create_drug_style', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']),
        'method' => 'post',
        'id' => 'drug-style-create-form',
        'form' => [
            'access_token' => ['text'],
            'account_created_url' => ['text'],
			'checkout_url' => ['text'],
			'get_started_url' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'drug_id']]
    )

    <h2 id='get-drug-style'>Get Drug Style</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "9a66aae4-5ca1-4389-a84b-648e8c0c1e3c",
    "account_created_url": "test",
    "checkout_url": "test",
    "get_started_url": "test",
    "created_at": "2020-10-29T07:31:19.000000Z",
    "updated_at": "2020-10-29T07:31:19.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get Drug Style, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID and drug UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_drug_style', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_drug_style', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']),
        'method' => 'get',
        'id' => 'get-drug-style-form',
        'form' => [],
        'add_url_parameters' => ['tenant_id', 'drug_id']]
    )

    <h2 id='drug-style-update'>Update Drug Style</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-drug-style">Get Drug Style</a></p>
    </blockquote>

    <p>
        To update drug style, you need to send
        <code class="prettyprint">PUT</code> request with tenant UUID and drug UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_tenant.update_drug_style', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']) }}</code></p>

    <h3 id="drug-style-update-parameters">Query Parameters</h3>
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
            <td>account_created_url</td>
            <td>Yes</td>
            <td>Account created URL.</td>
        </tr>
        <tr>
            <td>checkout_url</td>
            <td>Yes</td>
            <td>Checkout URL.</td>
        </tr>
        <tr>
            <td>get_started_url</td>
            <td>Yes</td>
            <td>Get started URL.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.update_drug_style', ['tenant_id' => '|tenant_id|', 'drug_id' => '|drug_id|']),
        'method' => 'put',
        'id' => 'drug-style-update-form',
        'form' => [
            'access_token' => ['text'],
            'account_created_url' => ['text'],
            'checkout_url' => ['text'],
            'get_started_url' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'drug_id']]
    )