<div class="horizontal-line"></div>
<h1 id='metric-transfers'>Metric - Transfers</h1>

    <h2 id='metric-transfers-total'>Total</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 17,
        "start_date": "2021-08-30",
        "end_date": "2021-09-09"
    },
    "status": 200
}
        </code>
    </pre>

    <p>
        To get the metric, you need to send
        <code class="prettyprint">GET</code> request with optional dates.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_total') }}</code></p>

    <h3 id="metric-transfers-total-parameters">Query Parameters</h3>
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
            <td>start_date</td>
            <td>Yes</td>
            <td>Date with format YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>end_date</td>
            <td>Yes</td>
            <td>Date with format YYYY-MM-DD</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_total'),
        'method' => 'get',
        'id' => 'metric-transfers-total-form',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-total-last-week'>Total Last Week</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 4,
        "start_date": "2021-09-07",
        "end_date": ""
    },
    "status": 200
}
        </code>
    </pre>

    <p>
        To get the metric, you need to send
        <code class="prettyprint">GET</code> request.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_total_last_week') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_total_last_week'),
        'method' => 'get',
        'id' => 'metric-transfers-total-last-week-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-total-last-month'>Total Last Month</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 401,
        "start_date": "2021-08-14",
        "end_date": ""
    },
    "status": 200
}
        </code>
    </pre>

    <p>
        To get the metric, you need to send
        <code class="prettyprint">GET</code> request.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_total_last_month') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_total_last_month'),
        'method' => 'get',
        'id' => 'metric-transfers-total-last-month-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-total-last-quarterly'>Total Last Quarterly</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 401,
        "start_date": "2021-06-14",
        "end_date": ""
    },
    "status": 200
}
        </code>
    </pre>

    <p>
        To get the metric, you need to send
        <code class="prettyprint">GET</code> request.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_total_last_quarterly') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_total_last_quarterly'),
        'method' => 'get',
        'id' => 'metric-transfers-total-last-quarterly-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])
