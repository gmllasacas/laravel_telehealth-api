<div class="horizontal-line"></div>
<h1 id='site-product'>Site - Product Mapping</h1>
    <h2 id='link-site-product'>Link Site - Product</h2>
    <blockquote>
        <p>In successful response you'll see same response item of <a href="#get-site-products">Get Site Products</a></p>
    </blockquote>

    <p>
        To link site with product, you need to send
        <code class="prettyprint">POST</code> request with tenant and site UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.link_site_product', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    <h3 id="link-site-product-parameters">Query Parameters</h3>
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
            <td>product_id</td>
            <td>No</td>
            <td>Product UUID.</td>
        </tr>
        <tr>
            <td>sort_index</td>
            <td>No</td>
            <td>Sort Index</td>
        </tr>
        <tr>
            <td>days_supplies</td>
            <td>Yes</td>
            <td>List of amount days supplies</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.link_site_product', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'post',
        'id' => 'link-site-product-form',
        'form' => [
            'access_token' => ['text'],
            'product_id' => ['text'],
            'sort_index' => ['text'],
            'days_supplies[0]' => ['text'],
            'days_supplies[1]' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='update-site-product'>Update Site - Product</h2>
    <blockquote>
        <p>In successful response you'll see same response item of <a href="#get-site-products">Get Site Products</a></p>
    </blockquote>

    <p>
        To update link site with product, you need to send
        <code class="prettyprint">PUT</code> request with tenant and site UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_tenant.link_site_product', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.link_site_product', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'put',
        'id' => 'update-site-product-form',
        'form' => [
            'access_token' => ['text'],
            'product_id' => ['text'],
            'sort_index' => ['text'],
            'days_supplies[0]' => ['text'],
            'days_supplies[1]' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='get-site-products'>Get Site - Products</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": [
    {
      "product": "{Product object}",
      "site_id": "52361436-9f08-4bd7-bee5-d387319ac210",
      "days_supplies": [
        "3",
        "4"
      ],
      "sort_index": 5
    },
    {
      "product": "{Product object}",
      "site_id": "52361436-9f08-4bd7-bee5-d387319ac210",
      "days_supplies": null,
      "sort_index": 5
    }
  ],
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all Products linked to site, you need to send
        <code class="prettyprint">GET</code> with tenant and site UUID.
        Use <strong>access_code</strong> field to get Demo Site data.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_site_products', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_site_products', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'get',
        'id' => 'get-site-products-form',
        'form' => [
            'access_code' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='delink-site-product'>Delink Site - Product</h2>
    @include('docs.responses.success')

    <p>
        To delink Product from Site, you need to send
        <code class="prettyprint">DELETE</code> request with tenant, site and product UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_tenant.delete_site_product', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.delete_site_product', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|', 'id' => '|id|']),
        'method' => 'delete',
        'id' => 'delink-site-product-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id', 'id']]
    )
