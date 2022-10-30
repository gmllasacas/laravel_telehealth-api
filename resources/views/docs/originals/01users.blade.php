<h1 id='users'>Users (Core API)</h1>
	<h2 id='signin'>Sign In</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
{
  "refresh_token": "eyJhbGciOiJIUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICJmMjAxNTA2Ni00ZjFhLTRmZDUtODZiNS1lMzMzMWNkNjk3ODEifQ.eyJqdGkiOiI1MWU4OGZiMS1iOGU0LTRhZmEtOGZiNy05YTY2M2I0Njc4MjkiLCJleHAiOjE1OTI5MTUxMTksIm5iZiI6MCwiaWF0IjoxNTkyOTEzMzE5LCJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwODAvYXV0aC9yZWFsbXMvQWx0cmVub1NpdGUuY29tIiwiYXVkIjoiaHR0cDovL2xvY2FsaG9zdDo4MDgwL2F1dGgvcmVhbG1zL0FsdHJlbm9TaXRlLmNvbSIsInN1YiI6IjY0MzM2YTFjLTE5YTEtNGExZS1hYzkxLTg1YTI4N2FmZTFlNiIsInR5cCI6IlJlZnJlc2giLCJhenAiOiJhZG1pbi1jbGkiLCJhdXRoX3RpbWUiOjAsInNlc3Npb25fc3RhdGUiOiI1N2JmMDI2NC0zZDAwLTQzNTctODYyMy04YjczMjJlNDRmNzEiLCJzY29wZSI6ImVtYWlsIHByb2ZpbGUifQ.KLa65i651AI3mLhBH7JIgiSyTNmYJIRSDcf3TGrDOrw",
  "access_token": "eyJhbGciOiJSUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICItVk5mZXJhdmJfNHZmLVhNVXNqaUZEQ1RReWNGRThzTWFZSmg4MlVQMFpnIn0.eyJqdGkiOiI0ZWM4MGIwNy0xYWY0LTQ4MDUtOTMwZS0zYWQ2ZmExMTYzMWYiLCJleHAiOjE1OTI5MTQyMTksIm5iZiI6MCwiaWF0IjoxNTkyOTEzMzE5LCJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwODAvYXV0aC9yZWFsbXMvQWx0cmVub1NpdGUuY29tIiwic3ViIjoiNjQzMzZhMWMtMTlhMS00YTFlLWFjOTEtODVhMjg3YWZlMWU2IiwidHlwIjoiQmVhcmVyIiwiYXpwIjoiYWRtaW4tY2xpIiwiYXV0aF90aW1lIjowLCJzZXNzaW9uX3N0YXRlIjoiNTdiZjAyNjQtM2QwMC00MzU3LTg2MjMtOGI3MzIyZTQ0ZjcxIiwiYWNyIjoiMSIsInNjb3BlIjoiZW1haWwgcHJvZmlsZSIsImVtYWlsX3ZlcmlmaWVkIjpmYWxzZSwibmFtZSI6IlBhcmFnVGVzdCBQYXRpbFRlc3QiLCJwcmVmZXJyZWRfdXNlcm5hbWUiOiJwYXJhZ3BhdGlsOTdAZ21haWwuY29tIiwiZ2l2ZW5fbmFtZSI6IlBhcmFnVGVzdCIsImZhbWlseV9uYW1lIjoiUGF0aWxUZXN0IiwiZW1haWwiOiJwYXJhZ3BhdGlsOTdAZ21haWwuY29tIn0.fTzh3JZ1bOKpGm2mwVInEIq-dsSUfYIOhy--LEdZQmEDbI-1t1n-XRLINjf7pCGNIEv7mBsFZvOadLtCS4voFTYQ7i8-WeTaKWOeZa-MXsUkHmq71ktTROCOR4I5mWFICyrzPgPzBj-gZXMpX0sEVyDYBLp4S-uC3OPV4BYBnkcM9SFTQtkNRV3ehmw6fFPSMXEnTG1B6o4RqGD6NdGa5Vno7xy-6pbGO7McIhvKfhLhVewd4sqETKsxxoRS9ldLLSpPj3H5K-6dpz1tBzRejCzUMUnOPN0b3waPVD7wNOjw3ZmgruHA97k2emWeZcdtAqiqUrW_dKrwjS316n54hg",
  "session_state": "57bf0264-3d00-4357-8623-8b7322e44f71",
  "expires_in": "900",
  "refresh_expires_in": "1800",
  "token_type": "bearer",
  "id": "paragpatil97@gmail.com"
}
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>
    
    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'signin-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/api/v1.0/signin']],
        	'username' => ['text'],
        	'password' => ['text'],
    	],
    ))

    <h2 id='update-password'>Update Password</h2>
    <blockquote>
        <p>Here is the example of the successful response:</p>
    </blockquote>
    <pre>
        <code class="highlight curl">
true
        </code>
    </pre>

    <p>
        To test this endpoint, you can send requests to alias server with valid HTTP method and <strong>endpoint</strong> parameter.
    </p>
    <p><code class="prettyprint">POST {{ route('custom_request') }}</code></p>

    @include('docs/test_form', array(
        'action' => route('custom_request'),
        'method' => 'post',
        'id' => 'update-password-form',
        'form' => [
            'endpoint' => ['textarea', ['rows' => 3, 'value' => config('app.old_api_server').'/api/v1.0/resetpassword']],
            'token' => ['text'],
            'currentPassword' => ['text'],
            'newPassword' => ['text'],
        ],
    ))
