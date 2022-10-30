<div class="horizontal-line"></div>
<h1 id='npi'>NPI</h1>
    <h2 id='npi-search-doctors'>Search Doctors</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "data": {"NPI API Response"},
  "status": 200
}
        </code>
    </pre>

    <p>
        To search doctors using <a href="https://npiregistry.cms.hhs.gov/" target="_blank">NPI API</a>, you need to send
        <code class="prettyprint">GET</code> request. To get more info, please visit <a href="https://npiregistry.cms.hhs.gov/registry/help-api" target="_blank">NPI API Documentation</a>.
    </p>
    <p><code class="prettyprint">GET {{ route("v{$version}".'api_npi.search_doctors') }}</code></p>

    <h3 id="npi-search-doctors-parameters">Query Parameters</h3>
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
            <td>number</td>
            <td>Yes</td>
            <td>The NPI Number is the unique 10-digit National Provider Identifier assigned to the provider.</td>
        </tr>
        <tr>
            <td>first_name</td>
            <td>Yes</td>
            <td>This field only applies to Individual Providers. Trailing wildcard entries are permitted requiring at least two characters to be entered (e.g. "jo*" ). This field allows the following special characters: ampersand, apostrophe, colon, comma, forward slash, hyphen, left and right parentheses, period, pound sign, quotation mark, and semi-colon.</td>
        </tr>
        <tr>
            <td>last_name</td>
            <td>Yes</td>
            <td>This field only applies to Individual Providers. Trailing wildcard entries are permitted requiring at least two characters to be entered. This field allows the following special characters: ampersand, apostrophe, colon, comma, forward slash, hyphen, left and right parentheses, period, pound sign, quotation mark, and semi-colon.</td>
        </tr>
        <tr>
            <td>address_purpose</td>
            <td>Yes</td>
            <td>Refers to whether the address information entered pertains to the provider's Mailing Address or the provider's Practice Location Address. When not specified, the results will contain the providers where either the Mailing Address or any of Practice Location Addresses match the entered address information. PRIMARY will only search against Primary Location Address. While Secondary will only search against Secondary Location Addresses. Valid values are:
                <ul>
                    <li><b>LOCATION</b></li>
                    <li><b>MAILING</b></li>
                    <li><b>PRIMARY</b></li>
                    <li><b>SECONDARY</b></li>
                </ul>
            </td>
        </tr>
        <tr>
            <td>city</td>
            <td>Yes</td>
            <td>The City associated with the provider's address identified in Address Purpose. To search for a Military Address enter either APO or FPO into the City field. This field allows the following special characters: ampersand, apostrophe, colon, comma, forward slash, hyphen, left and right parentheses, period, pound sign, quotation mark, and semi-colon.</td>
        </tr>
        <tr>
            <td>state</td>
            <td>Yes</td>
            <td>The State abbreviation associated with the provider's address identified in Address Purpose. This field cannot be used as the only input criterion. If this field is used, at least one other field, besides the Enumeration Type and Country, must be populated.</td>
        </tr>
        <tr>
            <td>postal_code</td>
            <td>Yes</td>
            <td>The Postal Code associated with the provider's address identified in Address Purpose. If you enter a 5 digit postal code, it will match any appropriate 9 digit (zip+4) codes in the data. Trailing wildcard entries are permitted requiring at least two characters to be entered (e.g., "21*"). </td>
        </tr>
        <tr>
            <td>country_code</td>
            <td>Yes</td>
            <td>The Country associated with the provider's address identified in Address Purpose. This field can be used as the only input criterion as long as the value selected is not US (United States).</td>
        </tr>
        <tr>
            <td>limit</td>
            <td>Yes</td>
            <td>Limit the results returned. The default value is 10; however, the value can be set to any value from 1 to 200.</td>
        </tr>
        <tr>
            <td>skip</td>
            <td>Yes</td>
            <td>The first N (value entered) results meeting the entered criteria will be bypassed and will not be included in the output.</td>
        </tr>
        </tbody>
    </table>

    @include('docs/test_form', [
        'action' => route("v{$version}".'api_npi.search_doctors'),
        'method' => 'get',
        'id' => 'npi-search-doctors-form',
        'form' => [
            'number' => ['text'],
			'first_name' => ['text'],
			'last_name' => ['text'],
			'address_purpose' => ['text'],
			'city' => ['text'],
			'state' => ['text'],
			'postal_code' => ['text'],
			'country_code' => ['text'],
			'limit' => ['text'],
			'skip' => ['text'],
        ]]
    )