<h1 id='tenant-shipping-core'>Tenant-Shipping (Core API)</h1>
	<h2 id='get-tenant-shipping-noauth-core'>Get Tenant-Shipping - NoAuth</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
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
        'id' => 'get-tenant-shipping-noauth-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/api/v2.0/tenant/{tenant_id}/shippingmethod']],
    	],
    ))

    <h2 id='get-tenant-shipping-core'>Get Tenant-Shipping</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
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
        'id' => 'get-tenant-shipping-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/api/v2.0/tenant/{tenant_id}/shippingmethod']],
            'token' => ['text'],
        ],
    ))

    <h2 id='delete-tenant-shipping-core'>Delete Tenant-Shipping</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
            <code class="highlight curl">
            </code>
        </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} and {shippingmethod_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">DEL {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'del',
        'id' => 'delete-tenant-shipping-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/shippingmethod/{shippingmethod_id}']],
            'token' => ['text'],
        ],
    ))

    <h2 id='post-tenant-shipping-core'>Add Tenant-Shipping</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {tenant_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'POST',
        'id' => 'post-tenant-shipping-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/tenant/{tenant_id}/shippingmethod']],
            'token' => ['text'],
            'shippingMethodId' => ['text'],
        ],
    ))
