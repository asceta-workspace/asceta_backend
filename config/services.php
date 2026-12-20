<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'interswitch' => [
        'merchant_code' => env('INTERSWITCH_MERCHANT_CODE'),
        'pay_item_id' => env('INTERSWITCH_PAY_ITEM_ID'),
        'env' => env('INTERSWITCH_ENV', 'TEST'),
    ],

    'payment' => [
        'accad' => env('PAYMENT_ACCAD', 3000),
        'nce' => env('PAYMENT_NCE', 3000),
        'admission' => env('PAYMENT_ADMISSION', 3000),
        'csitm' => env('PAYMENT_CSITM', 3000),
        'pde' => env('PAYMENT_PDE', 5000),
    ]

];
