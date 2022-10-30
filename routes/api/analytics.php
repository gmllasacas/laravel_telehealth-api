<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'webhook_service', 'as' => 'api_webhook_service'], function () {
    Route::post('{partner_name}/patient/update_encounter', [
        'as' => 'update_encounter',
        'middleware' => 'auth.webhook',
        'uses' => 'Webhooks\WebhookPatientController@updateEncounter'
    ]);
});

Route::group(['prefix' => 'metrics', 'as' => 'api_metrics'], function () {
    Route::group(['prefix' => 'patients', 'as' => '_patients'], function () {
        Route::get('total', [
            'as' => '_total',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPatientsController@getTotalPatients'
        ]);
        Route::get('total_last_week', [
            'as' => '_total_last_week',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPatientsController@getTotalNewPatientsLastWeek'
        ]);
        Route::get('total_last_month', [
            'as' => '_total_last_month',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPatientsController@getTotalNewPatientsLastMonth'
        ]);
        Route::get('total_by_gender', [
            'as' => '_total_by_gender',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPatientsController@getTotalPatientsByGender'
        ]);
        Route::get('total_by_product_purchased', [
            'as' => '_total_by_product_purchased',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPatientsController@getTotalPatientsWithProductsPurchased'
        ]);
        Route::get('total_by_state', [
            'as' => '_total_by_state',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPatientsController@getTotalPatientsByState'
        ]);
    });

    Route::group(['prefix' => 'partners', 'as' => '_partners'], function () {
        Route::get('total', [
            'as' => '_total',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPartnersController@getTotalPartners'
        ]);
        Route::get('total_last_week', [
            'as' => '_total_last_week',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPartnersController@getTotalNewPartnersLastWeek'
        ]);
        Route::get('total_last_month', [
            'as' => '_total_last_month',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsPartnersController@getTotalNewPartnersLastMonth'
        ]);
    });

    Route::group(['prefix' => 'products', 'as' => '_products'], function () {
        Route::group(['prefix' => 'sold', 'as' => '_sold'], function () {
            Route::get('total', [
                'as' => '_total',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsProductsController@getTotalSoldProducts'
            ]);
            Route::get('total_last_week', [
                'as' => '_total_last_week',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsProductsController@getTotalSoldProductsLastWeek'
            ]);
            Route::get('total_last_month', [
                'as' => '_total_last_month',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsProductsController@getTotalSoldProductsLastMonth'
            ]);
            Route::get('total_last_quarterly', [
                'as' => '_total_last_quarterly',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsProductsController@getTotalSoldProductsLastQuarterly'
            ]);
        });
    });

    Route::group(['prefix' => 'transfers', 'as' => '_transfers'], function () {
        Route::get('total', [
            'as' => '_total',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsTransfersController@getTotalTransfers'
        ]);
        Route::get('total_last_week', [
            'as' => '_total_last_week',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersLastWeek'
        ]);
        Route::get('total_last_month', [
            'as' => '_total_last_month',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersLastMonth'
        ]);
        Route::get('total_last_quarterly', [
            'as' => '_total_last_quarterly',
            'middleware' => 'auth.api:metrics',
            'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersLastQuarterly'
        ]);

        Route::group(['prefix' => 'closed', 'as' => '_closed'], function () {
            Route::get('total_with_a_product_purchase', [
                'as' => '_total_with_a_product_purchase',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersClosedWithPurchase'
            ]);
            Route::get('total_with_a_product_purchase_last_week', [
                'as' => '_total_with_a_product_purchase_last_week',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersWithPurchaseLastWeek'
            ]);
            Route::get('total_with_a_product_purchase_last_month', [
                'as' => '_total_with_a_product_purchase_last_month',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersWithPurchaseLastMonth'
            ]);
            Route::get('total_with_a_product_purchase_last_quarterly', [
                'as' => '_total_with_a_product_purchase_last_quarterly',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersLastWithPurchaseQuarterly'
            ]);

            Route::get('total_without_a_product_purchase', [
                'as' => '_total_without_a_product_purchase',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersClosedWithoutPurchase'
            ]);
            Route::get('total_without_a_product_purchase_last_week', [
                'as' => '_total_without_a_product_purchase_last_week',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersWithoutPurchaseLastWeek'
            ]);
            Route::get('total_without_a_product_purchase_last_month', [
                'as' => '_total_without_a_product_purchase_last_month',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersWithoutPurchaseLastMonth'
            ]);
            Route::get('total_without_a_product_purchase_last_quarterly', [
                'as' => '_total_without_a_product_purchase_last_quarterly',
                'middleware' => 'auth.api:metrics',
                'uses' => 'Metrics\MetricsTransfersController@getTotalTransfersLastWithoutPurchaseQuarterly'
            ]);
        });
    });
});

Route::group(['prefix' => 'audit_logs', 'as' => 'api_audi_logs.'], function () {
    Route::get('list', [
        'as' => 'list',
        'middleware' => 'auth.api:audit_logs',
        'uses' => 'AuditLogController@getAll'
    ]);
});

Route::group(['prefix' => 'demo_medias', 'as' => 'api_demo_media.'], function () {
    Route::get('search', [
        'as' => 'search',
        'middleware' => 'auth.api',
        'uses' => 'MediaController@getDemoImages'
    ]);
});
