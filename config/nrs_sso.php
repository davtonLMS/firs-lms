<?php

return [
    /*
    |--------------------------------------------------------------------------
    | NRS SSO Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for NRS SSO API integration
    |
    */

    'base_url' => env('NRS_SSO_BASE_URL', 'https://gateway.nrs.gov.ng'),
    'base_url_ip' => env('NRS_SSO_BASE_URL_IP', 'http://10.2.0.128:8089'),
    'api_key' => env('NRS_SSO_API_KEY', 'Yc0kAMisGimoH70m08PWAj88s76TXqBaa9WISUL4kt4'),
    'client_id' => env('NRS_SSO_CLIENT_ID', 'CLCxirWr8XBG'),
    'client_secret' => env('NRS_SSO_CLIENT_SECRET', 'TvB0DRXQakruYo9'),

    /*
    |--------------------------------------------------------------------------
    | API Endpoints
    |--------------------------------------------------------------------------
    */
    'endpoints' => [
        'login' => '/api/v1/auth/login',
        'refresh' => '/api/v1/auth/refresh',
        'user_info' => '/endpoint',
    ],

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    */
    'timeout' => env('NRS_SSO_TIMEOUT', 30), // seconds
];
