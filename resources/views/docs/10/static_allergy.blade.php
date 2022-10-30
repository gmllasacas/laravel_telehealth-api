<div class="horizontal-line"></div>
<h1 id='static-allergy'>Static Allergy</h1>
    <h2 id='all-static-allergies'>Get all static allergies</h2>
    <blockquote>
        <p>In successful response you'll get list of items same as <a href="#get-static-allergy">Get specific allergy</a></p>
    </blockquote>

    <p>
        To get all Static Allergies, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_allergy.get_all') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_allergy.get_all'),
        'method' => 'get',
        'id' => 'all-static-allergies-form',
        'form' => [
            'access_token' => ['text'],
        ],
        ]
    )

    <h2 id='static-allergy-add'>Create Static allergy</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-static-allergy">Get specific allergy</a></p>
    </blockquote>

    <p>
        To create new Static Allergy, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_allergy.add') }}</code></p>

    <h3 id="static-allergy-parameters">Query Parameters</h3>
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
            <td>Allergy name</td>
        </tr>
        <tr>
            <td>description</td>
            <td>No</td>
            <td>Allergy description</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_allergy.add'),
        'method' => 'post',
        'id' => 'static-allergy-form',
        'form' => [
            'access_token' => ['text'],
            'name' => ['text'],
			'description' => ['text'],
        ]]
    )

    <h2 id='get-static-allergy'>Get specific allergy</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "ca356eab-e29f-40bf-8fc8-913347d47362",
    "name": "Penut",
    "description": "Penut",
    "created_at": "2020-11-03T09:54:45.000000Z",
    "updated_at": "2020-11-03T09:54:45.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get Allergy details, you need to send
        <code class="prettyprint">GET</code> request with UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_allergy.get', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_allergy.get', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-static-allergy-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='delete-static-allergy'>Delete specific allergy</h2>
    @include('docs.responses.success')

    <p>
        To delete Specific allergy, you need to send
        <code class="prettyprint">DELETE</code> request with UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_allergy.delete', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_allergy.delete', ['id' => '|id|']),
        'method' => 'delete',
        'id' => 'delete-static-allergy-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )