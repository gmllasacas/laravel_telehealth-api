<h1 id='drug-v2-core'>Drug - V2.0 (Core API)</h1>
	<h2 id='create-drug-v2-core'>Create Drug</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "id": "257c76a5-ae8d-46db-8887-288822f9743b",
  "ndc": "6254120119",
  "name": "QSYMIAX",
  "description": "QSYMIA 110 MG TABLET",
  "brandName": "QSYMIAX",
  "activeIngredient": "PULVULE",
  "strength": "0.5mg/g",
  "quantity": "1",
  "packForm": "Tablets",
  "packSize": "110",
  "dateCreated": 1605631703649,
  "dateModified": 1605631703649,
  "isActive": true,
  "labelerName": "QSYMIA 110 MG TABLET",
  "groupID": 10034,
  "gcn": "12234345",
  "route": "TOPICAL",
  "type": "Regular",
  "medicationType": "OTC"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>
    
    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'create-drug-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/drug']],
            'token' => ['text'],
            'ndc' => ['text'],
            'name' => ['text'],
            'description' => ['text'],
            'brandName' => ['text'],
            'activeIngredient' => ['text'],
            'strength' => ['text'],
            'quantity' => ['text'],
            'packForm' => ['text'],
            'packSize' => ['text'],
            'labelerName' => ['text'],
            'groupID' => ['text'],
            'gcn' => ['text'],
            'route' => ['text'],
            'type' => ['text'],
            'medicationType' => ['text'],
    	],
    ))

    <h2 id='get-all-drugs-v2-core'>Get All Drugs</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
[
  {
    "id": "257c76a5-ae8d-46db-8887-288822f9743b",
    "ndc": "6254120119",
    "name": "QSYMIAX",
    "description": "QSYMIA 110 MG TABLET ",
    "brandName": "QSYMIAX MAX",
    "imageUrl": null,
    "activeIngredient": "PULVULE",
    "strength": "1.5mg/g",
    "quantity": "2",
    "packForm": "Tablets",
    "packSize": "150",
    "dateCreated": 1605631703649,
    "dateModified": 1605631998397,
    "isActive": true,
    "labelerName": "QSYMIA 210 MG TABLET",
    "groupID": null,
    "gcn": "12234345",
    "route": "TOPICAL",
    "type": "Regular",
    "medicationType": "RX"
  }
]
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-all-drugs-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/drugs']],
            'token' => ['text'],
        ],
    ))

    <h2 id='get-drug-v2-core'>Get Drug</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "id": "257c76a5-ae8d-46db-8887-288822f9743b",
  "ndc": "6254120119",
  "name": "QSYMIAX",
  "description": "QSYMIA 110 MG TABLET ",
  "brandName": "QSYMIAX MAX",
  "imageUrl": null,
  "activeIngredient": "PULVULE",
  "strength": "1.5mg/g",
  "quantity": "2",
  "packForm": "Tablets",
  "packSize": "150",
  "dateCreated": 1605631703649,
  "dateModified": 1605631998397,
  "isActive": true,
  "labelerName": "QSYMIA 210 MG TABLET",
  "groupID": null,
  "gcn": "12234345",
  "route": "TOPICAL",
  "type": "Regular",
  "medicationType": "RX"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {drug_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-drug-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/drug/{drug_id}']],
            'token' => ['text'],
        ],
    ))

    <h2 id='get-drug-v2-noauth-core'>Get Drug - No Auth</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "id": "257c76a5-ae8d-46db-8887-288822f9743b",
  "ndc": "6254120119",
  "name": "QSYMIAX",
  "description": "QSYMIA 110 MG TABLET ",
  "brandName": "QSYMIAX MAX",
  "imageUrl": null,
  "activeIngredient": "PULVULE",
  "strength": "1.5mg/g",
  "quantity": "2",
  "packForm": "Tablets",
  "packSize": "150",
  "dateCreated": 1605631703649,
  "dateModified": 1605631998397,
  "isActive": true,
  "labelerName": "QSYMIA 210 MG TABLET",
  "groupID": null,
  "gcn": "12234345",
  "route": "TOPICAL",
  "type": "Regular",
  "medicationType": "RX"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {drug_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">GET {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'get',
        'id' => 'get-drug-v2-noauth-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/drug/{drug_id}']],
        ],
    ))


    <h2 id='delete-drug-v2-core'>Delete Drug</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {drug_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">DEL {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'del',
        'id' => 'delete-drug-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/drug/{drug_id}']],
        ],
    ))

    <h2 id='update-drug-v2-core'>Update Drug</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "id": "257c76a5-ae8d-46db-8887-288822f9743b",
  "ndc": "6254120119",
  "name": "QSYMIAX",
  "description": "QSYMIA 110 MG TABLET",
  "brandName": "QSYMIAX",
  "activeIngredient": "PULVULE",
  "strength": "0.5mg/g",
  "quantity": "1",
  "packForm": "Tablets",
  "packSize": "110",
  "dateCreated": 1605631703649,
  "dateModified": 1605631703649,
  "isActive": true,
  "labelerName": "QSYMIA 110 MG TABLET",
  "groupID": 10034,
  "gcn": "12234345",
  "route": "TOPICAL",
  "type": "Regular",
  "medicationType": "OTC"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
        Replace {drug_id} in <strong>endpoint</strong> textarea.
    </p>
    <p><code class="prettyprint">PUT {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'put',
        'id' => 'update-drug-v2-core-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/iapi/v2.0/drug/{drug_id}']],
            'token' => ['text'],
            'ndc' => ['text'],
            'name' => ['text'],
            'description' => ['text'],
            'brandName' => ['text'],
            'activeIngredient' => ['text'],
            'strength' => ['text'],
            'quantity' => ['text'],
            'packForm' => ['text'],
            'packSize' => ['text'],
            'labelerName' => ['text'],
            'groupID' => ['text'],
            'gcn' => ['text'],
            'route' => ['text'],
            'type' => ['text'],
            'medicationType' => ['text'],
        ],
    ))