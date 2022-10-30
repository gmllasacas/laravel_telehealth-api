<div class="horizontal-line"></div>
    <h1 id='insight'>Insight Summary</h1>
    <h2 id='insight-patientsummary'>Get Patient Summary</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "tenant_id": "14980848-3b32-4e6f-ae6d-9c4893ebb8d0",
    "patient_count": 2,
    "start_date": "2020-01-01",
    "end_date": "2022-01-02"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get Patient Summary, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID and dates.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_tenant_patientsummary', ['tenant_id' => '|tenant_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_tenant_patientsummary', ['tenant_id' => '|tenant_id|']),
        'method' => 'get',
        'id' => 'insight-patientsummary-form',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='insight-prescriptionsummary'>Get Prescription Summary</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "tenant_id": "14980848-3b32-4e6f-ae6d-9c4893ebb8d0",
    "total_rx_count": 4,
    "new_rx_count": 4,
    "renew_rx_count": 0,
    "start_date": "2020-01-01",
    "end_date": "2022-01-02"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get Prescription Summary, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID and dates.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_tenant_prescriptionsummary', ['tenant_id' => '|tenant_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_tenant_prescriptionsummary', ['tenant_id' => '|tenant_id|']),
        'method' => 'get',
        'id' => 'insight-prescriptionsummary-form',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='insight-ordersummary'>Get Order Summary</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "tenant_id": "14980848-3b32-4e6f-ae6d-9c4893ebb8d0",
    "total_orders": 2,
    "refill_order_count": 0,
    "new_order_count": 0,
    "start_date": "2020-01-01",
    "end_date": "2022-01-02"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get Order Summary, you need to send
        <code class="prettyprint">GET</code> request with tenant UUID and dates.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_tenant.get_tenant_ordersummary', ['tenant_id' => '|tenant_id|']) }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.get_tenant_ordersummary', ['tenant_id' => '|tenant_id|']),
        'method' => 'get',
        'id' => 'insight-ordersummary-form',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
        'add_url_parameters' => ['tenant_id']]
    )