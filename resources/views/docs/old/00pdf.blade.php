<h1 id='pdf'>PRC PDF</h1>
    <h2 id='pdf-generate'>Generate</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "file_url": "http://medvantx-prc.localhost/storage/20200827084351-yrmzw.pdf"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To generate PRC PDF, you need to send
        <code class="prettyprint">POST</code> request.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_pdf.generate') }}</code></p>

    <h3 id="pdf-generate-query-parameters">Query Parameters</h3>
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
            <td>pages</td>
            <td>No</td>
            <td>List of pages</td>
        </tr>
        <tr>
            <td>pages => route</td>
            <td>No</td>
            <td>Page full URL</td>
        </tr>
        <tr>
            <td>pages => params</td>
            <td>Yes</td>
            <td>List of optional query parameters for the page</td>
        </tr>
        <tr>
            <td>params</td>
            <td>Yes</td>
            <td>List of pages parameters. Use name of parameters as key of object.</td>
        </tr>
        </tbody>
    </table>

    <h3 id="pdf-generate-parameters">Data Response Parameters</h3>
    <table>
        <thead>
        <tr>
            <td>Parameter</td>
            <td>Type</td>
            <td>Description</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>file_url</td>
            <td>string</td>
            <td>URL of generated PDF file</td>
        </tr>
        </tbody>
    </table>

    <h3 id="pdf-generate-test-form">Try it now:</h3>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_pdf.generate'),
        'method' => 'post',
        'id' => 'pdf-generate-form',
        'form' => [
            'pages[0][route]' => ['text'],
            'pages[0][params][0]' => ['text'],
            'pages[0][params][1]' => ['text'],
            'pages[1][route]' => ['text'],
            'pages[1][params][0]' => ['text'],
            'pages[1][params][1]' => ['text'],
            'params[param1]' => ['text'],
            'params[param2]' => ['text'],
        ]]
    )