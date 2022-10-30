<div class="horizontal-line"></div>
<h1 id='audit-logs'>Audit Logs</h1>
    <h2 id='audit-logs-list'>List</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "total": 15,
    "offset": 0,
    "limit": 10,
    "items": [
      {
        "id": 1,
        "type": "patient_signin",
        "log_data": "{Log Data Object}",
        "created_at": "2021-10-18T13:42:17.000000Z",
        "updated_at": "2021-10-18T13:42:17.000000Z",
        "user": "{User Object}"
      }
    ]
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To get all Audit logs, you need to send
        <code class="prettyprint">GET</code>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_audi_logs.list') }}</code></p>

    <h3 id="audit-logs-list-parameters">Query Parameters</h3>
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
            <td>user_id</td>
            <td>Yes</td>
            <td>User id filter</td>
        </tr>
        <tr>
            <td>type</td>
            <td>Yes</td>
            <td>
                Log type filter. Available options:
                <ul>
                    @foreach(\App\Models\AuditLog::getTypes() as $item)
                    <li><strong>{{ $item }}</strong></li>
                    @endforeach
                </ul>
            </td>
        </tr>
        <tr>
            <td>date_from</td>
            <td>Yes</td>
            <td>Date from filter. Format YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>date_to</td>
            <td>Yes</td>
            <td>Date to filter. Format YYYY-MM-DD</td>
        </tr>
        <tr>
            <td>sort_by</td>
            <td>Yes</td>
            <td>
                Sort by fields. Available options:
                <ul>
                    <li><strong>user_id</strong></li>
                    <li><strong>type</strong></li>
                </ul>
            </td>
        </tr>
        <tr>
            <td>sort_order</td>
            <td>Yes</td>
            <td>Required with sort_by. <strong>asc</strong> or <strong>desc</strong></td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_audi_logs.list'),
        'method' => 'get',
        'id' => 'audit-logs-list-form',
        'form' => [
            'access_token' => ['text'],
            'user_id' => ['text'],
            'type' => ['text'],
            'date_from' => ['text'],
            'date_to' => ['text'],
            'sort_by' => ['text'],
            'sort_order' => ['text'],
            'limit' => ['text'],
            'offset' => ['text'],
        ]]
    )