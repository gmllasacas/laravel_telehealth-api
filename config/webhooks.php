<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Webhooks shared_key by partner
    |--------------------------------------------------------------------------
    |
    | Here you may add shared key by partner name.
    | This data is set in this config file, but It would be possible
    | manage it from a different source as a data base.
    |
    | The webhook signature is generate with this shared key
    | hash_hmac('sha256', $request->getContent(), $shared_secret);
    |
    */

    'signature_header' => env('WEBHOOK_SIGNATURE_HEADER', 'X-Webhook-Signature'),

    'shared_key' => [
        'GenieMD' => env('WEBHOOK_SHARED_KEY_GENIEMD'),
    ],
];
