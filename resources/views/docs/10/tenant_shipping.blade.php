<div class="horizontal-line"></div>
<h1 id='tenant-shipping'>Tenant-Shipping</h1>
    <h2 id='get-tenant-shipping'>Get Tenant-Shipping</h2>
    <blockquote>
        <p>In successful response you'll get list of <a href="#get-shipping-method">Get Shipping Method Details</a> objects.</p>
    </blockquote>

    <p>
        To get Tenant's Shipping Method, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_tenant_shipping', ['tenant_id' => '|tenant_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_tenant_shipping', ['tenant_id' => '|tenant_id|']),
        'method' => 'get',
        'id' => 'get-tenant-shipping-form',
        'form' => [
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='set-tenant-shipping'>Set Tenant-Shipping</h2>
    <blockquote>
        <p>In successful response you'll get <a href="#set-shipping-method">Get Shipping Method Details</a> object.</p>
    </blockquote>

    <p>
        To set Tenant's Shipping Method, you need to send
        <code class="prettyprint">POST</code> request with tenant UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.set_tenant_shipping', ['tenant_id' => '|tenant_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.set_tenant_shipping', ['tenant_id' => '|tenant_id|']),
        'method' => 'post',
        'id' => 'set-tenant-shipping-form',
        'form' => [
            'access_token' => ['text'],
            'shipping_method_id' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='delete-tenant-shipping'>Delete Tenant-Shipping</h2>
    @include('docs.responses.success')

    <p>
        To delete Tenant's Shipping Method, you need to send
        <code class="prettyprint">DELETE</code> request with tenant and shipping method UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_tenant.delete_tenant_shipping', ['tenant_id' => '|tenant_id|', 'shipping_id' => '|shipping_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.delete_tenant_shipping', ['tenant_id' => '|tenant_id|', 'shipping_id' => '|shipping_id|']),
        'method' => 'delete',
        'id' => 'delete-tenant-shipping-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'shipping_id']]
    )