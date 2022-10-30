<div class="horizontal-line"></div>
<h1 id='site-style'>Site style</h1>
    <h2 id='site-style-create'>Create Site Style</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-site-style">Get Site Style</a></p>
    </blockquote>

    <p>
        To create new site style, you need to send
        <code class="prettyprint">POST</code> request with tenant UUID and site UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.create_site_style', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.create_site_style', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'post',
        'id' => 'site-style-create-form',
        'form' => [
            'access_token' => ['text'],
            'nav_link_hex' => ['text'],
            'nav_active_link_hex' => ['text'],
            'headline_hex' => ['text'],
            'text_hex' => ['text'],
            'text_link_hex' => ['text'],
            'text_link_underline_hex' => ['text'],
            'button_background_hex' => ['text'],
            'button_text_hex' => ['text'],
            'icons_hex' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='get-site-style'>Get Site Style</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "078d4a81-11a6-42e8-87ab-c164a6bc853f",
    "nav_link_hex": null,
    "nav_active_link_hex": null,
    "button_text_hex": "#FFFFFF",
    "icons_hex": null,
    "headline_hex": "#002F40",
    "text_link_hex": "#002F40",
    "text_link_underline_hex": null,
    "button_background_hex": null,
    "text_hex": "#002F40",
    "created_at": "2021-01-29T03:48:55.000000Z",
    "updated_at": "2021-01-29T03:48:55.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get Site Style, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID and site UUID.
        Use <strong>access_code</strong> field to get Demo Site data.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_site_style', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_site_style', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'get',
        'id' => 'get-site-style-form',
        'form' => [
            'access_code' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='site-style-update'>Update Site Style</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-site-style">Get Site Style</a></p>
    </blockquote>

    <p>
        To update site style, you need to send
        <code class="prettyprint">PUT</code> request with tenant UUID and site UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_tenant.update_site_style', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.update_site_style', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'put',
        'id' => 'site-style-update-form',
        'form' => [
            'access_token' => ['text'],
            'nav_link_hex' => ['text'],
            'nav_active_link_hex' => ['text'],
            'headline_hex' => ['text'],
            'text_hex' => ['text'],
            'text_link_hex' => ['text'],
            'text_link_underline_hex' => ['text'],
            'button_background_hex' => ['text'],
            'button_text_hex' => ['text'],
            'icons_hex' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )