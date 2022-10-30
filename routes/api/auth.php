<?php

use Illuminate\Support\Facades\Route;

Route::post('login', [
    'as' => 'api_login',
    'uses' => 'AuthController@login'
]);

Route::post('refresh_token', [
    'as' => 'api_refresh_token',
    'uses' => 'AuthController@refreshToken'
]);

Route::post('register', [
    'as' => 'api_register',
    'uses' => 'AuthController@register'
]);

Route::post('verify_account', [
    'as' => 'api_verify_account',
    'uses' => 'AuthController@verify'
]);

Route::post('create_user', [
    'as' => 'api_create_user',
    'middleware' => 'auth.api:create_user',
    'uses' => 'AuthController@register'
]);

Route::get('get_profile', [
    'as' => 'api_get_profile',
    'middleware' => 'auth.api',
    'uses' => 'UserController@getProfile'
]);

Route::put('update_profile', [
    'as' => 'api_update_profile',
    'middleware' => 'auth.api',
    'uses' => 'UserController@updateProfile'
]);

Route::put('update_password', [
    'as' => 'api_update_password',
    'middleware' => 'auth.api',
    'uses' => 'UserController@updatePassword'
]);

Route::post('forgot_password', [
    'as' => 'api_forgot_password',
    'uses' => 'AuthController@forgotPassword'
]);

Route::post('reset_password', [
    'as' => 'api_reset_password',
    'uses' => 'AuthController@resetPassword'
]);

Route::post('impersonate', [
    'as' => 'api_impersonate',
    'middleware' => 'auth.api:impersonate',
    'uses' => 'AuthController@impersonate'
]);

Route::get('get_all_profiles', [
    'as' => 'api_get_all_profiles',
    'middleware' => 'auth.api:all_users',
    'uses' => 'UserController@getAllUsers'
]);

Route::put('admin_edit_user/{id}', [
    'as' => 'api_admin_edit_user',
    'middleware' => 'auth.api:all_users',
    'uses' => 'UserController@adminEditUser'
]);
