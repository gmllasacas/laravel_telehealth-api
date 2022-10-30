<div class="horizontal-line"></div>
<h1 id='patient-medicalconditions'>Patient - Medical Condition Mapping</h1>
    <h2 id='get-patient-medicalconditions'>Get all Medical Conditions of Patient</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": [
    {
      "patient_id": "fbabe0c2-75a3-4a4e-be99-140b1bd8460e",
      "medical_condition_id": "0dd9f188-f8ab-45a3-aa34-aa820cdd47c6",
      "name": "DIABETES"
    }
  ],
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all linked medical conditions of patient, you need to send
        <code class="prettyprint">GET</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_linked_medicalconditions', ['patient_id' => '|patient_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_linked_medicalconditions', ['patient_id' => '|patient_id|']),
        'method' => 'get',
        'id' => 'get-patient-medicalconditions-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='link-patient-medicalcondition'>Link Medical Condition to Patient</h2>
    <blockquote>
        <p>In successful response you'll see same response as item of <a href="#get-patient-medicalconditions">Get all Medical Conditions of Patient</a></p>
    </blockquote>

    <p>
        To map Medical Condition to Patient, you need to send
        <code class="prettyprint">POST</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_patient.link_medicalcondition', ['patient_id' => '|patient_id|']) }}</code></p>

    <h3 id="link-patient-medicalcondition-parameters">Query Parameters</h3>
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
            <td>medical_condition_id</td>
            <td>No</td>
            <td>Medical Condition UUID</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.link_medicalcondition', ['patient_id' => '|patient_id|']),
        'method' => 'post',
        'id' => 'link-patient-medicalcondition-form',
        'form' => [
            'access_token' => ['text'],
            'medical_condition_id' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='delink-patient-medicalcondition'>Delink Medical Condition from patient</h2>
    @include('docs.responses.success')

    <p>
        To delete Medical Condition from Patient Mapping, you need to send
        <code class="prettyprint">DELETE</code> request with patient and medical condition UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_patient.delink_medicalcondition', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.delink_medicalcondition', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'delete',
        'id' => 'delink-patient-medicalcondition-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )