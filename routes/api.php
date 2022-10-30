<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::any('custom_request', [
    'as' => 'custom_request',
    'middleware' => 'auth.api',
    'uses' => 'ApiController@customRequest'
]);

Route::group(['prefix' => 'v1.0', 'as' => 'v10'], function () {
    require __DIR__ . '/api/auth.php';
    require __DIR__ . '/api/orders.php';
    require __DIR__ . '/api/tenants.php';
    require __DIR__ . '/api/catalog.php';
    require __DIR__ . '/api/patients.php';
    require __DIR__ . '/api/analytics.php';
});