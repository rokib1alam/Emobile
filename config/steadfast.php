<?php

// config for Steadfast Courier API

return [
    /**
     * Enable/Disable Test mode (true = dummy tracking code, false = real API call)
     */
    'is_testing' => env('STEADFAST_TESTING', true),

    /**
     * The API credentials given from Steadfast (client er nijer)
     */
    'api_key' => env('STEADFAST_API_KEY'),
    'secret_key' => env('STEADFAST_SECRET_KEY'),
];
