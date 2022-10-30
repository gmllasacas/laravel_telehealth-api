<div class="horizontal-line"></div>
<h1 id='patient-communicationpref'>Patient Communication Preference (Notifications)</h1>
    <h2 id='get-patient-communicationpref'>Get Communication Preference for Patient</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "9a66aae4-5ca1-4389-a84b-648e8c0c1e3c",
    "email_order_status_updates": 1,
    "email_prescription_available": 1,
    "email_prescription_renewals": 1,
    "sms_notifications": 0,
    "created_at": "2020-11-11T14:50:56.000000Z",
    "updated_at": "2020-11-11T14:50:56.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get patient communication preferences, you need to send
        <code class="prettyprint">GET</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_communicationpreference', ['patient_id' => '|patient_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_communicationpreference', ['patient_id' => '|patient_id|']),
        'method' => 'get',
        'id' => 'get-patient-communicationpref-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='update-patient-communicationpref'>Update Communication Preference for Patient</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-patient-communicationpref">Get Communication Preference for Patient</a></p>
    </blockquote>

    <p>
        To update patient communication preferences, you need to send
        <code class="prettyprint">PUT</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_patient.update_communicationpreference', ['patient_id' => '|patient_id|']) }}</code></p>

    <h3 id="update-patient-communicationpref-parameters">Query Parameters</h3>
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
            <td>email_order_status_updates</td>
            <td>No</td>
            <td>Email Order status updates. 1 - Enabled, 0 - Disabled</td>
        </tr>
        <tr>
            <td>email_prescription_available</td>
            <td>No</td>
            <td>Email prescription available. 1 - Enabled, 0 - Disabled</td>
        </tr>
        <tr>
            <td>email_prescription_renewals</td>
            <td>No</td>
            <td>Email prescription renewals. 1 - Enabled, 0 - Disabled</td>
        </tr>
        <tr>
            <td>sms_notifications</td>
            <td>No</td>
            <td>SMS notifications. 1 - Enabled, 0 - Disabled</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.update_communicationpreference', ['patient_id' => '|patient_id|']),
        'method' => 'put',
        'id' => 'update-patient-communicationpref-form',
        'form' => [
            'access_token' => ['text'],
            'email_order_status_updates' => ['text'],
			'email_prescription_available' => ['text'],
			'email_prescription_renewals' => ['text'],
			'sms_notifications' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )