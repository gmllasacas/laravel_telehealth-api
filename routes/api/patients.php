<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'patient', 'as' => 'api_patient.'], function () {
    Route::get('{id}', [
        'as' => 'get',
        'middleware' => 'auth.api:patient',
        'uses' => 'PatientController@get'
    ]);

    Route::put('{id}', [
        'as' => 'update',
        'middleware' => 'auth.api:patient',
        'uses' => 'PatientController@update'
    ]);

    Route::post('{id}/medication', [
        'as' => 'add_medication',
        'middleware' => 'auth.api:patient',
        'uses' => 'PatientController@addMedication'
    ]);

    Route::get('{id}/medications', [
        'as' => 'get_all_medications',
        'middleware' => 'auth.api:patient',
        'uses' => 'PatientController@getAllMedications'
    ]);

    Route::delete('{patient_id}/medication/{medication_id}', [
        'as' => 'delete_medication',
        'middleware' => 'auth.api:patient',
        'uses' => 'PatientController@deleteMedication'
    ]);

    Route::post('{id}/post-signup', [
        'as' => 'post_signup',
        'middleware' => 'auth.api:patient',
        'uses' => 'PatientController@postSignup'
    ]);

    Route::get('{patient_id}/allergies', [
        'as' => 'get_linked_allergies',
        'middleware' => 'auth.api:patient_allergy',
        'uses' => 'PatientAllergyController@getPatientAllergies'
    ]);

    Route::post('{patient_id}/allergy', [
        'as' => 'link_allergy',
        'middleware' => 'auth.api:patient_allergy',
        'uses' => 'PatientAllergyController@linkAllergy'
    ]);

    Route::delete('{patient_id}/allergy/{id}', [
        'as' => 'delink_allergy',
        'middleware' => 'auth.api:patient_allergy',
        'uses' => 'PatientAllergyController@delinkAllergy'
    ]);

    Route::get('{patient_id}/medicalconditions', [
        'as' => 'get_linked_medicalconditions',
        'middleware' => 'auth.api:patient_medicalcondition',
        'uses' => 'PatientMedicalConditionController@getPatientMedicalConditions'
    ]);

    Route::post('{patient_id}/medicalcondition', [
        'as' => 'link_medicalcondition',
        'middleware' => 'auth.api:patient_medicalcondition',
        'uses' => 'PatientMedicalConditionController@linkMedicalCondition'
    ]);

    Route::delete('{patient_id}/medicalcondition/{id}', [
        'as' => 'delink_medicalcondition',
        'middleware' => 'auth.api:patient_medicalcondition',
        'uses' => 'PatientMedicalConditionController@delinkMedicalCondition'
    ]);

    Route::get('{patient_id}/communicationpreference', [
        'as' => 'get_communicationpreference',
        'middleware' => 'auth.api:patient_communication',
        'uses' => 'PatientCommunicationPrefController@get'
    ]);

    Route::put('{patient_id}/communicationpreference', [
        'as' => 'update_communicationpreference',
        'middleware' => 'auth.api:patient_communication',
        'uses' => 'PatientCommunicationPrefController@update'
    ]);

    Route::post('{patient_id}/cc', [
        'as' => 'add_cc',
        'middleware' => 'auth.api:patient_card',
        'uses' => 'PatientCardController@add'
    ]);

    Route::get('{patient_id}/cc', [
        'as' => 'get_all_cc',
        'middleware' => 'auth.api:patient_card',
        'uses' => 'PatientCardController@getAll'
    ]);

    Route::get('{patient_id}/cc/{id}', [
        'as' => 'get_cc',
        'middleware' => 'auth.api:patient_card',
        'uses' => 'PatientCardController@get'
    ]);

    Route::post('{patient_id}/cc/{id}/default', [
        'as' => 'make_cc_default',
        'middleware' => 'auth.api:patient_card',
        'uses' => 'PatientCardController@makeDefault'
    ]);

    Route::post('{patient_id}/cc/{id}/deactivate', [
        'as' => 'deactivate_cc',
        'middleware' => 'auth.api:patient_card',
        'uses' => 'PatientCardController@deactivateCC'
    ]);

//        Route::post('{patient_id}/prescription', [
//            'as' => 'create_prescription',
//            'middleware' => 'auth.api:patient_prescription',
//            'uses' => 'PrescriptionController@create'
//        ]);

    Route::get('{patient_id}/prescriptions', [
        'as' => 'prescriptions_by_patient',
        'middleware' => 'auth.api:patient_prescription',
        'uses' => 'PrescriptionController@getByPatient'
    ]);

    Route::get('{patient_id}/prescriptions/{id}', [
        'as' => 'get_prescription',
        'middleware' => 'auth.api:patient_prescription',
        'uses' => 'PrescriptionController@get'
    ]);

    Route::post('{patient_id}/address', [
        'as' => 'create_address',
        'middleware' => 'auth.api:patient_address',
        'uses' => 'PatientAddressController@create'
    ]);

    Route::put('{patient_id}/address/{id}', [
        'as' => 'update_address',
        'middleware' => 'auth.api:patient_address',
        'uses' => 'PatientAddressController@update'
    ]);

    Route::get('{patient_id}/addresses', [
        'as' => 'get_all_addresses',
        'middleware' => 'auth.api:patient_address',
        'uses' => 'PatientAddressController@getAll'
    ]);

    Route::get('{patient_id}/address/{id}', [
        'as' => 'get_address',
        'middleware' => 'auth.api:patient_address',
        'uses' => 'PatientAddressController@get'
    ]);

    Route::delete('{patient_id}/address/{id}', [
        'as' => 'delete_address',
        'middleware' => 'auth.api:patient_address',
        'uses' => 'PatientAddressController@delete'
    ]);

    //TODO: Delete once FE will be fixed!!!
    Route::any('{patient_id}/insurance', function () {
        return response()->json(['data' => null, 'status' => 200], 200);
    });
});

Route::post('prescription/{id}/event', [
    'as' => 'api_prescription_trigger_event',
    'middleware' => 'auth.api:patient_prescription',
    'uses' => 'PrescriptionController@triggerEvent'
]);
