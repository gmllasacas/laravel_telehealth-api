<div class="horizontal-line"></div>
<h1 id='doctor'>Doctor</h1>
    <h2 id='doctor-create'>Create Doctor</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-doctor">Get Specific Doctor</a></p>
    </blockquote>

    <p>
        To create new doctor, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_doctor.create') }}</code></p>

    <h3 id="doctor-create-parameters">Query Parameters</h3>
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
            <td>First name.</td>
        </tr>
        <tr>
            <td>last_name</td>
            <td>No</td>
            <td>Last name</td>
        </tr>
        <tr>
            <td>number</td>
            <td>No</td>
            <td>NPI Number</td>
        </tr>
        <tr>
            <td>address_1</td>
            <td>No</td>
            <td>Address 1</td>
        </tr>
        <tr>
            <td>address_2</td>
            <td>Yes</td>
            <td>Address 2</td>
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
            <td>phone_number</td>
            <td>Yes</td>
            <td>Phone number</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_doctor.create'),
        'method' => 'post',
        'id' => 'doctor-create-form',
        'form' => [
            'access_token' => ['text'],
            'first_name' => ['text'],
            'last_name' => ['text'],
            'number' => ['text'],
            'address_1' => ['text'],
            'address_2' => ['text'],
            'city' => ['text'],
            'state' => ['text'],
            'zip_code' => ['text'],
            'phone_number' => ['text'],
        ]]
    )

    <h2 id='doctor-update'>Update Doctor</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-doctor">Get Specific Doctor</a></p>
    </blockquote>

    <p>
        To update doctor, you need to send
        <code class="prettyprint">PUT</code> request with doctor id.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_doctor.update', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_doctor.update', ['id' => '|id|']),
        'method' => 'put',
        'id' => 'doctor-update-form',
        'form' => [
            'access_token' => ['text'],
            'first_name' => ['text'],
            'last_name' => ['text'],
            'number' => ['text'],
            'address_1' => ['text'],
            'address_2' => ['text'],
            'city' => ['text'],
            'state' => ['text'],
            'zip_code' => ['text'],
            'phone_number' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='all-doctors'>Get All Doctors</h2>
    <blockquote>
        <p>In successful response you'll get list of items same as <a href="#get-doctor">Get Specific Doctor</a></p>
    </blockquote>

    <p>
        To get all Doctor, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_doctor.get_all') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_doctor.get_all'),
        'method' => 'get',
        'id' => 'all-doctors-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='get-doctor'>Get Specific Doctor</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": 1,
    "first_name": "Test",
    "last_name": "Doctor",
    "number": "123123",
    "address_1": "test",
    "address_2": null,
    "city": "San Diego",
    "state": "CA",
    "zip_code": "92101",
    "phone_number": "123123123",
    "created_at": "2021-04-29T08:02:25.000000Z",
    "updated_at": "2021-04-29T08:02:25.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific doctor, you need to send
        <code class="prettyprint">GET</code> request with doctor id.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_doctor.get', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_doctor.get', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-doctor-form',
        'form' => [
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='delete-doctor'>Delete Doctor</h2>
    @include('docs.responses.success')

    <p>
        To delete doctor, you need to send
        <code class="prettyprint">DELETE</code> request with doctor id.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_doctor.delete', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_doctor.delete', ['id' => '|id|']),
        'method' => 'delete',
        'id' => 'delete-doctor-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )
