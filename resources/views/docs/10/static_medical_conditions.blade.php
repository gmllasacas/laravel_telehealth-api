<div class="horizontal-line"></div>
<h1 id='static-medicalconditions'>Static Medical Condition </h1>
    <h2 id='all-static-medicalconditions'>Get all Medical Conditions</h2>
    <blockquote>
        <p>In successful response you'll get list of items same as <a href="#get-static-medicalcondition">Get specific Medical Condition</a></p>
    </blockquote>

    <p>
        To get all Static Medical Conditions, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_medicalconditions.get_all') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_medicalconditions.get_all'),
        'method' => 'get',
        'id' => 'all-static-medicalconditions-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='get-static-medicalcondition'>Get specific Medical Condition</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "1415f639-14bf-440a-ae5b-552ed74f465f",
    "name": "Acid Reflux",
    "description": "Acid Reflux",
    "created_at": "2020-11-04T17:47:49.000000Z",
    "updated_at": "2020-11-04T17:47:49.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get Medical Condition details, you need to send
        <code class="prettyprint">GET</code> request with UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_medicalconditions.get', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_medicalconditions.get', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-static-medicalcondition-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='static-medicalcondition-add'>Create static Medical Condition</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-static-medicalcondition">Get specific Medical Condition</a></p>
    </blockquote>

    <p>
        To create new Medical Condition, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_medicalconditions.add') }}</code></p>

    <h3 id="static-medicalcondition-parameters">Query Parameters</h3>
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
            <td>Medical Condition name</td>
        </tr>
        <tr>
            <td>description</td>
            <td>No</td>
            <td>Medical Condition description</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_medicalconditions.add'),
        'method' => 'post',
        'id' => 'static-medicalcondition-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
			'description' => ['text'],
        ]]
    )

    <h2 id='delete-medicalcondition-allergy'>Delete specific Medical Condition</h2>
    @include('docs.responses.success')

    <p>
        To delete Medical Condition, you need to send
        <code class="prettyprint">DELETE</code> request with UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_medicalconditions.delete', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_medicalconditions.delete', ['id' => '|id|']),
        'method' => 'delete',
        'id' => 'delete-static-medicalcondition-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )