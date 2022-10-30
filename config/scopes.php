<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Roles and scopes
    |--------------------------------------------------------------------------
    |
    | Here you may configure the scopes by role.
    | This data is set in this config file, but It would be possible
    | manage it from a different source as a data base, or getting the scope
    | direct from the user or token with a different way to do an introspection.
    |
    */

    //Super User can do everything
    //'super_user' => [],

    'infra_admin' => [
        'tenant', 'product', 'product_get', 'tenant_shipping', 'drug', 'create_user', 'all_patients',
        'limbo', 'impersonate', 'all_users', 'audit_logs', 'discount'
    ],
    'customer_rep' => [
        'all_patients', 'limbo', 'impersonate',
        'limbo', 'all_users', 'audit_logs',
    ],
    'consumer' => [
        'patient', 'patient_allergy', 'patient_communication', 'order',
        'product_get', 'patient_card', 'allergy_get', 'medical_condition_get',
        'media', 'shipping_method', 'doctor', 'patient_prescription',
        'patient_address', 'patient_medicalcondition', 'patient_insurance', 'limbo_add', 'discount',
    ],
    'partner_admin' => [
        'drug_style', 'drug_ui_param', 'site_product', 'site',
        'site_ui', 'site_style', 'media', 'shipping_method',
        'product', 'product_get', 'tenant_insight', 'partner', 'create_user', 'discount'
    ],
    'partner_user' => [
        'drug_style', 'drug_ui_param', 'site_product', 'site',
        'site_ui', 'site_style', 'media', 'partner', 'product', 'product_get', 'discount'
    ],
    'integrator' => [
        'patient_prescription', 'order', 'patient', 'all_patients', 'provider',
    ],
];
/*
 * AVAILABLE SCOPES
 *
 * create_user,
 * tenant, tenant_shipping, tenant_insight
 * drug_style, drug_ui_param, drug
 * media,
 * site, site_drug, site_style, site_ui, site_product,
 * patient, patient_allergy, patient_medicalcondition, patient_communication, patient_card, patient_prescription, patient_address, all_patients, patient_insurance
 * product, product_get
 * shipping_method,
 * allergy, allergy_get
 * medical_condition, medical_condition_get
 * doctor,
 * partner, partner_only_admin
 * limbo, limbo_add
 * audit_logs
 * discount
 * */
