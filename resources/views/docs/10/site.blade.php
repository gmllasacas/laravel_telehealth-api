<div class="horizontal-line"></div>
<h1 id='site'>Site</h1>
    <h2 id='site-create'>Create New Site</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-site">Get Specific Site</a></p>
    </blockquote>

    <p>
        To create new site, you need to send
        <code class="prettyprint">POST</code> request with tenant UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.create_site', ['tenant_id' => '|tenant_id|']) }}</code></p>

    <h3 id="site-create-parameters">Query Parameters</h3>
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
            <td>Site name.</td>
        </tr>
        <tr>
            <td>domain</td>
            <td>No</td>
            <td>Site domain.</td>
        </tr>
        <tr>
            <td>enabled</td>
            <td>No</td>
            <td>1 - Enabled, 0 - Disabled.</td>
        </tr>
        <tr>
            <td>terms_and_conditions</td>
            <td>Yes</td>
            <td>Terms and Conditions</td>
        </tr>
        <tr>
            <td>date_published</td>
            <td>Yes</td>
            <td>Date Published. Format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>faq_tag</td>
            <td>Yes</td>
            <td>FAQ Tag</td>
        </tr>
        <tr>
            <td>terms_and_conditions</td>
            <td>Yes</td>
            <td>Terms and Conditions</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.create_site', ['tenant_id' => '|tenant_id|']),
        'method' => 'post',
        'id' => 'site-create-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
			'domain' => ['text'],
			'enabled' => ['text'],
			'date_published' => ['text'],
			'faq_tag' => ['text'],
			'terms_and_conditions' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='site-update'>Update Site</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-site">Get Specific Site</a></p>
    </blockquote>

    <p>
        To update site, you need to send
        <code class="prettyprint">PUT</code> request with tenant and site UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_tenant.update_site', ['tenant_id' => '|tenant_id|', 'id' => '|id|']) }}</code></p>

    <h3 id="site-update-parameters">Query Parameters</h3>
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
            <td>Site name.</td>
        </tr>
        <tr>
            <td>enabled</td>
            <td>No</td>
            <td>1 - Enabled, 0 - Disabled.</td>
        </tr>
        <tr>
            <td>date_published</td>
            <td>Yes</td>
            <td>Date Published. Format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>faq_tag</td>
            <td>Yes</td>
            <td>FAQ Tag</td>
        </tr>
        <tr>
            <td>terms_and_conditions</td>
            <td>Yes</td>
            <td>Terms and Conditions</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.update_site', ['tenant_id' => '|tenant_id|', 'id' => '|id|']),
        'method' => 'put',
        'id' => 'site-update-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
            'enabled' => ['text'],
            'date_published' => ['text'],
			'faq_tag' => ['text'],
			'terms_and_conditions' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'id']]
    )

    <h2 id='delete-site'>Delete Site</h2>
    @include('docs.responses.success')

    <p>
        To delete Site, you need to send
        <code class="prettyprint">DELETE</code> request with tenant and site UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_tenant.delete_site', ['tenant_id' => '|tenant_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.delete_site', ['tenant_id' => '|tenant_id|', 'id' => '|id|']),
        'method' => 'delete',
        'id' => 'delete-site-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'id']]
    )

    <h2 id='link-drug-site'>Map Drug to Site</h2>
    @include('docs.responses.success')

    <p>
        To map Drug to Site, you need to send
        <code class="prettyprint">POST</code> request with tenant and site UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.link_drug_site', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    <h3 id="link-drug-site-parameters">Query Parameters</h3>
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
            <td>drug_id</td>
            <td>No</td>
            <td>Drug UUID</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.link_drug_site', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'post',
        'id' => 'link-drug-site-form',
        'form' => [
            'access_token' => ['text'],
            'drug_id' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='delink-drug-site'>Delete Drug from Site Mapping</h2>
    @include('docs.responses.success')

    <p>
        To delete Drug from Site Mapping, you need to send
        <code class="prettyprint">POST</code> request with tenant, site and drug UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.delink_drug_site', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.delink_drug_site', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']),
        'method' => 'post',
        'id' => 'delink-drug-site-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id', 'id']]
    )

    <h2 id='all-sites'>Get All Sites</h2>
    <blockquote>
        <p>In successful response you'll get list of items same as <a href="#get-site">Get Specific Site</a></p>
    </blockquote>

    <p>
        To get all Sites, you need to send
        <code class="prettyprint">GET</code> with tenant UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_all_sites', ['tenant_id' => '|tenant_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_all_sites', ['tenant_id' => '|tenant_id|']),
        'method' => 'get',
        'id' => 'all-sites-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='get-site'>Get Specific Site</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "78ae393d-f1aa-4838-831e-a77c950fb1ed",
    "domain": "qsymiaXX.com",
    "enabled": 1,
    "name": "QSYMIAXX",
    "tenant_id": "9a66aae4-5ca1-4389-a84b-648e8c0c1e3d",
    "date_published":"2021-01-01",
    "faq_tag":"xcvxcv",
    "terms_and_conditions":null,
    "access_code": null,
    "demo": 0,
    "product_ids": {"List of linked product ids"},
    "prc": "{Latest PRC object}",
    "created_at": "2020-11-05T06:44:22.000000Z",
    "updated_at": "2020-11-05T07:14:25.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific Site, you need to send
        <code class="prettyprint">GET</code> request with tenant and site UUID.
        Use <strong>access_code</strong> field to get Demo Site.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_site', ['tenant_id' => '|tenant_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_site', ['tenant_id' => '|tenant_id|', 'id' => '|id|']),
        'method' => 'get',
        'id' => 'get-site-form',
        'form' => [
            'access_code' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'id']]
    )

    <h2 id='get-site-drugs'>Get All Mapped Site drugs</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": [
    {
      "site_id": "78ae393d-f1aa-4838-831e-a77c950fb1ed",
      "drug_id": "9a66aae4-5ca1-4389-a84b-648e8c0c1e3c"
    },
    {
      "site_id": "78ae393d-f1aa-4838-831e-a77c950fb1ed",
      "drug_id": "9a66aae4-5ca1-4389-a84b-648e8c0c1e3f"
    }
  ],
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all mapped site drugs, you need to send
        <code class="prettyprint">GET</code> request with tenant and site UUID.
        Use <strong>access_code</strong> field to get Demo Site data.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_site_drugs', ['tenant_id' => '|tenant_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_site_drugs', ['tenant_id' => '|tenant_id|', 'id' => '|id|']),
        'method' => 'get',
        'id' => 'get-site-drugs-form',
        'form' => [
            'access_code' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'id']]
    )