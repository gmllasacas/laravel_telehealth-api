<div class="horizontal-line"></div>
<h1 id='media'>Media</h1>
    <h2 id='media-upload'>Upload Media</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "id": 3,
    "tenant_id": "9a66aae4-5ca1-4389-a84b-648e8c0c1e3d",
    "url": "https://ecommercedatastorage.blob.core.windows.net/e-commercestore/9a66aae4-5ca1-4389-a84b-648e8c0c1e3d/TestFile",
    "created_at": "2020-10-30T06:35:34.000000Z",
    "updated_at": "2020-10-30T06:35:34.000000Z"
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To upload media, you need to send
        <code class="prettyprint">POST</code> request with tenant UUID.
    </p>
    <p><code class="prettyprint">POST {{ route("v{$version}".'api_tenant.upload_media', ['tenant_id' => '|tenant_id|']) }}</code></p>

    <h3 id="media-upload-parameters">Query Parameters</h3>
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
            <td>file</td>
            <td>No</td>
            <td>Media File</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_tenant.upload_media', ['tenant_id' => '|tenant_id|']),
        'method' => 'post',
        'id' => 'media-upload-form',
        'form' => [
            'access_token' => ['text'],
            'file' => ['file'],
        ],
        'multipart' => true,
        'add_url_parameters' => ['tenant_id']]
    )

    <h2 id='unsplash-search'>Unsplash Search</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "total": 10000,
    "totalPages": 1000,
    "results": [
      "{Unsplash Photos Objects}"
    ]
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To search photos using Unsplash API, you need to send
        <code class="prettyprint">GET</code> request. To get more info, please visit <a href="https://unsplash.com/documentation" target="_blank">Unsplash API Documentation</a>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_unsplash.search') }}</code></p>

    <h3 id="unsplash-search-parameters">Query Parameters</h3>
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
            <td>search</td>
            <td>No</td>
            <td>Search terms</td>
        </tr>
        <tr>
            <td>page</td>
            <td>Yes</td>
            <td>Page number to retrieve. (Optional; default: 1)</td>
        </tr>
        <tr>
            <td>per_page</td>
            <td>Yes</td>
            <td>Number of items per page. (Optional; default: 10)</td>
        </tr>
        <tr>
            <td>orientation</td>
            <td>Yes</td>
            <td>Filter by photo orientation. Optional. (Valid values: landscape, portrait, squarish)</td>
        </tr>
        <tr>
            <td>collections</td>
            <td>Yes</td>
            <td>Collection ID(‘s) to narrow search. Optional. If multiple, comma-separated.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_unsplash.search'),
        'method' => 'get',
        'id' => 'unsplash-search-form',
        'form' => [
            'access_token' => ['text'],
            'search' => ['text'],
			'page' => ['text'],
			'per_page' => ['text'],
			'orientation' => ['text'],
			'collections' => ['text'],
        ]]
    )

    <h2 id='unsplash-search-collections'>Unsplash Search Collections</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {
    "total": 10000,
    "totalPages": 1000,
    "results": [
      "{Unsplash Collections Objects}"
    ]
  },
  "status": 200
}
        </code>
    </pre>

    <p>
        To search collections using Unsplash API, you need to send
        <code class="prettyprint">GET</code> request. To get more info, please visit <a href="https://unsplash.com/documentation" target="_blank">Unsplash API Documentation</a>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_unsplash.search_collections') }}</code></p>

    <h3 id="unsplash-search-collections-parameters">Query Parameters</h3>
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
            <td>query</td>
            <td>No</td>
            <td>Search terms</td>
        </tr>
        <tr>
            <td>page</td>
            <td>Yes</td>
            <td>Page number to retrieve. (Optional; default: 1)</td>
        </tr>
        <tr>
            <td>per_page</td>
            <td>Yes</td>
            <td>Number of items per page. (Optional; default: 10)</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_unsplash.search_collections'),
        'method' => 'get',
        'id' => 'unsplash-search-collections-form',
        'form' => [
            'access_token' => ['text'],
            'query' => ['text'],
            'page' => ['text'],
            'per_page' => ['text'],
        ]]
    )

    <h2 id='demo-medias-search'>Search Demo Images</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": [
    {
      "id": 10,
      "file_name": "Grey Tube",
      "created_at": "2021-10-08T08:06:08.000000Z",
      "updated_at": "2021-10-08T08:06:08.000000Z",
      "url": "https://ecommercedatastorage.blob.core.windows.net/demositeimages/Grey Tube.jpg"
    }
  ],
  "status": 200
}
        </code>
    </pre>

    <p>
        To search demo site image samples, you need to send
        <code class="prettyprint">GET</code> request.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_demo_media.search') }}</code></p>

    <h3 id="demo-medias-search-parameters">Query Parameters</h3>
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
            <td>search</td>
            <td>Yes</td>
            <td>Search term</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_demo_media.search'),
        'method' => 'get',
        'id' => 'demo-medias-search-form',
        'form' => [
            'access_token' => ['text'],
            'search' => ['text'],
        ]]
    )