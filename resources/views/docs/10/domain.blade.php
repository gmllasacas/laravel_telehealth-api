<div class="horizontal-line"></div>
<h1 id='domain-noauth'>Domain NoAuth</h1>
    <h2 id='get-domain-info'>Get Domain Information</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-site">Get Specific Site</a></p>
    </blockquote>

    <p>
        To get domain information, you need to send
        <code class="prettyprint">GET</code> request with the name of domain (for ex. "test").
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'get_domain_info') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'get_domain_info'),
        'method' => 'get',
        'id' => 'get-domain-info-form',
        'form' => [
            'domain' => ['text'],
        ]]
    )