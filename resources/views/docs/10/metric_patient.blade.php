<div class="horizontal-line"></div>
<h1 id='metric'>Metric - Patients</h1>

    <h2 id='metric-patient-total'>Total</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 2266,
        "start_date": "2020-09-09",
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_patients_total') }}</code></p>

    <h3 id="metric-upload-parameters">Query Parameters</h3>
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
        'action' => route("v{$version}".'api_metrics_patients_total'),
        'method' => 'get',
        'id' => 'metric-patients-total',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
    ])

    <h2 id='metric-patient-total-last-week'>Total Last Week</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 39,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_patients_total_last_week') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_patients_total_last_week'),
        'method' => 'get',
        'id' => 'metric-patients-total-last-week',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-patient-total-last-month'>Total Last Month</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 2261,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_patients_total_last_month') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_patients_total_last_month'),
        'method' => 'get',
        'id' => 'metric-patients-total-last-month',
        'form' => [
            'access_token' => ['text'],
        ],
    ])

    <h2 id='metric-patient-total-by-product-purchased'>Total By Product Purchased</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "count": 57,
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_patients_total_by_product_purchased') }}</code></p>

    <h3 id="metric-upload-parameters">Query Parameters</h3>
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
        'action' => route("v{$version}".'api_metrics_patients_total_by_product_purchased'),
        'method' => 'get',
        'id' => 'metric-patients-total-by-product-purchased',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
    ])

    <h2 id='metric-patient-total-by-gender'>Total By Gender</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "males": 598,
        "females": 431,
        "count": 2261,
        "start_date": "2020-09-09",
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
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_patients_total_by_gender') }}</code></p>

    <h3 id="metric-upload-parameters">Query Parameters</h3>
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
        'action' => route("v{$version}".'api_metrics_patients_total_by_gender'),
        'method' => 'get',
        'id' => 'metric-patients-total-by-gender',
        'form' => [
            'access_token' => ['text'],
            'start_date' => ['text'],
            'end_date' => ['text'],
        ],
    ])

    <h2 id='metric-patient-total-by-state'>Total By State</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
    "data": {
        "states": {
            "AK": 1,
            "AL": 3,
            "AR": 3,
            "AZ": 12,
            "CA": 29,
            "CO": 3,
            "CT": 1,
            "FL": 32,
            "GA": 14,
            "IA": 2,
            "ID": 1,
            "IL": 7,
            "IN": 5,
            "KS": 5,
            "KY": 2,
            "LA": 5,
            "MA": 3,
            "MD": 5,
            "ME": 1,
            "MI": 9,
            "MN": 2,
            "MO": 3,
            "MS": 3,
            "MT": 1,
            "NC": 11,
            "ND": 1,
            "NE": 2,
            "NH": 2,
            "NJ": 3,
            "NM": 3,
            "NV": 6,
            "NY": 10,
            "OH": 5,
            "OK": 6,
            "OR": 4,
            "PA": 5,
            "SC": 3,
            "SD": 21,
            "TN": 5,
            "TX": 53,
            "UT": 2,
            "VA": 4,
            "WA": 4,
            "WI": 3
        },
        "address_type": "shipping"
    },
    "status": 200
}
        </code>
    </pre>

    <p>
        To get the metric, you need to send
        <code class="prettyprint">GET</code> request.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_metrics_patients_total_by_state') }}</code></p>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_metrics_patients_total_by_state'),
        'method' => 'get',
        'id' => 'metric-patients-total-by-state',
        'form' => [
            'access_token' => ['text'],
        ],
    ])
