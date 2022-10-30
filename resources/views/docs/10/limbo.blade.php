<div class="horizontal-line"></div>
<h1 id='limbo-list'>Limbo List</h1>
    <h2 id='list-patients-for-limbo'>List Patients For Limbo</h2>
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
        To list patients for Limbo List, you need to send
        <code class="prettyprint">GET</code> request.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_limbo.list_patients') }}</code></p>

    <h3 id="list-patients-for-limbo-parameters">Query Parameters</h3>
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
            <td>Yes</td>
            <td>Email filter</td>
        </tr>
        <tr>
            <td>first_name</td>
            <td>Yes</td>
            <td>First name filter</td>
        </tr>
        <tr>
            <td>last_name</td>
            <td>Yes</td>
            <td>Last name filter</td>
        </tr>
        <tr>
            <td>full_name</td>
            <td>Yes</td>
            <td>Full name filter</td>
        </tr>
        <tr>
            <td>date_of_birth</td>
            <td>Yes</td>
            <td>Date of birth filter. Date format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>zip_code</td>
            <td>Yes</td>
            <td>Zip code filter</td>
        </tr>
        <tr>
            <td>join_date</td>
            <td>Yes</td>
            <td>Join date filter. Date format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>sort_by</td>
            <td>Yes</td>
            <td>
                Sort by fields. Available options:
                <ul>
                    <li><strong>first_name</strong></li>
                    <li><strong>last_name</strong></li>
                    <li><strong>date_of_birth</strong></li>
                    <li><strong>zip_code</strong></li>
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
        'action' => route("v{$version}".'api_limbo.list_patients'),
        'method' => 'get',
        'id' => 'list-patients-for-limbo-form',
        'form' => [
            'access_token' => ['text'],
            'email' => ['text'],
            'first_name' => ['text'],
            'last_name' => ['text'],
            'full_name' => ['text'],
            'date_of_birth' => ['text'],
            'zip_code' => ['text'],
            'join_date' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
            'limit' => ['text'],
            'offset' => ['text'],
        ]]
    )

    <h2 id='list-matches-for-limbo'>List Matches</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "total": 1,
    "offset": 0,
    "limit": "10",
    "items": [
      {
        "id": 2,
        "medvantx_id": "test",
        "first_name": "Test",
        "last_name": "Test",
        "date_of_birth": null,
        "zip_code": "92101",
        "created_at": "2021-07-20T08:24:34.000000Z",
        "updated_at": "2021-07-20T08:24:34.000000Z"
      }
    ]
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To list limbo matches, you need to send
        <code class="prettyprint">GET</code> request.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_limbo.list_matches') }}</code></p>

    <h3 id="list-matches-for-limbo-parameters">Query Parameters</h3>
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
            <td>Yes</td>
            <td>First name filter</td>
        </tr>
        <tr>
            <td>last_name</td>
            <td>Yes</td>
            <td>Last name filter</td>
        </tr>
        <tr>
            <td>date_of_birth</td>
            <td>Yes</td>
            <td>Date of birth filter. Date format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>zip_code</td>
            <td>Yes</td>
            <td>Zip code filter</td>
        </tr>
        <tr>
            <td>sort_by</td>
            <td>Yes</td>
            <td>
                Sort by fields. Available options:
                <ul>
                    <li><strong>first_name</strong></li>
                    <li><strong>last_name</strong></li>
                    <li><strong>date_of_birth</strong></li>
                    <li><strong>zip_code</strong></li>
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
        'action' => route("v{$version}".'api_limbo.list_matches'),
        'method' => 'get',
        'id' => 'list-matches-for-limbo-form',
        'form' => [
            'access_token' => ['text'],
            'first_name' => ['text'],
            'last_name' => ['text'],
            'date_of_birth' => ['text'],
            'zip_code' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
            'limit' => ['text'],
            'offset' => ['text'],
        ]]
    )

    <h2 id='link-patient-limbo'>Link Patient</h2>

    @include('docs.responses.success')

    <p>
        To link patient profile to Limbo list item, you need to send
        <code class="prettyprint">POST</code> request with patient UUID and limbo ID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_limbo.link', ['patient_id' => '|patient_id|', 'limbo_id' => '|limbo_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_limbo.link', ['patient_id' => '|patient_id|', 'limbo_id' => '|limbo_id|']),
        'method' => 'post',
        'id' => 'link-patient-limbo-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'limbo_id']]
    )

    <h2 id='add-patient-to-limbo'>Add Patient to Limbo</h2>

    @include('docs.responses.success')

    <p>
        To manually add patient to limbo list, you need to send
        <code class="prettyprint">POST</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_limbo.add_to_limbo', ['patient_id' => '|patient_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_limbo.add_to_limbo', ['patient_id' => '|patient_id|']),
        'method' => 'post',
        'id' => 'add-patient-to-limbo-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )
