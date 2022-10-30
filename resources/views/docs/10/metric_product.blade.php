<div class="horizontal-line"></div>
<h1 id='metric-products'>Metric - Products</h1>

    <h2 id='metric-products-total'>Total Sold</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 6,
        "product_id": "74a1f1fb-f7cf-4908-a706-d5aba31f749f",
        "start_date": "2021-09-01",
        "end_date": "2021-09-03"
    },
    "status": 200
}
        </code>
    </pre>

    <p>
        To get the metric, you need to send
        <code class="prettyprint">GET</code> request with optional dates.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_products_sold_total') }}</code></p>

    <h3 id="metric-products-total-parameters">Query Parameters</h3>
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
            <td>product_id</td>
            <td>Yes</td>
            <td>Id of a specific product</td>
        </tr>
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
        'action' => route("v{$version}".'api_metrics_products_sold_total'),
        'method' => 'get',
        'id' => 'metric-products-total-form',
        'form' => [
            'access_token' => ['text'],
            'product_id' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
    ])

    <h2 id='metric-products-total-last-week'>Total Sold Last Week</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 24,
        "product_id": "",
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_products_sold_total_last_week') }}</code></p>

    <h3 id="metric-products-total-last-week-parameters">Query Parameters</h3>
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
            <td>product_id</td>
            <td>Yes</td>
            <td>Id of a specific product</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_products_sold_total_last_week'),
        'method' => 'get',
        'id' => 'metric-products-total-last-week-form',
        'form' => [
            'access_token' => ['text'],
            'product_id' => ['text'],
        ],
    ])

    <h2 id='metric-products-total-last-month'>Total Sold Last Month</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 967,
        "product_id": "",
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_products_sold_total_last_month') }}</code></p>

    <h3 id="metric-products-total-last-month-parameters">Query Parameters</h3>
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
            <td>product_id</td>
            <td>Yes</td>
            <td>Id of a specific product</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_products_sold_total_last_month'),
        'method' => 'get',
        'id' => 'metric-products-total-last-month-form',
        'form' => [
            'access_token' => ['text'],
            'product_id' => ['text'],
        ],
    ])

    <h2 id='metric-products-total-last-quarterly'>Total Sold Last Quarterly</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 218,
        "product_id": "74a1f1fb-f7cf-4908-a706-d5aba31f749f",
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_products_sold_total_last_quarterly') }}</code></p>

    <h3 id="metric-products-total-last-quarterly-parameters">Query Parameters</h3>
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
            <td>product_id</td>
            <td>Yes</td>
            <td>Id of a specific product</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_products_sold_total_last_quarterly'),
        'method' => 'get',
        'id' => 'metric-products-total-last-quarterly-form',
        'form' => [
            'access_token' => ['text'],
            'product_id' => ['text'],
        ],
    ])
