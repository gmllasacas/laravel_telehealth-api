<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'shippingmethod', 'as' => 'api_shippingmethod.'], function () {
    Route::post('', [
        'as' => 'add',
        'middleware' => 'auth.api:shipping_method',
        'uses' => 'ShippingMethodController@add'
    ]);

    Route::get('', [
        'as' => 'get_all',
        'uses' => 'ShippingMethodController@getAll'
    ]);

    Route::get('{id}', [
        'as' => 'get',
        'uses' => 'ShippingMethodController@get'
    ]);

    Route::delete('{id}', [
        'as' => 'delete',
        'middleware' => 'auth.api:shipping_method',
        'uses' => 'ShippingMethodController@delete'
    ]);
});

Route::group(['prefix' => 'allergies', 'as' => 'api_allergy.'], function () {
    Route::get('', [
        'as' => 'get_all',
        'middleware' => 'auth.api:allergy_get',
        'uses' => 'AllergyController@getAll'
    ]);

    Route::post('', [
        'as' => 'add',
        'middleware' => 'auth.api:allergy',
        'uses' => 'AllergyController@add'
    ]);

    Route::get('{id}', [
        'as' => 'get',
        'middleware' => 'auth.api:allergy_get',
        'uses' => 'AllergyController@get'
    ]);

    Route::delete('{id}', [
        'as' => 'delete',
        'middleware' => 'auth.api:allergy',
        'uses' => 'AllergyController@delete'
    ]);
});

Route::group(['prefix' => 'medicalconditions', 'as' => 'api_medicalconditions.'], function () {
    Route::get('', [
        'as' => 'get_all',
        'middleware' => 'auth.api:medical_condition_get',
        'uses' => 'MedicalConditionController@getAll'
    ]);

    Route::post('', [
        'as' => 'add',
        'middleware' => 'auth.api:medical_condition',
        'uses' => 'MedicalConditionController@add'
    ]);

    Route::get('{id}', [
        'as' => 'get',
        'middleware' => 'auth.api:medical_condition_get',
        'uses' => 'MedicalConditionController@get'
    ]);

    Route::delete('{id}', [
        'as' => 'delete',
        'middleware' => 'auth.api:medical_condition',
        'uses' => 'MedicalConditionController@delete'
    ]);
});

Route::get('site', [
    'as' => 'get_domain_info',
    'uses' => 'DomainController@getDomainInfo'
]);

Route::group(['prefix' => 'partner', 'as' => 'api_partner.'], function () {
    Route::post('onboarding_tour', [
        'as' => 'onboarding_tour',
        'middleware' => 'auth.api:partner',
        'uses' => 'PartnerController@onboardingTour'
    ]);

    Route::post('request_demo_upgrade', [
        'as' => 'request_demo_upgrade',
        'middleware' => 'auth.api:partner',
        'uses' => 'PartnerController@requestDemoUpgrade'
    ]);

    Route::put('{id}', [
        'as' => 'update',
        'middleware' => 'auth.api:partner',
        'uses' => 'PartnerController@update'
    ]);

    Route::get('list_for_tenant/{tenant_id}', [
        'as' => 'list_for_tenant',
        'middleware' => 'auth.api:partner',
        'uses' => 'PartnerController@listForTenant'
    ]);

    Route::post('{id}/demo_to_life', [
        'as' => 'demo_to_life',
        'middleware' => 'auth.api:partner_only_admin',
        'uses' => 'PartnerController@updateDemoToLife'
    ]);
});

Route::group(['prefix' => 'drug', 'as' => 'api_drug.'], function () {
    Route::post('', [
        'as' => 'create',
        'middleware' => 'auth.api:drug',
        'uses' => 'DrugController@create'
    ]);

    Route::put('{id}', [
        'as' => 'update',
        'middleware' => 'auth.api:drug',
        'uses' => 'DrugController@update'
    ]);

    Route::get('all', [
        'as' => 'get_all',
        'middleware' => 'auth.api:drug',
        'uses' => 'DrugController@getAll'
    ]);

    Route::get('{id}', [
        'as' => 'get',
        'uses' => 'DrugController@get'
    ]);

    Route::delete('{id}', [
        'as' => 'delete',
        'middleware' => 'auth.api:drug',
        'uses' => 'DrugController@delete'
    ]);
});

Route::group(['prefix' => 'doctor', 'as' => 'api_doctor.'], function () {
    Route::post('', [
        'as' => 'create',
        'middleware' => 'auth.api:doctor',
        'uses' => 'DoctorController@create'
    ]);

    Route::put('{id}', [
        'as' => 'update',
        'middleware' => 'auth.api:doctor',
        'uses' => 'DoctorController@update'
    ]);

    Route::get('all', [
        'as' => 'get_all',
        'middleware' => 'auth.api:doctor',
        'uses' => 'DoctorController@getAll'
    ]);

    Route::get('{id}', [
        'as' => 'get',
        'uses' => 'DoctorController@get'
    ]);

    Route::delete('{id}', [
        'as' => 'delete',
        'middleware' => 'auth.api:doctor',
        'uses' => 'DoctorController@delete'
    ]);
});

Route::get('patients', [
    'as' => 'get_all_patients',
    'middleware' => 'auth.api:all_patients',
    'uses' => 'PatientController@getAll'
]);

Route::get('product/{id}', [
    'as' => 'get_product',
    'uses' => 'ProductController@get'
]);

Route::post('prescription', [
    'as' => 'create_prescription',
    'middleware' => 'auth.api:patient_prescription',
    'uses' => 'PrescriptionController@create'
]);

Route::get('products', [
    'as' => 'all_products_noauth',
    'uses' => 'ProductController@getAllNoAuth'
]);

Route::group(['prefix' => 'limbo', 'as' => 'api_limbo.'], function () {
    Route::get('list_patients', [
        'as' => 'list_patients',
        'middleware' => 'auth.api:limbo',
        'uses' => 'LimboListController@listPatients'
    ]);

    Route::get('list_matches', [
        'as' => 'list_matches',
        'middleware' => 'auth.api:limbo',
        'uses' => 'LimboListController@searchMatches'
    ]);

    Route::post('{patient_id}/link/{limbo_id}', [
        'as' => 'link',
        'middleware' => 'auth.api:limbo',
        'uses' => 'LimboListController@link'
    ]);

    Route::post('{patient_id}/add', [
        'as' => 'add_to_limbo',
        'middleware' => 'auth.api:limbo_add',
        'uses' => 'LimboListController@addToLimbo'
    ]);
});
