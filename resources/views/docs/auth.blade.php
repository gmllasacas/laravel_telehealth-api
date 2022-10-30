<div class="horizontal-line"></div>
<h1 id='authentication'>Authentication</h1>
	<h2 id='get-token'>Get Token</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "access_token":"f9dd6600651a12cd4f7ece2ad045250551da7675",
    "expires_in":345600,
    "token_type":"Bearer",
    "scope":null,
    "geniemd_token": "7defd464c4724b9a8c302267abb6188b"
}
        </code>
    </pre>

    <p>
        Authentication is simple and required for most requests step. To login, you need to send
        <code class="prettyprint">POST</code> request with few parameters.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_login') }}</code></p>
    
    <h3 id="get-token-parameters">Query Parameters</h3>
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
                <td>email</td>
                <td>No</td>
                <td>This parameter have to be the <code class="prettyprint">email</code> for account</td>
            </tr>
            <tr>
                <td>password</td>
                <td>No</td>
                <td>This parameter have to be the <code class="prettyprint">password</code> for current user account</td>
            </tr>
            <tr>
                <td>get_refresh</td>
                <td>Yes</td>
                <td>To get refresh token you need to submit this parameter with 1 as value</td>
            </tr>
        </tbody>
    </table>

    <h3 id="get-token-error">Errors code</h3>
    <table>
        <thead>
            <tr>
                <td>Code</td>
                <td>Description</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>10</td>
                <td>Wrong email</td>
            </tr>
            <tr>
                <td>11</td>
                <td>Wrong password</td>
            </tr>
            <tr>
                <td>12</td>
                <td>User is not verified</td>
            </tr>
            <tr>
                <td>13</td>
                <td>User has to reset password</td>
            </tr>
        </tbody>
    </table>
    
    @include('docs/test_form', array(
        'action' => route("v{$version}".'api_login'),
        'method' => 'post',
        'id' => 'get-token-form',
        'form' => [
        	'email' => ['text'],
        	'password' => ['text'],
        	'get_refresh' => ['text'],
    	],
    ))

    @if (!session('docs_sales_access') && !session('docs_pharmacy_access'))
    <h2 id='refresh-token'>Refresh Token</h2>

    <blockquote>
        <p>In successful response you'll see same response as from <a href="#get-token">Get Token</a></p>
    </blockquote>

    <p>
        To refresh token, you need to send
        <code class="prettyprint">POST</code> request with single parameter <strong>refresh_token</strong>.
    </p>
    <p><code class="prettyprint">POST <?php echo route("v{$version}".'api_refresh_token')?></code></p>

    <?php echo view('docs.test_form', array(
        'action' => route("v{$version}".'api_refresh_token'),
        'method' => 'post',
        'id' => 'refresh-token-form',
        'form' => [
            'refresh_token' => ['text'],
        ],
    )); ?>

    <h2 id='register-user'>Register</h2>

    @include('docs.responses.success')

    <p>
        To register new user, you need to send
        <code class="prettyprint">POST</code> request with few parameters.
        <strong>Available only for self-registering roles.</strong>
    </p>
    <p><code class="prettyprint">POST <?php echo route("v{$version}".'api_register')?></code></p>

    <h3 id="register-user-parameters">Query Parameters</h3>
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
            <td>User's first name.</td>
        </tr>
        <tr>
            <td>last_name</td>
            <td>No</td>
            <td>User's last name.</td>
        </tr>
        <tr>
            <td>email</td>
            <td>No</td>
            <td>Must be valid and unique email address of the user.</td>
        </tr>
        <tr>
            <td>role</td>
            <td>No</td>
            <td>
                User role. Available:
                <ul>
                    @foreach (\App\Models\User::selfRegisterRoles() as $item)
                    <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>password</td>
            <td>No</td>
            <td>Password of the user. Must be at least 8 chars, one uppercase letter and one number.</td>
        </tr>
        <tr>
            <td>tenant_id</td>
            <td>Yes</td>
            <td>Tenant UUID. <strong>Required for {{ \App\Models\User::ROLE_CONSUMER }} role</strong></td>
        </tr>
        <tr>
            <td>zendesk_id</td>
            <td>Yes</td>
            <td>User zendesk id</td>
        </tr>
        <tr>
            <td>date_of_birth</td>
            <td>Yes</td>
            <td>Date of birth. Date format: YYYY-MM-DD. <strong>Required for {{ \App\Models\User::ROLE_CONSUMER }} role</strong></td>
        </tr>
        <tr>
            <td>zip_code</td>
            <td>Yes</td>
            <td>Zip code. <strong>Required for {{ \App\Models\User::ROLE_CONSUMER }} role</strong></td>
        </tr>
        <tr>
            <td>tenant_name</td>
            <td>Yes</td>
            <td>New tenant name which will be created for partner. <strong>Required for {{ \App\Models\User::ROLE_PARTNER_ADMIN }} role</strong></td>
        </tr>
        <tr>
            <td>site_url</td>
            <td>Yes</td>
            <td>Site url for email link. Format like: <strong>https://somesite.com</strong></td>
        </tr>
        <tr>
            <td>phone</td>
            <td>Yes</td>
            <td>Phone number</td>
        </tr>
        </tbody>
    </table>


    @include('docs.test_form', [
        'action' => route("v{$version}".'api_register'),
        'method' => 'post',
        'id' => 'register-user-form',
        'form' => [
            'first_name' => ['text'],
			'last_name' => ['text'],
			'email' => ['text'],
			'role' => ['text'],
			'password' => ['text'],
			'tenant_id' => ['text'],
			'zendesk_id' => ['text'],
			'date_of_birth' => ['text'],
			'zip_code' => ['text'],
			'tenant_name' => ['text'],
			'site_url' => ['text'],
			'phone' => ['text'],
        ]]
    )

    <h2 id='verify-account'>Verify Account</h2>

    @include('docs.responses.success')

    <p>
        After register new user, you need to send
        <code class="prettyprint">POST</code> request with <strong>verification_code</strong> from confirmation email.
    </p>
    <p><code class="prettyprint">POST <?php echo route("v{$version}".'api_verify_account')?></code></p>

    <?php echo view('docs.test_form', array(
        'action' => route("v{$version}".'api_verify_account'),
        'method' => 'post',
        'id' => 'verify-account-form',
        'form' => [
            'verification_code' => ['text'],
        ],
    )); ?>

    <h2 id='forgot-password'>Forgot Password</h2>

    @include('docs.responses.success')

    <p>
        To make request to send forgot password email, you need to send
        <code class="prettyprint">POST</code> request with email.
    </p>
    <p><code class="prettyprint">POST <?php echo route("v{$version}".'api_forgot_password')?></code></p>

    <h3 id="forgot-password-parameters">Query Parameters</h3>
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
            <td>email</td>
            <td>No</td>
            <td>Email address.</td>
        </tr>
        <tr>
            <td>site_url</td>
            <td>Yes</td>
            <td>Site url for email link. Format like: <strong>https://somesite.com</strong></td>
        </tr>
        </tbody>
    </table>


    @include('docs.test_form', [
        'action' => route("v{$version}".'api_forgot_password'),
        'method' => 'post',
        'id' => 'forgot-password-form',
        'form' => [
            'email' => ['text'],
            'site_url' => ['text'],
        ]]
    )

    <h2 id='reset-password'>Reset Password</h2>

    @include('docs.responses.success')

    <p>
        To reset password, you need to send
        <code class="prettyprint">POST</code> request with hash and new password.
    </p>
    <p><code class="prettyprint">POST <?php echo route("v{$version}".'api_reset_password')?></code></p>

    <h3 id="reset-password-parameters">Query Parameters</h3>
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
            <td>hash</td>
            <td>No</td>
            <td>Reset password hash.</td>
        </tr>
        <tr>
            <td>password</td>
            <td>No</td>
            <td>New password.</td>
        </tr>
        </tbody>
    </table>


    @include('docs.test_form', [
        'action' => route("v{$version}".'api_reset_password'),
        'method' => 'post',
        'id' => 'reset-password-form',
        'form' => [
            'hash' => ['text'],
            'password' => ['text'],
        ]]
    )

    <h2 id='impersonate'>Impersonate</h2>

    <blockquote>
        <p>In successful response you'll see same response as from <a href="#get-token">Get Token</a></p>
    </blockquote>

    <p>
        To get access token of another user, you need to send
        <code class="prettyprint">POST</code> request.
        <strong>Only to get Patient's token.</strong>
    </p>
    <p><code class="prettyprint">POST <?php echo route("v{$version}".'api_impersonate')?></code></p>

    <?php echo view('docs.test_form', array(
        'action' => route("v{$version}".'api_impersonate'),
        'method' => 'post',
        'id' => 'impersonate-form',
        'form' => [
            'access_token' => ['text'],
            'user_id' => ['text'],
        ],
    )); ?>
    @endif
