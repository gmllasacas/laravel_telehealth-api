<div class="horizontal-line"></div>
<h1 id='metric-transfers-closed'>Metric - Transfers Closed</h1>

    <h2 id='metric-transfers-closed-with-product-purchase-total'>Total With A Product Purchase</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 5,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_closed_total_with_a_product_purchase') }}</code></p>

    <h3 id="metric-transfers-closed-with-product-purchase-total-parameters">Query Parameters</h3>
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
        'action' => route("v{$version}".'api_metrics_transfers_closed_total_with_a_product_purchase'),
        'method' => 'get',
        'id' => 'metric-transfers-closed-with-product-purchase-total-form',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-closed-with-product-purchase-total-last-week'>Total With A Product Purchase Last Week</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 1,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_closed_total_with_a_product_purchase_last_week') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_closed_total_with_a_product_purchase_last_week'),
        'method' => 'get',
        'id' => 'metric-transfers-closed-with-product-purchase-total-last-week-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-closed-with-product-purchase-total-last-month'>Total With A Product Purchase Last Month</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 293,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_closed_total_with_a_product_purchase_last_month') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_closed_total_with_a_product_purchase_last_month'),
        'method' => 'get',
        'id' => 'metric-transfers-closed-with-product-purchase-total-last-month-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-closed-with-product-purchase-total-last-quarterly'>Total With A Product Purchase Last Quarterly</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 293,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_closed_total_with_a_product_purchase_last_quarterly') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_closed_total_with_a_product_purchase_last_quarterly'),
        'method' => 'get',
        'id' => 'metric-transfers-closed-with-product-purchase-total-last-quarterly-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-closed-without-product-purchase-total'>Total Without A Product Purchase</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 6,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_closed_total_without_a_product_purchase') }}</code></p>

    <h3 id="metric-transfers-closed-without-product-purchase-total-parameters">Query Parameters</h3>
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
        'action' => route("v{$version}".'api_metrics_transfers_closed_total_without_a_product_purchase'),
        'method' => 'get',
        'id' => 'metric-transfers-closed-without-product-purchase-total-form',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-closed-without-product-purchase-total-last-week'>Total Without A Product Purchase Last Week</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 1,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_closed_total_without_a_product_purchase_last_week') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_closed_total_without_a_product_purchase_last_week'),
        'method' => 'get',
        'id' => 'metric-transfers-closed-without-product-purchase-total-last-week-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-closed-without-product-purchase-total-last-month'>Total Without A Product Purchase Last Month</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 12,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_closed_total_without_a_product_purchase_last_month') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_closed_total_without_a_product_purchase_last_month'),
        'method' => 'get',
        'id' => 'metric-transfers-closed-without-product-purchase-total-last-month-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-transfers-closed-without-product-purchase-total-last-quarterly'>Total Without A Product Purchase Last Quarterly</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 12,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_transfers_closed_total_without_a_product_purchase_last_quarterly') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_transfers_closed_total_without_a_product_purchase_last_quarterly'),
        'method' => 'get',
        'id' => 'metric-transfers-closed-without-product-purchase-total-last-quarterly-form',
        'form' => [
            'access_token' => ['text'],
        ],
    ])
