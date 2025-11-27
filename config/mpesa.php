<?php

return [

    'environment' => env('MPESA_ENV', 'production'),

    'consumer_key'    => env('MPESA_CONSUMER_KEY'),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
    'shortcode'       => env('MPESA_SHORTCODE'),
    'passkey'         => env('MPESA_PASSKEY'),
    'callback_url'    => env('MPESA_CALLBACK_URL'),
    'timeout_url'     => env('MPESA_TIMEOUT_URL'),

    'urls' => [
        'sandbox' => [
            'oauth'    => 'https://sandbox.safaricom.co.ke/oauth/v1/generate',
            'stk_push' => 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest',
        ],
        'production' => [
            'oauth'    => 'https://api.safaricom.co.ke/oauth/v1/generate',
            'stk_push' => 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest',
        ],
    ],

    // CORRECT WAY: Return string directly (no closures!)
    'oauth_url'    => env('MPESA_ENV', 'production') === 'sandbox'
        ? 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials'
        : 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials',

    'stk_push_url' => env('MPESA_ENV', 'production') === 'sandbox'
        ? 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest'
        : 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest',

];