<h1 id='limbo-list'>Limbo List (Core API)</h1>
	<h2 id='search-limbo-list'>Search Limbo List</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>
    
    <h3 id="search-limbo-list-parameters">Query Parameters</h3>
    <table>
        <thead>
            <tr>
                <td>Parameter</td>
                <td>Description</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>type</td>
                <td>Type</td>
            </tr>
            <tr>
                <td>pageNo</td>
                <td>Page Number</td>
            </tr>
            <tr>
                <td>pageSize</td>
                <td>Page Size</td>
            </tr>
            <tr>
                <td>firstName</td>
                <td>First Name</td>
            </tr>
            <tr>
                <td>lastName</td>
                <td>Last Name</td>
            </tr>
            <tr>
                <td>zipCode</td>
                <td>Zip Code</td>
            </tr>
            <tr>
                <td>dateOfBirth</td>
                <td>Date of Birth</td>
            </tr>
        </tbody>
    </table>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'search-limbo-list-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/limbolist/query']],
            'token' => ['text'],
        	'type' => ['text'],
        	'pageNo' => ['text'],
        	'pageSize' => ['text'],
        	'firstName' => ['text'],
        	'lastName' => ['text'],
        	'zipCode' => ['text'],
        	'dateOfBirth' => ['text'],
    	],
    ))

    <h2 id='add-patient-to-limbo-list'>Add Patient to Limbo List</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {patient_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'add-patient-to-limbo-list-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/api/v1.0/patient/{patient_id}/limbo']],
            'token' => ['text'],
        ],
    ))

    <h2 id='link-profile-by-patient'>Link Profile by Patient</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {patient_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>

    <h3 id="link-profile-by-patient-parameters">Query Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>firstName</td>
            <td>First Name</td>
        </tr>
        <tr>
            <td>lastName</td>
            <td>Last Name</td>
        </tr>
        <tr>
            <td>dateOfBirth</td>
            <td>Date of Birth</td>
        </tr>
        <tr>
            <td>zipCode</td>
            <td>Zip Code</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'link-profile-by-patient-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/api/v1.0/patient/{patient_id}/linktobackendprofile']],
            'token' => ['text'],
            'firstName' => ['text'],
            'lastName' => ['text'],
            'dateOfBirth' => ['text'],
            'zipCode' => ['text'],
        ],
    ))

    <h2 id='link-profile-by-support'>Link Profile by Support</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>

    <h3 id="link-profile-by-support-parameters">Query Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>patientId</td>
            <td>Patient Id</td>
        </tr>
        <tr>
            <td>patientPointer</td>
            <td>Patient Pointer</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'link-profile-by-support-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v1.0/limbolist/link']],
            'token' => ['text'],
            'patientId' => ['text'],
            'patientPointer' => ['text'],
        ],
    ))
