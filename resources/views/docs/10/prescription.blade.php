<div class="horizontal-line"></div>
<h1 id='prescription'>Prescription</h1>
    <h2 id='prescription-create'>Create Prescription</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-prescription">Get Specific Prescription</a></p>
    </blockquote>

    <p>
        To create new prescription, you need to send
        <code class="prettyprint">POST</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'create_prescription') }}</code></p>

    <h3 id="prescription-create-parameters">Query Parameters</h3>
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
            <td>1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>patient_id</td>
            <td>No</td>
            <td>Patient UUID. <strong>Required without patient_first_name and patient_last_name</strong></td>
        </tr>
        <tr>
            <td>patient_medvantx_id</td>
            <td>No</td>
            <td>Patient medvantx id. <strong>Required without patient_id. Use this field if no patient exists</strong></td>
        </tr>
        <tr>
            <td>patient_first_name</td>
            <td>No</td>
            <td>Patient first name. <strong>Required without patient_id. Use this field if no patient exists</strong></td>
        </tr>
        <tr>
            <td>patient_last_name</td>
            <td>No</td>
            <td>Patient last name. <strong>Required without patient_id. Use this field if no patient exists</strong></td>
        </tr>
        <tr>
            <td>patient_date_of_birth</td>
            <td>Yes</td>
            <td>Patient date of birth. <strong>Use this field if patient doesn't exists</strong></td>
        </tr>
        <tr>
            <td>patient_zip_code</td>
            <td>Yes</td>
            <td>Patient zip code. <strong>Use this field if patient doesn't exists</strong></td>
        </tr>
        <tr>
            <td>quantity_written</td>
            <td>Yes</td>
            <td>Quantity written</td>
        </tr>
        <tr>
            <td>quantity_remaining</td>
            <td>Yes</td>
            <td>Quantity remaining</td>
        </tr>
        <tr>
            <td>dose</td>
            <td>Yes</td>
            <td>Dose</td>
        </tr>
        <tr>
            <td>instructions</td>
            <td>Yes</td>
            <td>Instructions</td>
        </tr>
        <tr>
            <td>refills</td>
            <td>Yes</td>
            <td>Refills amount</td>
        </tr>
        <tr>
            <td>script_number</td>
            <td>Yes</td>
            <td>Script number</td>
        </tr>
        <tr>
            <td>date_expires</td>
            <td>Yes</td>
            <td>Date expires. Date format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>date_filled</td>
            <td>Yes</td>
            <td>Date filled. Date format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>date_refill_after</td>
            <td>Yes</td>
            <td>Date refill after. Date format: YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>doctor_npi</td>
            <td>Yes</td>
            <td>Doctor NPI</td>
        </tr>
        <tr>
            <td>ndc</td>
            <td>No</td>
            <td>Drug NDC</td>
        </tr>
        <tr>
            <td>available_to_refill</td>
            <td>Yes</td>
            <td>1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>days_supply</td>
            <td>Yes</td>
            <td>Days supply amount</td>
        </tr>
        <tr>
            <td>medvantx_id</td>
            <td>Yes</td>
            <td>Medvantx prescription Id</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'create_prescription'),
        'method' => 'post',
        'id' => 'prescription-create-form',
        'form' => [
            'access_token' => ['text'],
            'active' => ['text'],
            'patient_id' => ['text'],
            'patient_medvantx_id' => ['text'],
            'patient_first_name' => ['text'],
            'patient_last_name' => ['text'],
            'patient_date_of_birth' => ['text'],
            'patient_zip_code' => ['text'],
            'quantity_written' => ['text'],
            'quantity_remaining' => ['text'],
            'dose' => ['text'],
            'instructions' => ['text'],
            'refills' => ['text'],
            'script_number' => ['text'],
            'date_expires' => ['text'],
            'date_filled' => ['text'],
            'date_refill_after' => ['text'],
            'doctor_npi' => ['text'],
            'ndc' => ['text'],
            'available_to_refill' => ['text'],
            'days_supply' => ['text'],
            'medvantx_id' => ['text'],
        ],
        ]
    )

    <h2 id='get-patient-prescriptions'>Get Patient Prescriptions</h2>
    <blockquote>
        <p>In successful response you'll see list of same responses as <a href="#get-prescription">Get Specific Prescription</a></p>
    </blockquote>

    <p>
        To get all patient prescriptions, you need to send
        <code class="prettyprint">GET</code> request with patient UUID.
        Optionally you can use product ids filter.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.prescriptions_by_patient', ['patient_id' => '|patient_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.prescriptions_by_patient', ['patient_id' => '|patient_id|']),
        'method' => 'get',
        'id' => 'get-patient-prescriptions-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='get-prescription'>Get Specific Prescription</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "52024cd5-423e-4bdc-894e-7c53b74fad25",
    "active": 1,
    "patient_id": "004df668-b4c7-41c9-b6ca-94ab20bb2799",
    "product_id": "1719b935-5cc9-42bf-bdb6-7089b62e90d8",
    "quantity_written": 5,
    "quantity_remaining": 5,
    "dose": "0.5mg",
    "instructions": "test",
    "refills": 4,
    "script_number": null,
    "date_expires": "2022-10-10",
    "date_filled": null,
    "date_refill_after": null,
    "doctor_npi": "test",
    "ndc": "asdasd",
    "available_to_refill": 0,
    "days_supply": 3,
    "medvantx_id": null,
    "renew_enabled":0
    "created_at": "2021-06-28T19:36:39.000000Z",
    "updated_at": "2021-06-28T19:36:39.000000Z",
    "order_ids": [
      57,
      58
    ]
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific prescription, you need to send
        <code class="prettyprint">GET</code> request with patient and prescription UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_prescription', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_prescription', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'get',
        'id' => 'get-prescription-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )

    <h2 id='prescription-trigger-event'>Trigger Event</h2>
    @include('docs.responses.success')

    <p>
        To trigger prescription event, you need to send
        <code class="prettyprint">POST</code> with Prescription UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_prescription_trigger_event', ['id' => '|id|']) }}</code></p>

    <h3 id="prescription-trigger-event-parameters">Query Parameters</h3>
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
            <td>event</td>
            <td>No</td>
            <td>
                Event trigger.
                <ul>
                    <li>renewal</li>
                    <li>refill</li>
                </ul>
            </td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_prescription_trigger_event', ['id' => '|id|']),
        'method' => 'post',
        'id' => 'prescription-trigger-event-form',
        'form' => [
            'access_token' => ['text'],
            'event' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )
