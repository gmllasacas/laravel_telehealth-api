<div class="horizontal-line"></div>
<h1 id='patient-allergy'>Patient - Allergy Mapping</h1>
    <h2 id='get-patient-allergies'>Get linked Allergies of Patient</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": [
    {
      "patient_id": "fbabe0c2-75a3-4a4e-be99-140b1bd8460e",
      "allergy_id": "fc8340d3-ede1-4d35-9ac3-99865e075735",
      "name": "CODEINE"
    }
  ],
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all linked allergies of patient, you need to send
        <code class="prettyprint">GET</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_patient.get_linked_allergies', ['patient_id' => '|patient_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.get_linked_allergies', ['patient_id' => '|patient_id|']),
        'method' => 'get',
        'id' => 'get-patient-allergies-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='link-patient-allergy'>Link Allergy to Patient</h2>
    <blockquote>
        <p>In successful response you'll see same response as item of <a href="#get-patient-allergies">Get linked Allergies of Patient</a></p>
    </blockquote>

    <p>
        To map Allergy to Patient, you need to send
        <code class="prettyprint">POST</code> request with patient UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_patient.link_allergy', ['patient_id' => '|patient_id|']) }}</code></p>

    <h3 id="link-patient-allergy-parameters">Query Parameters</h3>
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
            <td>allergy_id</td>
            <td>No</td>
            <td>Allergy UUID</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.link_allergy', ['patient_id' => '|patient_id|']),
        'method' => 'post',
        'id' => 'link-patient-allergy-form',
        'form' => [
            'access_token' => ['text'],
            'allergy_id' => ['text'],
        ],
        'add_url_parameters' => ['patient_id']]
    )

    <h2 id='delink-patient-allergy'>Delink allergy from patient</h2>
    @include('docs.responses.success')

    <p>
        To delete Allergy from Patient Mapping, you need to send
        <code class="prettyprint">DELETE</code> request with patient and allergy UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_patient.delink_allergy', ['patient_id' => '|patient_id|', 'id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_patient.delink_allergy', ['patient_id' => '|patient_id|', 'id' => '|id|']),
        'method' => 'delete',
        'id' => 'delink-patient-allergy-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['patient_id', 'id']]
    )