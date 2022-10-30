<div class="horizontal-line"></div>
<h1 id='patient'>Patient</h1>
    <h2 id='get-patient'>Get Patient</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "23a2c521-aab3-4422-8f03-6826470cc99b",
    "first_name": "Patinet",
    "last_name": "Test3",
    "email": "patient3@test.com",
    "role": "consumer",
    "tenant_id": "00000000-0000-0000-0000-000000000001",
    "zendesk_id": null,
    "last_activity": null,
    "created_at": "2021-05-11T06:21:16.000000Z",
    "updated_at": "2021-05-11T06:21:16.000000Z",
    "profile": {
      "id": "23a2c521-aab3-4422-8f03-6826470cc99b",
      "date_of_birth": "1980-01-01",
      "zip_code": "92101",
      "primary_phone": null,
      "alternate_phone": null,
      "gender": null,
      "group_id": null,
      "patient_pointer": null,
      "store_id": null,
      "medvantx_id": "23a2c521-aab3-4422-8f03-6826470cc99b",
      "is_limbo": 0,
      "created_at": "2021-05-11T06:21:16.000000Z",
      "updated_at": "2021-05-11T06:21:16.000000Z",
      "addresses": ["{Patient address objects}"]
    }
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific Patient, you need to send
        <code class="prettyprint">GET</code> request with UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-patient-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='add-medication'>Add Medication for Patient</h2>
    <blockquote>
        <p>In successful response you'll see same response as item of <a href="#get-patient-medications">Get All Medications for Patient</a></p>
    </blockquote>

    <p>
        To add new medication, you need to send
        <code class="prettyprint">POST</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_patient.add_medication', ['id' => '|id|']) }}</code></p>

    <h3 id="add-medication-parameters">Query Parameters</h3>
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
            <td>Medication name.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.add_medication', ['id' => '|id|']),
        'method' => 'post',
        'id' => 'add-medication-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='get-patient-medications'>Get All Medications for Patient</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": [
    {
      "id": "d01f3197-b8e5-4af1-9690-647d26541bec",
      "name": "ANTIBIOTICS",
      "created_at": "2020-11-10T09:35:46.000000Z",
      "updated_at": "2020-11-10T09:35:46.000000Z"
    }
  ],
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all medications, you need to send
        <code class="prettyprint">GET</code> with patient UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_all_medications', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_all_medications', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-patient-medications-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='delete-patient-medication'>Delete Medication for Patient</h2>
    @include('docs.responses.success')

    <p>
        To delete medication for patient, you need to send
        <code class="prettyprint">DELETE</code> request with patient and medication UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_patient.delete_medication', ['patient_id' => '|patient_id|', 'medication_id' => '|medication_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.delete_medication', ['patient_id' => '|patient_id|', 'medication_id' => '|medication_id|']),
        'method' => 'delete',
        'id' => 'delete-patient-medication-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'medication_id']]
    )

    <h2 id='get-site-patients'>Get all Patients for Site</h2>
    <blockquote>
        <p>In successful response you'll see list of <a href="#get-patient">Get Patient</a> responses</p>
    </blockquote>

    <p>
        To get all patients for site, you need to send
        <code class="prettyprint">GET</code> request with tenant and site UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_site_patients', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_site_patients', ['tenant_id' => '|tenant_id|', 'site_id' => '|site_id|']),
        'method' => 'get',
        'id' => 'get-site-patients-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id', 'site_id']]
    )

    <h2 id='update-patient'>Update Patient</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-patient">Get Patient</a></p>
    </blockquote>

    <p>
        To update patient, you need to send
        <code class="prettyprint">PUT</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_patient.update', ['id' => '|id|']) }}</code></p>

    <h3 id="update-patient-parameters">Query Parameters</h3>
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
            <td>primary_phone</td>
            <td>Yes</td>
            <td>Primary phone</td>
        </tr>
        <tr>
            <td>alternate_phone</td>
            <td>Yes</td>
            <td>Alternate phone</td>
        </tr>
        <tr>
            <td>zip_code</td>
            <td>Yes</td>
            <td>Zip code</td>
        </tr>
        <tr>
            <td>group_id</td>
            <td>Yes</td>
            <td>Group Id</td>
        </tr>
        <tr>
            <td>patient_pointer</td>
            <td>Yes</td>
            <td>Patient pointer</td>
        </tr>
        <tr>
            <td>gender</td>
            <td>Yes</td>
            <td>Patient gender</td>
        </tr>
        <tr>
            <td>addresses</td>
            <td>Yes</td>
            <td>List of patient addresses</td>
        </tr>
        <tr>
            <td>addresses => primary_address</td>
            <td>No</td>
            <td>Primary address line</td>
        </tr>
        <tr>
            <td>addresses => secondary_address</td>
            <td>Yes</td>
            <td>Secondary address line</td>
        </tr>
        <tr>
            <td>addresses => city</td>
            <td>No</td>
            <td>City</td>
        </tr>
        <tr>
            <td>addresses => state</td>
            <td>No</td>
            <td>State</td>
        </tr>
        <tr>
            <td>addresses => zip_code</td>
            <td>No</td>
            <td>Zip code</td>
        </tr>
        <tr>
            <td>addresses => country</td>
            <td>Yes</td>
            <td>Country. By default <strong>US</strong></td>
        </tr>
        <tr>
            <td>addresses => phone</td>
            <td>Yes</td>
            <td>Phone</td>
        </tr>
        <tr>
            <td>addresses => is_primary</td>
            <td>Yes</td>
            <td>Is primary address, 1 - Yes, 0 - No. By default <strong>0</strong></td>
        </tr>
        <tr>
            <td>addresses => type</td>
            <td>No</td>
            <td>
                Address type.
                <ul>
                    @foreach(\App\Models\Address::getTypes() as $type)
                    <li>{{ $type }}</li>
                    @endforeach
                </ul>
            </td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.update', ['id' => '|id|']),
        'method' => 'put',
        'id' => 'update-patient-form',
        'form' => [
            'access_token' => ['text'],
			'primary_phone' => ['text'],
			'alternate_phone' => ['text'],
			'zip_code' => ['text'],
			'group_id' => ['text'],
			'patient_pointer' => ['text'],
			'gender' => ['text'],
			'addresses[0][primary_address]' => ['text'],
            'addresses[0][secondary_address]' => ['text'],
            'addresses[0][city]' => ['text'],
            'addresses[0][state]' => ['text'],
            'addresses[0][zip_code]' => ['text'],
            'addresses[0][country]' => ['text'],
            'addresses[0][phone]' => ['text'],
            'addresses[0][is_primary]' => ['text'],
            'addresses[0][type]' => ['text'],
            'addresses[1][primary_address]' => ['text'],
            'addresses[1][secondary_address]' => ['text'],
            'addresses[1][city]' => ['text'],
            'addresses[1][state]' => ['text'],
            'addresses[1][zip_code]' => ['text'],
            'addresses[1][country]' => ['text'],
            'addresses[1][is_primary]' => ['text'],
            'addresses[1][type]' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='all-patients'>Get all Patients across Sites</h2>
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
        To get all Patients across all sites, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'get_all_patients') }}</code></p>

    <h3 id="all-patients-parameters">Query Parameters</h3>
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
            <td>Tenant id filter</td>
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
                    <li><strong>email</strong></li>
                    <li><strong>first_name</strong></li>
                    <li><strong>last_name</strong></li>
                    <li><strong>last_activity</strong></li>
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
        'action' => route("v{$version}".'get_all_patients'),
        'method' => 'get',
        'id' => 'all-patients-form',
        'form' => [
            'access_token' => ['text'],
            'tenant_id' => ['text'],
            'search' => ['text'],
            'active' => ['text'],
            'first_name' => ['text'],
            'last_name' => ['text'],
            'date_of_birth' => ['text'],
            'zip_code' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
            'limit' => ['text'],
            'offset' => ['text'],
        ],
        ]
    )

    <h2 id='post-signup-patient'>Post-Signup Patient</h2>
    @include('docs.responses.success')

    <p>
        To run post-signup actions for new patient, you need to send
        <code class="prettyprint">POST</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_patient.post_signup', ['id' => '|id|']) }}</code></p>

    <h3 id="post-signup-patient-parameters">Query Parameters</h3>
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
            <td>Patient email address</td>
        </tr>
        <tr>
            <td>shipping_address_id</td>
            <td>Yes</td>
            <td>Shipping address id.</td>
        </tr>
        <tr>
            <td>billing_address_id</td>
            <td>Yes</td>
            <td>Billing address id.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.post_signup', ['id' => '|id|']),
        'method' => 'post',
        'id' => 'post-signup-patient-form',
        'form' => [
            'access_token' => ['text'],
            'email' => ['text'],
            'shipping_address_id' => ['text'],
            'billing_address_id' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )
