<div class="horizontal-line"></div>
<h1 id='partner'>Partner</h1>
    <h2 id='update-partner'>Update Partner</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-profile">Get Profile</a></p>
    </blockquote>

    <p>
        To update partner, you need to send
        <code class="prettyprint">PUT</code> request with partner UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_partner.update', ['id' => '|id|']) }}</code></p>

    <h3 id="update-partner-parameters">Query Parameters</h3>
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
            <td>first_name</td>
            <td>No</td>
            <td>First name</td>
        </tr>
        <tr>
            <td>last_name</td>
            <td>No</td>
            <td>Last name</td>
        </tr>
        <tr>
            <td>email</td>
            <td>No</td>
            <td>Email address</td>
        </tr>
        <tr>
            <td>role</td>
            <td>No</td>
            <td>
                Role. Available:
                <ul>
                    <li>{{ App\Models\User::ROLE_PARTNER_ADMIN }}</li>
                    <li>{{ App\Models\User::ROLE_PARTNER_USER }}</li>
                </ul>
            </td>
        </tr>
        <tr>
            <td>active</td>
            <td>Yes</td>
            <td>1 - Active, 0 - Inactive</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_partner.update', ['id' => '|id|']),
        'method' => 'put',
        'id' => 'update-partner-form',
        'form' => [
            'access_token' => ['text'],
            'first_name' => ['text'],
			'last_name' => ['text'],
			'email' => ['text'],
			'role' => ['text'],
			'active' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='list-partners-for-tenant'>List For Tenant</h2>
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
      "{User objects}"
    ]
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To list partners under tenant, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_partner.list_for_tenant', ['tenant_id' => '|tenant_id|']) }}</code></p>

    <h3 id="list-partners-for-tenant-parameters">Query Parameters</h3>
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
            <td>active</td>
            <td>Yes</td>
            <td>1 - Active, 0 - Inactive</td>
        </tr>
        <tr>
            <td>sort_by</td>
            <td>Yes</td>
            <td>
                Sort by fields. Available options:
                <ul>
                    <li><strong>email</strong></li>
                    <li><strong>first_name</strong></li>
                    <li><strong>last_name</strong></li>
                    <li><strong>role</strong></li>
                    <li><strong>last_activity</strong></li>
                    <li><strong>active</strong></li>
                    <li><strong>created_at</strong></li>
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
        'action' => route("v{$version}".'api_partner.list_for_tenant', ['tenant_id' => '|tenant_id|']),
        'method' => 'get',
        'id' => 'list-partners-for-tenant-form',
        'form' => [
            'access_token' => ['text'],
            'search' => ['text'],
            'active' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
            'limit' => ['text'],
            'offset' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='partner-request-upgrade'>Request Demo Upgrade</h2>
    @include('docs.responses.success')

    <p>
        To send request to upgrade demo partner to life, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_partner.request_demo_upgrade') }}</code></p>

    <h3 id="partner-request-upgrade-parameters">Query Parameters</h3>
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
            <td>phone</td>
            <td>Yes</td>
            <td>Phone number</td>
        </tr>
        <tr>
            <td>content</td>
            <td>No</td>
            <td>Request text</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_partner.request_demo_upgrade'),
        'method' => 'post',
        'id' => 'partner-request-upgrade-form',
        'form' => [
            'access_token' => ['text'],
            'phone' => ['text'],
            'content' => ['text'],
        ]]
    )

    <h2 id='demo-life-partner'>Update Demo to Life</h2>
    @include('docs.responses.success')

    <p>
        To update demo partner to life account, you need to send
        <code class="prettyprint">POST</code> request with partner UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_partner.demo_to_life', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_partner.demo_to_life', ['id' => '|id|']),
        'method' => 'post',
        'id' => 'demo-life-partner-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='partner-onboarding-tour'>Onboarding Tour</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-profile">Get Profile</a></p>
    </blockquote>

    <p>
        To update partner onboarding tour, you need to send
        <code class="prettyprint">POST</code> request with tour JSON.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_partner.onboarding_tour') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_partner.onboarding_tour'),
        'method' => 'post',
        'id' => 'partner-onboarding-tour-form',
        'form' => [
            'access_token' => ['text'],
            'onboarding_tour' => ['text'],
        ]]
    )