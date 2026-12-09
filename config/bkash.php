<?php

// config for bKash Tokenized Payment Gateway

return [
    /**
     * Enable/Disable Sandbox mode
     */
    'sandbox' => env('BKASH_SANDBOX', true),

    /**
     * The API credentials given from bKash (PGW)
     */
    'app_key' => env('BKASH_APP_KEY'),
    'app_secret' => env('BKASH_APP_SECRET'),
    'username' => env('BKASH_USERNAME'),
    'password' => env('BKASH_PASSWORD'),

    /**
     * API base URLs (v1.2.0-beta)
     */
    'sandbox_base_url' => 'https://tokenized.sandbox.bka.sh/v1.2.0-beta',
    'live_base_url' => 'https://tokenized.pay.bka.sh/v1.2.0-beta',
];
