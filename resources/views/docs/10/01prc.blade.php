<div class="horizontal-line"></div>
<h1 id='prc'>PRC</h1>
    <h2 id='prc-add'>Add</h2>
    <blockquote>
        <p>In successful response you'll see same response as item of <a href="#">Get PRCs</a></p>
    </blockquote>

    <p>
        To store the URL for PDF per site, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_prc.add') }}</code></p>

    <h3 id="prc-add-parameters">Query Parameters</h3>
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
            <td>site_id</td>
            <td>No</td>
            <td>Site ID.</td>
        </tr>
        <tr>
            <td>site_name</td>
            <td>Yes</td>
            <td>Site name.</td>
        </tr>
        <tr>
            <td>prc_media_uri</td>
            <td>No</td>
            <td>PDF URI.</td>
        </tr>
        <tr>
            <td>requested_by_email</td>
            <td>No</td>
            <td>Email of requested by person.</td>
        </tr>
        <tr>
            <td>requested_by</td>
            <td>No</td>
            <td>Full name of requested by person.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_prc.add'),
        'method' => 'post',
        'id' => 'prc-add-form',
        'form' => [
            'site_id' => ['text'],
            'site_name' => ['text'],
			'prc_media_uri' => ['text'],
			'requested_by_email' => ['text'],
			'requested_by' => ['text'],
        ]]
    )

    <h2 id='prc-get-last'>Get Last</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": [
    {
      "id": 1,
      "site_id": "test",
      "prc_media_uri": "http://test.com",
      "requested_by_email": "requester@mail.com",
      "requested_by": "Requester Name",
      "created_at": "2020-10-07T11:49:22.000000Z",
      "updated_at": "2020-10-07T11:49:22.000000Z"
    }
  ],
  "status": 200
}
        </code>
    </pre>

    <p>
        To get last PRCs for a site, you need to send
        <code class="prettyprint">GET</code> request.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_prc.get_last') }}</code></p>

    <h3 id="prc-get-last-parameters">Query Parameters</h3>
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
            <td>site_id</td>
            <td>No</td>
            <td>Site ID.</td>
        </tr>
        <tr>
            <td>limit</td>
            <td>Yes</td>
            <td>Amount of records to return. By default 5.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_prc.get_last'),
        'method' => 'get',
        'id' => 'prc-get-last-form',
        'form' => [
            'site_id' => ['text'],
            'limit' => ['text'],
        ]]
    )