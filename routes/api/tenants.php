<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'tenant', 'as' => 'api_tenant.'], function () {
    Route::post('', [
        'as' => 'create',
        'middleware' => 'auth.api:tenant',
        'uses' => 'TenantController@create'
    ]);

    Route::get('all', [
        'as' => 'get_all',
        'middleware' => 'auth.api:tenant',
        'uses' => 'TenantController@getAllTenants'
    ]);

    Route::get('{id}', [
        'as' => 'get',
        'middleware' => 'auth.api:tenant',
        'uses' => 'TenantController@getTenant'
    ]);

    Route::post('{tenant_id}/drug/{drug_id}/style', [
        'as' => 'create_drug_style',
        'middleware' => 'auth.api:drug_style',
        'uses' => 'DrugStyleController@store'
    ]);

    Route::get('{tenant_id}/drug/{drug_id}/style', [
        'as' => 'get_drug_style',
        'uses' => 'DrugStyleController@get'
    ]);

    Route::put('{tenant_id}/drug/{drug_id}/style', [
        'as' => 'update_drug_style',
        'middleware' => 'auth.api:drug_style',
        'uses' => 'DrugStyleController@store'
    ]);

    Route::post('{tenant_id}/drug/{drug_id}/block', [
        'as' => 'create_drug_ui_param',
        'middleware' => 'auth.api:drug_ui_param',
        'uses' => 'DrugUIParamsController@create'
    ]);

    Route::put('{tenant_id}/drug/{drug_id}/block/{id}', [
        'as' => 'update_drug_ui_param',
        'middleware' => 'auth.api:drug_ui_param',
        'uses' => 'DrugUIParamsController@update'
    ]);

    Route::delete('{tenant_id}/drug/{drug_id}/block/{id}', [
        'as' => 'delete_drug_ui_param',
        'middleware' => 'auth.api:drug_ui_param',
        'uses' => 'DrugUIParamsController@delete'
    ]);

    Route::get('{tenant_id}/drug/{drug_id}/blocks', [
        'as' => 'get_all_drug_ui_param',
        'middleware' => 'auth.api:drug_ui_param',
        'uses' => 'DrugUIParamsController@getAll'
    ]);

    Route::get('{tenant_id}/drug/{drug_id}/block/{id}', [
        'as' => 'get_drug_ui_param',
        'middleware' => 'auth.api:drug_ui_param',
        'uses' => 'DrugUIParamsController@get'
    ]);

    Route::post('{tenant_id}/media', [
        'as' => 'upload_media',
        'middleware' => 'auth.api:media',
        'uses' => 'MediaController@upload'
    ]);

    Route::post('{tenant_id}/site', [
        'as' => 'create_site',
        'middleware' => 'auth.api:site',
        'uses' => 'SiteController@create'
    ]);

    Route::put('{tenant_id}/site/{id}', [
        'as' => 'update_site',
        'middleware' => 'auth.api:site',
        'uses' => 'SiteController@update'
    ]);

    Route::delete('{tenant_id}/site/{id}', [
        'as' => 'delete_site',
        'middleware' => 'auth.api:site',
        'uses' => 'SiteController@delete'
    ]);

    Route::post('{tenant_id}/site/{site_id}/drug', [
        'as' => 'link_drug_site',
        'middleware' => 'auth.api:site_drug',
        'uses' => 'SiteController@linkDrug'
    ]);

    Route::post('{tenant_id}/site/{site_id}/drug/{id}', [
        'as' => 'delink_drug_site',
        'middleware' => 'auth.api:site_drug',
        'uses' => 'SiteController@delinkDrug'
    ]);

    Route::get('{tenant_id}/sites', [
        'as' => 'get_all_sites',
        'middleware' => 'auth.api:site',
        'uses' => 'SiteController@getAllSites'
    ]);

    Route::get('{tenant_id}/site/{id}', [
        'as' => 'get_site',
        'uses' => 'SiteController@get'
    ]);

    Route::get('{tenant_id}/site/{id}/drugs', [
        'as' => 'get_site_drugs',
        'uses' => 'SiteController@getLinkedDrugs'
    ]);

    Route::post('{tenant_id}/site/{site_id}/style', [
        'as' => 'create_site_style',
        'middleware' => 'auth.api:site_style',
        'uses' => 'SiteStyleController@store'
    ]);

    Route::get('{tenant_id}/site/{site_id}/style', [
        'as' => 'get_site_style',
        'uses' => 'SiteStyleController@get'
    ]);

    Route::put('{tenant_id}/site/{site_id}/style', [
        'as' => 'update_site_style',
        'uses' => 'SiteStyleController@store'
    ]);

    Route::get('{tenant_id}/site/{site_id}/patients', [
        'as' => 'get_site_patients',
        'middleware' => 'auth.api:all_patients',
        'uses' => 'PatientController@getAllPatientsForSite'
    ]);

    Route::post('{tenant_id}/site/{site_id}/block', [
        'as' => 'create_site_ui_param',
        'middleware' => 'auth.api:site_ui',
        'uses' => 'SiteUIParamsController@create'
    ]);

    Route::put('{tenant_id}/site/{site_id}/block/{id}', [
        'as' => 'update_site_ui_param',
        'middleware' => 'auth.api:site_ui',
        'uses' => 'SiteUIParamsController@update'
    ]);

    Route::delete('{tenant_id}/site/{site_id}/block/{id}', [
        'as' => 'delete_site_ui_param',
        'middleware' => 'auth.api:site_ui',
        'uses' => 'SiteUIParamsController@delete'
    ]);

    Route::get('{tenant_id}/site/{site_id}/blocks', [
        'as' => 'get_all_site_ui_param',
        'uses' => 'SiteUIParamsController@getAll'
    ]);

    Route::get('{tenant_id}/site/{site_id}/block/{id}', [
        'as' => 'get_site_ui_param',
        'uses' => 'SiteUIParamsController@get'
    ]);

    Route::get('{tenant_id}/products', [
        'as' => 'get_all_products',
        'middleware' => 'auth.api:product_get',
        'uses' => 'ProductController@getAll'
    ]);

    //Route::get('{tenant_id}/product/{id}', [
    //  'as' => 'get_product',
    //  'middleware' => 'auth.api:product',
    //  'uses' => 'ProductController@get'
    //]);

    Route::post('{tenant_id}/product', [
        'as' => 'create_product',
        'middleware' => 'auth.api:product',
        'uses' => 'ProductController@create'
    ]);

    Route::put('{tenant_id}/product/{id}', [
        'as' => 'update_product',
        'middleware' => 'auth.api:product',
        'uses' => 'ProductController@update'
    ]);

    Route::delete('{tenant_id}/product/{id}', [
        'as' => 'delete_product',
        'middleware' => 'auth.api:product',
        'uses' => 'ProductController@delete'
    ]);

    Route::post('{tenant_id}/site/{site_id}/product', [
        'as' => 'link_site_product',
        'middleware' => 'auth.api:site_product',
        'uses' => 'SiteProductController@linkProduct'
    ]);

    Route::put('{tenant_id}/site/{site_id}/product', [
        'as' => 'link_site_product',
        'middleware' => 'auth.api:site_product',
        'uses' => 'SiteProductController@linkProduct'
    ]);

    Route::get('{tenant_id}/site/{site_id}/products', [
        'as' => 'get_site_products',
        'uses' => 'SiteProductController@getAll'
    ]);

    Route::delete('{tenant_id}/site/{site_id}/product/{id}', [
        'as' => 'delete_site_product',
        'middleware' => 'auth.api:site_product',
        'uses' => 'SiteProductController@delink'
    ]);

    Route::get('{tenant_id}/shippingmethod', [
        'as' => 'get_tenant_shipping',
        'uses' => 'TenantController@getShippingMethod'
    ]);

    Route::post('{tenant_id}/shippingmethod', [
        'as' => 'set_tenant_shipping',
        'middleware' => 'auth.api:tenant_shipping',
        'uses' => 'TenantController@setShippingMethod'
    ]);

    Route::delete('{tenant_id}/shippingmethod/{shipping_id}', [
        'as' => 'delete_tenant_shipping',
        'middleware' => 'auth.api:tenant_shipping',
        'uses' => 'TenantController@deleteShippingMethod'
    ]);

    Route::get('{tenant_id}/patientsummary', [
        'as' => 'get_tenant_patientsummary',
        'middleware' => 'auth.api:tenant_insight',
        'uses' => 'InsightController@getPatientSummary'
    ]);

    Route::get('{tenant_id}/prescriptionsummary', [
        'as' => 'get_tenant_prescriptionsummary',
        'middleware' => 'auth.api:tenant_insight',
        'uses' => 'InsightController@getPrescriptionSummary'
    ]);

    Route::get('{tenant_id}/ordersummary', [
        'as' => 'get_tenant_ordersummary',
        'middleware' => 'auth.api:tenant_insight',
        'uses' => 'InsightController@getOrderSummary'
    ]);

    Route::post('{tenant_id}/discount', [
        'as' => 'create_discount',
        'middleware' => 'auth.api:discount',
        'uses' => 'DiscountController@create'
    ]);
});

Route::post('discount/deactivate', [
    'as' => 'deactivate_discount',
    'middleware' => 'auth.api:discount',
    'uses' => 'DiscountController@deactivate'
]);

Route::post('discount', [
    'as' => 'get_discount',
    'uses' => 'DiscountController@get'
]);
