<div class="horizontal-line"></div>
<h1 id='patient-address'>Patient Addresses</h1>
    <h2 id='patient-address-create'>Create Patient Address</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-patient-address">Get Specific Patient Address</a></p>
    </blockquote>

    <p>
        To create new patient address, you need to send
        <code class="prettyprint">POST</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_patient.create_address', ['patient_id' => '|patient_id|']) }}</code></p>

    <h3 id="patient-address-create-parameters">Query Parameters</h3>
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
            <td>First Name</td>
        </tr>
        <tr>
            <td>last_name</td>
            <td>Yes</td>
            <td>Last Name</td>
        </tr>
        <tr>
            <td>primary_address</td>
            <td>No</td>
            <td>Primary address line</td>
        </tr>
        <tr>
            <td>secondary_address</td>
            <td>Yes</td>
            <td>Secondary address line</td>
        </tr>
        <tr>
            <td>city</td>
            <td>No</td>
            <td>City</td>
        </tr>
        <tr>
            <td>state</td>
            <td>No</td>
            <td>State</td>
        </tr>
        <tr>
            <td>zip_code</td>
            <td>No</td>
            <td>Zip code</td>
        </tr>
        <tr>
            <td>country</td>
            <td>Yes</td>
            <td>Country. By default <strong>US</strong></td>
        </tr>
        <tr>
            <td>phone</td>
            <td>Yes</td>
            <td>Phone number</td>
        </tr>
        <tr>
            <td>is_primary</td>
            <td>No</td>
            <td>Is primary address, 1 - Yes, 0 - No.</td>
        </tr>
        <tr>
            <td>type</td>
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
        'action' => route("v{$version}".'api_patient.create_address', ['patient_id' => '|patient_id|']),
        'method' => 'post',
        'id' => 'patient-address-create-form',
        'form' => [
            'access_token' => ['text'],
            'first_name' => ['text'],
            'last_name' => ['text'],
            'primary_address' => ['text'],
            'secondary_address' => ['text'],
            'city' => ['text'],
            'state' => ['text'],
            'zip_code' => ['text'],
            'country' => ['text'],
            'phone' => ['text'],
            'is_primary' => ['text'],
            'type' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='patient-address-update'>Update Patient Address</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-patient-address">Get Specific Patient Address</a></p>
    </blockquote>

    <p>
        To update patient address, you need to send
        <code class="prettyprint">PUT</code> request with patient and address UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_patient.update_address', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.update_address', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'put',
        'id' => 'patient-address-update-form',
        'form' => [
            'access_token' => ['text'],
            'first_name' => ['text'],
            'last_name' => ['text'],
            'primary_address' => ['text'],
            'secondary_address' => ['text'],
            'city' => ['text'],
            'state' => ['text'],
            'zip_code' => ['text'],
            'country' => ['text'],
            'phone' => ['text'],
            'is_primary' => ['text'],
            'type' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )

    <h2 id='all-patient-addresses'>Get All Patient Addresses</h2>
    <blockquote>
        <p>In successful response you'll get list of items same as <a href="#get-patient-address">Get Specific Patient Address</a></p>
    </blockquote>

    <p>
        To get all patient addresses, you need to send
        <code class="prettyprint">GET</code> with patient UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_all_addresses', ['patient_id' => '|patient_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_all_addresses', ['patient_id' => '|patient_id|']),
        'method' => 'get',
        'id' => 'all-patient-addresses-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='get-patient-address'>Get Specific Patient Address</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": 307,
    "user_id": "017e25d7-a18d-4420-bf1e-ae9f1193fec7",
    "first_name": "Test",
    "last_name": "Name",
    "primary_address": "Market Street",
    "secondary_address": null,
    "city": "San Diego",
    "state": "CA",
    "zip_code": "92101",
    "country": "US",
    "phone": "+16197879264",
    "is_primary": 0,
    "type": "residential",
    "created_at": "2021-04-30T07:39:29.000000Z",
    "updated_at": "2021-05-04T06:53:10.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific patient address, you need to send
        <code class="prettyprint">GET</code> request with patient and address UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_address', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_address', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'get',
        'id' => 'get-patient-address-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )

    <h2 id='delete-patient-address'>Delete Address</h2>
    @include('docs.responses.success')

    <p>
        To delete patient address, you need to send
        <code class="prettyprint">DELETE</code> request with patient and address UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_patient.delete_address', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.delete_address', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'delete',
        'id' => 'delete-patient-address-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )
