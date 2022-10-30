<div class="horizontal-line"></div>
<h1 id='patient-card'>Patient Card</h1>
    <h2 id='add-patient-card'>Add new CC details</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-patient-card">Get CC Details</a></p>
    </blockquote>

    <p>
        To add new credit card, you need to send
        <code class="prettyprint">POST</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_patient.add_cc', ['patient_id' => '|patient_id|']) }}</code></p>

    <h3 id="add-patient-card-parameters">Query Parameters</h3>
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
            <td>cc_holder_name</td>
            <td>No</td>
            <td>Name of card holder.</td>
        </tr>
        <tr>
            <td>cc_last_four_digit</td>
            <td>No</td>
            <td>Only last four digit of card.</td>
        </tr>
        <tr>
            <td>cc_expiry_date</td>
            <td>No</td>
            <td>Expiry date of card. Format: mm/YY</td>
        </tr>
        <tr>
            <td>cc_type</td>
            <td>No</td>
            <td>Type of card. Possible values: VISA, MASTER_CARD, AMEX, DISCOVER</td>
        </tr>
        <tr>
            <td>billing_addr</td>
            <td>Yes</td>
            <td>Billing address of card holder</td>
        </tr>
        <tr>
            <td>billing_zip</td>
            <td>Yes</td>
            <td>Billing zip code of card holder</td>
        </tr>
        <tr>
            <td>billing_id</td>
            <td>No</td>
            <td>BillingId number from trust commerece. Can be optional if is_one_time=1</td>
        </tr>
        <tr>
            <td>is_default</td>
            <td>Yes</td>
            <td>This flag represents default payment options for user. 1 - Yes, 0 - No. Default: 0</td>
        </tr>
        <tr>
            <td>is_one_time</td>
            <td>Yes</td>
            <td>This flag represent one time use card only. 1 - Yes, 0 - No. Default: 0</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.add_cc', ['patient_id' => '|patient_id|']),
        'method' => 'post',
        'id' => 'add-patient-card-form',
        'form' => [
            'access_token' => ['text'],
            'cc_holder_name' => ['text'],
			'cc_last_four_digit' => ['text'],
			'cc_expiry_date' => ['text'],
			'cc_type' => ['text'],
			'billing_addr' => ['text'],
			'billing_zip' => ['text'],
			'billing_id' => ['text'],
			'is_default' => ['text'],
			'is_one_time' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='get-all-patient-cards'>Get All CC</h2>
    <blockquote>
        <p>In successful response you'll see list of responses as <a href="#get-patient-card">Get CC Details</a></p>
    </blockquote>

    <p>
        To get all patient credit cards, you need to send
        <code class="prettyprint">GET</code> with patient UUID. Deactivated cards and one time cards are not part of this list
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_all_cc', ['patient_id' => '|patient_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_all_cc', ['patient_id' => '|patient_id|']),
        'method' => 'get',
        'id' => 'get-all-patient-cards-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='get-patient-card'>Get CC Details</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "8eaa966b-efb1-46d4-bc44-4ecb0e274b74",
    "billing_addr": "Some Address",
    "billing_id": "51H4BA",
    "billing_zip": "92101",
    "cc_expiry_date": "12/22",
    "cc_holder_name": "John Dow",
    "cc_last_four_digit": "1234",
    "cc_type": "MASTER_CARD",
    "is_active": 1,
    "is_default": 0,
    "is_one_time": 0,
    "created_at": "2020-11-11T17:37:28.000000Z",
    "updated_at": "2020-11-11T17:37:28.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific credit card for patient, you need to send
        <code class="prettyprint">GET</code> request with patient and card UUID.
        Deactivated cards and one time cards not supported.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_cc', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_cc', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'get',
        'id' => 'get-patient-card-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )

    <h2 id='make-default-patient-card'>Make CC default option</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-patient-card">Get CC Details</a></p>
    </blockquote>

    <p>
        To change default credit card options for patient, you need to send
        <code class="prettyprint">POST</code> request with patient and card UUID.
        Deactivated cards and one time cards not supported.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_patient.make_cc_default', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.make_cc_default', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'post',
        'id' => 'make-default-patient-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )

    <h2 id='deactivate-patient-card'>Deactivate CC</h2>
    @include('docs.responses.success')

    <p>
        To deactivate patient credit card, you need to send
        <code class="prettyprint">POST</code> request with patient and card UUID.
        Deactivated cards and one time cards not supported.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_patient.deactivate_cc', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.deactivate_cc', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'post',
        'id' => 'deactivate-patient-card-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )