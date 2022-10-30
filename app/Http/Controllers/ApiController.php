<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use Auth;
use Illuminate\Support\Facades\Config;

class ApiController extends Controller
{
    private $validation_errors;
    
    protected $status_success = 200; //request was successful
    protected $status_created = 201; //resource successfully created, includes Location header giving the location of the new resource
    protected $status_accepted = 202; //request was accepted, but requires processing
    protected $status_no_content = 204; //request was successful, but nothing to return to the client
    protected $status_not_modified = 304; //resource has not been modified since the ETag provided in the if-none-match header
    protected $status_bad_request = 400; //generic errors, such as validation error of submitted data
    protected $status_unauthorized = 401; //request requires authentication and authorization fails
    protected $status_forbidded = 403; //authenticated user does not have authorization to access the requested resource
    protected $status_not_found = 404; //requested resource was not found
    protected $status_not_acceptable = 406; //request used an unacceptable Accept header (currently only support application/json)
    protected $status_unsupported_media_type = 415; //requested POST/PATCH requires a Content-Type of application/json
    
    protected $error_wrong_request_data = 'Wrong request data.';
    
    protected $server;
    protected $user;
    
    public function __construct(Request $request)
    {
		$this->server = Config::get('oauth_server');

		$this->user = Auth::guard('api')->user();
    }
    
    public function validateRequest($data, $rules, $new_messages = [])
    {
        $messages = [
            'required' => 'The :attribute field is required.',
            'required_without' => 'The :attribute field is required.',
            'required_without_all' => 'The :attribute field is required.',
            'required_with' => 'The :attribute field is required.',
            'required_unless' => 'The :attribute field is required.',
            'distinct' => 'The :attribute values must be unique.',
            'in' => 'The :attribute field has wrong value.',
            'array' => 'The :attribute field is must be array.',
            'unique' => 'Such :attribute already exists.',
            'date' => 'The :attribute must be date.',
            'date_format' => 'The :attribute must be valid format.',
            'boolean' => 'The :attribute field is must be boolean.',
            'email' => 'The :attribute field is must be valid email address.',
            'integer' => 'The :attribute field is must be integer.',
            'numeric' => 'The :attribute field is must be numeric.',
            'exists' => 'Such :attribute does not exists.',
            'min' => ':attribute less than minimum.',
            'max' => ':attribute exceed maximum size.',
            'image' => 'The :attribute field is must be valid image.',
            'same' => 'The :attribute field has wrong value.',
            'regex' => 'The :attribute field has wrong format.',
            'digits_between' => 'The :attribute field has wrong format.',
            'not_in' => 'The :attribute field has wrong value.',
            'confirmed' => 'Wrong password confirmation.',
        ];
        $messages = array_merge($messages, $new_messages);
    	// make a new validator object
    	$v = Validator::make($data, $rules, $messages);
    
    	// check for failure
    	if ($v->fails())
    	{
    		// set errors and return false
			$tmp = [];
			foreach ($v->errors()->getMessages() as $field => $err) {
				$tmp[$field] = is_array($err) ? reset($err) : $err;
			}

    		$this->validation_errors = $tmp;
    		return false;
    	}
    
    	// validation pass
    	return true;
    }
    
    protected function validationErrors()
    {
    	return $this->validation_errors;
    }
    
    protected function noUserError() {
    	$error = "No such user in database";
    	return $this->returnError($error, $this->status_not_found);
    }
    
	protected function returnSuccess($data, $status, $additional = false) {
        $response = array(
            'data' => $data,
            'status' => $status,
        );

        if ($additional) {
        	$response += $additional;
		}
        
        return response()->json($response, $status);
    }
    
    protected function returnError($errors, $status, $error_code = null) {
    	if (!is_array($errors)) {
    		$errors = array($errors);
    	}
    	
        $response = array(
            'error' => $errors,
            'status' => $status,
        );
        
        if ($error_code) {
        	$response['error_code'] = $error_code;
        }
    
        return response()->json($response, $status);
    }

	public function customRequest(Request $request) {
		if ($this->user === null || $this->user->role !== \App\Models\User::ROLE_SUPER_USER) {
			return $this->returnError('Permission denied.', $this->status_forbidded);
		}

		$input = $request->input();

		$rules = array(
			'endpoint' => 'required|url',
		);

		if ($this->validateRequest($input, $rules)) {
			$url = $input['endpoint'];
			$allowedHost = parse_url(config('app.url'), PHP_URL_HOST);
			$targetHost = parse_url($url, PHP_URL_HOST);
			$targetScheme = parse_url($url, PHP_URL_SCHEME);

			if (!in_array($targetScheme, ['http', 'https'], true) || !$allowedHost || $targetHost !== $allowedHost) {
				return $this->returnError('Endpoint host is not allowed.', $this->status_forbidded);
			}

			if ($request->method() == 'GET') {
				$data = http_build_query($input);
				$url = $url . '?' . $data;
			}

			$ch = curl_init($url);

			$headers = [];

			if ($request->input('token')) {
				$headers[] = 'AUTHORIZATION:Bearer '.$request->input('token');
				unset($input['token']);
			}

			if ($request->method() != 'GET') {
				$data = json_encode($input);

				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $request->method());
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

				$headers[] = 'Content-Type:application/json';
			}

			if ($headers) {
				curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers);
			}

			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
			$result = curl_exec($ch);
			$info = curl_getinfo($ch);
			$result = json_decode($result);

			$status = $info['http_code'];
			curl_close($ch);

			return response()->json($result, $status);
		} else {
			$errors = $this->validationErrors();
			return $this->returnError($errors, $this->status_bad_request);
		}
	}
}