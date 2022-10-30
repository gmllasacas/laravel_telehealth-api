<div class="horizontal-line"></div>
<h1 id='drug'>Drug</h1>
    <h2 id='drug-create'>Create Drug</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-drug">Get Specific Drug</a></p>
    </blockquote>

    <p>
        To create new drug, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_drug.create') }}</code></p>

    <h3 id="drug-create-parameters">Query Parameters</h3>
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
            <td>active_ingredient</td>
            <td>Yes</td>
            <td>Active ingredient.</td>
        </tr>
        <tr>
            <td>brand_name</td>
            <td>Yes</td>
            <td>Brand Name</td>
        </tr>
        <tr>
            <td>description</td>
            <td>Yes</td>
            <td>Description</td>
        </tr>
        <tr>
            <td>gcn</td>
            <td>Yes</td>
            <td>GCN</td>
        </tr>
        <tr>
            <td>group_id</td>
            <td>Yes</td>
            <td>Group id</td>
        </tr>
        <tr>
            <td>image_url</td>
            <td>Yes</td>
            <td>Image URL</td>
        </tr>
        <tr>
            <td>is_active</td>
            <td>Yes</td>
            <td>Is active. 1 - Yes, 0 - No</td>
        </tr>
        <tr>
            <td>labeler_name</td>
            <td>Yes</td>
            <td>Labeler name</td>
        </tr>
        <tr>
            <td>name</td>
            <td>No</td>
            <td>Name</td>
        </tr>
        <tr>
            <td>ndc</td>
            <td>No</td>
            <td>NDC</td>
        </tr>
        <tr>
            <td>pack_form</td>
            <td>Yes</td>
            <td>Pack form</td>
        </tr>
        <tr>
            <td>pack_size</td>
            <td>Yes</td>
            <td>Pack size</td>
        </tr>
        <tr>
            <td>quantity</td>
            <td>Yes</td>
            <td>Quantity</td>
        </tr>
        <tr>
            <td>quantity</td>
            <td>Yes</td>
            <td>Quantity</td>
        </tr>
        <tr>
            <td>route</td>
            <td>Yes</td>
            <td>Route</td>
        </tr>
        <tr>
            <td>strength</td>
            <td>Yes</td>
            <td>Strength</td>
        </tr>
        <tr>
            <td>type</td>
            <td>Yes</td>
            <td>Type</td>
        </tr>
        <tr>
            <td>medication_type</td>
            <td>No</td>
            <td>Medication type</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_drug.create'),
        'method' => 'post',
        'id' => 'drug-create-form',
        'form' => [
            'access_token' => ['text'],
            'active_ingredient' => ['text'],
            'brand_name' => ['text'],
            'description' => ['text'],
            'gcn' => ['text'],
            'group_id' => ['text'],
            'image_url' => ['text'],
            'is_active' => ['text'],
            'labeler_name' => ['text'],
            'name' => ['text'],
            'ndc' => ['text'],
            'pack_form' => ['text'],
            'pack_size' => ['text'],
            'quantity' => ['text'],
            'route' => ['text'],
            'strength' => ['text'],
            'type' => ['text'],
            'medication_type' => ['text'],
        ]]
    )

    <h2 id='drug-update'>Update Drug</h2>
    <blockquote>
        <p>In successful response you'll see same response as <a href="#get-drug">Get Specific Drug</a></p>
    </blockquote>

    <p>
        To update drug, you need to send
        <code class="prettyprint">PUT</code> request with drug UUID.
    </p>
    <p><code class="prettyprint">PUT {{ route("v{$version}".'api_drug.update', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_drug.update', ['id' => '|id|']),
        'method' => 'put',
        'id' => 'drug-update-form',
        'form' => [
            'access_token' => ['text'],
            'active_ingredient' => ['text'],
            'brand_name' => ['text'],
            'description' => ['text'],
            'gcn' => ['text'],
            'group_id' => ['text'],
            'image_url' => ['text'],
            'is_active' => ['text'],
            'labeler_name' => ['text'],
            'name' => ['text'],
            'ndc' => ['text'],
            'pack_form' => ['text'],
            'pack_size' => ['text'],
            'quantity' => ['text'],
            'route' => ['text'],
            'strength' => ['text'],
            'type' => ['text'],
            'medication_type' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='all-drugs'>Get All Drugs</h2>
    <blockquote>
        <p>In successful response you'll get list of items same as <a href="#get-drug">Get Specific Drug</a></p>
    </blockquote>

    <p>
        To get all Drugs, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_drug.get_all') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_drug.get_all'),
        'method' => 'get',
        'id' => 'all-drugs-form',
        'form' => [
            'access_token' => ['text'],
        ]]
    )

    <h2 id='get-drug'>Get Specific Drug</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": "09e53b0d-e6ef-4474-8663-99cf12b9485e",
    "tenant_id": "14980848-3b32-4e6f-ae6d-9c4893ebb8d0",
    "name": "ALTRENO",
    "display_name": "ALTRENO",
    "labeler_name": "ALTRENO 0.05% LOTION",
    "description": "ALTRENO 0.05% LOTION",
    "custom_pack_size": "1",
    "custom_strength": "1",
    "days_supply_info": [
      {
        "days_supply": 0,
        "price": 0
      }
    ],
    "drug_ids": [
      "727cc6d4-e1de-4d6c-b927-c2ed6d0caa2b"
    ],
    "instructions": "",
    "last_updated_by_tenant": "",
    "last_updated_by_tenant_at": null,
    "prescription_information": "Take this before waking up and after sleeping",
    "price": "0.00",
    "type": "SINGLE",
    "medication_type": "OTC",
    "checkout_url": null,
    "created_at": "2020-12-16T08:37:31.000000Z",
    "updated_at": "2021-05-07T07:09:28.000000Z",
    "drugs": ["{List of Drugs objects}"],
    "link_to_sites": [
      {
        "id": "03025eca-7e9a-48cd-b13d-94d672038f87",
        "name": "testdevqa"
      }
    ],
    "is_linked_to_sites": 1
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get specific Drug, you need to send
        <code class="prettyprint">GET</code> request with drug UUID.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_drug.get', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_drug.get', ['id' => '|id|']),
        'method' => 'get',
        'id' => 'get-drug-form',
        'form' => [
        ],
        'add_url_parameters' => ['id']]
    )

    <h2 id='delete-drug'>Delete Drug</h2>
    @include('docs.responses.success')

    <p>
        To delete Drug, you need to send
        <code class="prettyprint">DELETE</code> request with drug UUID.
    </p>
    <p><code class="prettyprint">DELETE {{ route("v{$version}".'api_drug.delete', ['id' => '|id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_drug.delete', ['id' => '|id|']),
        'method' => 'delete',
        'id' => 'delete-drug-form',
        'form' => [
            'access_token' => ['text'],
        ],
        'add_url_parameters' => ['id']]
    )
