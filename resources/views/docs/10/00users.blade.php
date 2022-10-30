<div class="horizontal-line"></div>
<h1 id='users'>Users</h1>

    <h2 id='create-user'>Create User</h2>

    @include('docs.responses.success')

    <p>
        To create new user, you need to send
        <code class="prettyprint">POST</code> request with few parameters and access token.
    </p>
    <p><code class="prettyprint">POST <?php echo route("v{$version}".'api_create_user')?></code></p>

    <h3 id="create-user-parameters">Query Parameters</h3>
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
                User role. For each role of current user available own list of roles to create:
                <ul>
                    @foreach (\App\Models\User::getRolesToCreate(null, false, true) as $key => $item)
                        <li>
                            {{ $key }}
                            <ul>
                                @foreach($item as $role)
                                    <li>{{ $role }}</li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>tenant_id</td>
            <td>Yes</td>
            <td>
                Tenant UUID.
                <strong>Required for {{ \App\Models\User::ROLE_PARTNER_ADMIN }}, {{ \App\Models\User::ROLE_PARTNER_USER }} and {{ \App\Models\User::ROLE_CONSUMER }} role</strong>.
                This field is not required when send <strong>tenant_name</strong>.
            </td>
        </tr>
        <tr>
            <td>tenant_name</td>
            <td>Yes</td>
            <td>Tenant name for creating DEMO partner</td>
        </tr>
        <tr>
            <td>zendesk_id</td>
            <td>Yes</td>
            <td>User zendesk id</td>
        </tr>
        <tr>
            <td>password</td>
            <td>Yes</td>
            <td>Password of the user. Must be at least 8 chars, one uppercase letter and one number.</td>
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
            <td>show_onboarding_step3</td>
            <td>Yes</td>
            <td>Show partner onboarding step 3. 1 - Yes, 0 - No. Default 1. Available only for partner roles</td>
        </tr>
        <tr>
            <td>show_onboarding_step4</td>
            <td>Yes</td>
            <td>Show partner onboarding step 4. 1 - Yes, 0 - No. Default 1. Available only for partner roles</td>
        </tr>
        <tr>
            <td>demo</td>
            <td>Yes</td>
            <td>Is this demo user? 1 - Yes, 0 - No. Only for <strong>partner_admin</strong> role</td>
        </tr>
        <tr>
            <td>site_url</td>
            <td>Yes</td>
            <td>Site url for email link. Format like: <strong>https://somesite.com</strong></td>
        </tr>
        </tbody>
    </table>


    @include('docs.test_form', [
        'action' => route("v{$version}".'api_create_user'),
        'method' => 'post',
        'id' => 'create-user-form',
        'form' => [
            'access_token' => ['text'],
            'first_name' => ['text'],
            'last_name' => ['text'],
            'email' => ['text'],
            'role' => ['text'],
            'tenant_id' => ['text'],
            'tenant_name' => ['text'],
            'zendesk_id' => ['text'],
            'password' => ['text'],
            'date_of_birth' => ['text'],
            'zip_code' => ['text'],
            'show_onboarding_step3' => ['text'],
            'show_onboarding_step4' => ['text'],
            'demo' => ['text'],
            'site_url' => ['text'],
        ]]
    )

    <h2 id='get-profile'>Get Profile</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "fbabe0c2-75a3-4a4e-be99-140b1bd8460e",
    "first_name": "Patient",
    "last_name": "Test",
    "email": "patient1@test.com",
    "role": "consumer",
    "tenant_id": null,
    "zendesk_id": "test",
    "last_activity": "2021-04-08 10:19:35",
    "active": 1,
    "demo": 0,
    "site_url": null,
    "created_at": "2021-04-08T10:15:00.000000Z",
    "updated_at": "2021-04-08T10:19:35.000000Z",
    "profile": "{Profile object}"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get profile data of current user, you need to send
        <code class="prettyprint">GET</code> request with access token.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_get_profile') }}</code></p>

    @include('docs/test_form', array(
        'action' => route("v{$version}".'api_get_profile'),
        'method' => 'get',
        'id' => 'get-profile-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ))

    <h2 id='update-profile'>Update Profile</h2>

    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-profile">Get Profile</a></p>
    </blockquote>

    <p>
        To update user profile, you need to send
        <code class="prettyprint">PUT</code> request with few parameters and access token.
    </p>
    <p><code class="prettyprint">PUT <?php echo route("v{$version}".'api_update_profile')?></code></p>

    <h3 id="update-profile-parameters">Query Parameters</h3>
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
            <td>tenant_id</td>
            <td>Yes</td>
            <td>Tenant UUID.</td>
        </tr>
        <tr>
            <td>zendesk_id</td>
            <td>Yes</td>
            <td>User zendesk id</td>
        </tr>
        <tr>
            <td>date_of_birth</td>
            <td>Yes</td>
            <td>Date of birth. Date format: YYYY-MM-DD. <strong>Available for {{ \App\Models\User::ROLE_CONSUMER }} role</strong></td>
        </tr>
        <tr>
            <td>zip_code</td>
            <td>Yes</td>
            <td>Zip code. <strong>Available for {{ \App\Models\User::ROLE_CONSUMER }} role</strong></td>
        </tr>
        <tr>
            <td>show_onboarding_step3</td>
            <td>Yes</td>
            <td>Show partner onboarding step 3. 1 - Yes, 0 - No. Default 1. Available only for partner roles</td>
        </tr>
        <tr>
            <td>show_onboarding_step4</td>
            <td>Yes</td>
            <td>Show partner onboarding step 4. 1 - Yes, 0 - No. Default 1. Available only for partner roles</td>
        </tr>
        </tbody>
    </table>


    @include('docs.test_form', [
        'action' => route("v{$version}".'api_update_profile'),
        'method' => 'put',
        'id' => 'update-profile-form',
        'form' => [
            'access_token' => ['text'],
            'tenant_id' => ['text'],
            'zendesk_id' => ['text'],
            'date_of_birth' => ['text'],
            'zip_code' => ['text'],
            'show_onboarding_step3' => ['text'],
            'show_onboarding_step4' => ['text'],
        ]]
    )

    <h2 id='update-password'>Update Password</h2>

    @include('docs.responses.success')

    <p>
        To update current user password, you need to send
        <code class="prettyprint">PUT</code> request with required fields.
    </p>
    <p><code class="prettyprint">PUT <?php echo route("v{$version}".'api_update_password')?></code></p>

    <h3 id="update-password-parameters">Query Parameters</h3>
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
            <td>current_password</td>
            <td>No</td>
            <td>Current password.</td>
        </tr>
        <tr>
            <td>new_password</td>
            <td>No</td>
            <td>New password.</td>
        </tr>
        </tbody>
    </table>


    @include('docs.test_form', [
        'action' => route("v{$version}".'api_update_password'),
        'method' => 'put',
        'id' => 'update-password-form',
        'form' => [
            'access_token' => ['text'],
            'current_password' => ['text'],
            'new_password' => ['text'],
        ]]
    )

    <h2 id='get-all-profiles'>Admin - Get All Profiles</h2>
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
        To list all profiles data, you need to send
        <code class="prettyprint">GET</code> request with access token. Available for <strong>admins</strong> only.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_get_all_profiles') }}</code></p>

    <h3 id="get-all-profiles-parameters">Query Parameters</h3>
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
            <td>roles</td>
            <td>Yes</td>
            <td>
                List of user roles filter. Available list:
                <ul>
                    @foreach (\App\Models\User::getRolesToCreate(\App\Models\User::ROLE_SUPER_USER, false) as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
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

    @include('docs/test_form', array(
        'action' => route("v{$version}".'api_get_all_profiles'),
        'method' => 'get',
        'id' => 'get-all-profiles-form',
        'form' => [
            'access_token' => ['text'],
            'roles[0]' => ['text'],
            'roles[1]' => ['text'],
            'search' => ['text'],
            'active' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
            'limit' => ['text'],
            'offset' => ['text'],
        ],
    ))

    <h2 id='admin-edit-user'>Admin - Edit User</h2>

    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-profile">Get Profile</a></p>
    </blockquote>

    <p>
        To update user profile, you need to send
        <code class="prettyprint">PUT</code> request with few parameters and access token.
    </p>
    <p><code class="prettyprint">PUT <?php echo route("v{$version}".'api_admin_edit_user', ['id' => '|id|'])?></code></p>

    <h3 id="admin-edit-user-parameters">Query Parameters</h3>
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
            <td>active</td>
            <td>Yes</td>
            <td>User status. 1 - active, 0 - inactive.</td>
        </tr>
        <tr>
            <td>role</td>
            <td>Yes</td>
            <td>
                User role. For each role of current user available own list of roles:
                <ul>
                    @foreach (\App\Models\User::getRolesToUpdate(null, false, true) as $key => $item)
                        <li>
                            {{ $key }}
                            <ul>
                                @foreach($item as $role)
                                    <li>{{ $role }}</li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </td>
        </tr>
        </tbody>
    </table>


    @include('docs.test_form', [
        'action' => route("v{$version}".'api_admin_edit_user', ['id' => '|id|']),
        'method' => 'put',
        'id' => 'admin-edit-user-form',
        'form' => [
            'access_token' => ['text'],
            'active' => ['text'],
            'role' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )
