{{--<h1 id='need-to-know'>Need To Know About API</h1>--}}
    {{--<p>--}}
        {{--How to send access_token to API endpoints. You can do this in several ways:--}}
    {{--</p>--}}
    {{--<ul>--}}
        {{--<li><strong>As header</strong> - AUTHORIZATION: Bearer {token}</li>--}}
        {{--<li><strong>As GET parameter</strong></li>--}}
        {{--<li><strong>As body parameter</strong></li>--}}
    {{--</ul>--}}

    {{--<p>--}}
        {{--Example of error responses:--}}
    {{--</p>--}}
    {{--<p>--}}
        {{--Status:&nbsp;<code>400</code>--}}
        {{--<br/>--}}
        {{--Body:<br/>--}}
        {{--<code class="response-code">--}}
{{--{"error":{"email":"The email field is required.","password":"The password field is required."},"status":400}--}}
        {{--</code>--}}
    {{--</p>--}}

    {{--<p>--}}
        {{--Status:&nbsp;<code>401</code>--}}
        {{--<br/>--}}
        {{--Body:<br/>--}}
        {{--<code class="response-code">--}}
{{--{"error":"Permission denied.","status":401}--}}
        {{--</code>--}}
    {{--</p>--}}

<h1 id='error'>Errors</h1>
    <p>
        The API uses the following error codes:
    </p>
    
    <table>
        <thead>
            <tr>
                <td>Error Code</td>
                <td>Meaning</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>400</td>
                <td>Generic errors, such as validation error of submitted data</td>
            </tr>
            <tr>
                <td>401</td>
                <td>Request requires authentication and authorization fails</td>
            </tr>
            <tr>
                <td>404</td>
                <td>Requested resource was not found</td>
            </tr>
            <tr>
                <td>405</td>
                <td>You tried to access an API with an invalid method</td>
            </tr>
            <tr>
                <td>500</td>
                <td>We had a problem with our server. Try again later.</td>
            </tr>
        </tbody>
    </table>    
