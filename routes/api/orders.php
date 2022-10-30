<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'pdf', 'as' => 'api_pdf.'], function () {
    Route::post('generate', [
        'as' => 'generate',
        'uses' => 'PdfController@generate'
    ]);
});

Route::group(['prefix' => 'otc', 'as' => 'api_otc.'], function () {
    Route::post('order', [
        'as' => 'order',
        'uses' => 'OTCController@order'
    ]);
});

Route::group(['prefix' => 'order', 'as' => 'api_order.'], function () {
    Route::post('create', [
        'as' => 'create',
        'middleware' => 'auth.guest',
        'uses' => 'OrderController@create'
    ]);

    Route::post('easyship_webhook', [
        'as' => 'easyship_webhook',
        'uses' => 'OrderController@easyshipWebhook'
    ]);

    Route::get('{order_number}', [
        'as' => 'get',
        'middleware' => 'auth.api:order',
        'uses' => 'OrderController@get'
    ]);

    Route::get('all_by_user/{user_id}', [
        'as' => 'all_by_user',
        'middleware' => 'auth.api:order',
        'uses' => 'OrderController@getAllByUser'
    ]);

    Route::post('{id}/status', [
        'as' => 'update_status',
        'middleware' => 'auth.api:order',
        'uses' => 'OrderController@updateStatus'
    ]);

    Route::post('patient/{id}/post-signup', [
        'as' => 'post_signup',
        'middleware' => 'auth.api:patient',
        'uses' => 'PatientController@postSignup'
    ]);
});

Route::group(['prefix' => 'prc', 'as' => 'api_prc.'], function () {
    Route::post('add', [
        'as' => 'add',
        'uses' => 'PRCController@add'
    ]);

    Route::get('get_last', [
        'as' => 'get_last',
        'uses' => 'PRCController@getLast'
    ]);
});

Route::group(['prefix' => 'npi', 'as' => 'api_npi.'], function () {
    Route::get('search_doctors', [
        'as' => 'search_doctors',
        'uses' => 'NPIController@searchDoctors'
    ]);
});

Route::group(['prefix' => 'unsplash', 'as' => 'api_unsplash.'], function () {
    Route::get('search', [
        'as' => 'search',
        'middleware' => 'auth.api',
        'uses' => 'MediaController@searchPhotosUnsplash'
    ]);

    Route::get('search_collections', [
        'as' => 'search_collections',
        'middleware' => 'auth.api',
        'uses' => 'MediaController@searchCollectionsUnsplash'
    ]);
});
