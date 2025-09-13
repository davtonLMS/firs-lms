<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OIDC Configuration for WSO2 Identity Server 7.1
    |--------------------------------------------------------------------------
    */

    'client_id' => env('OIDC_CLIENT_ID', 'Byl5vcwgughMnkHvU4UrP8JosB8a'),
    'client_secret' => env('OIDC_CLIENT_SECRET', 'qfc5RZsn7FR8PvmQlfa5TsTfzlxXu6LhCw50awMwwJIa'),
    'redirect_uri' => env('OIDC_REDIRECT_URI', 'https://learning.firs.gov.ng/davton/oidc/redirect'),
    // 'redirect_uri' => env('OIDC_REDIRECT_URI', env('APP_URL') . '/davton/oidc/redirect'),

    'authorize_url' => env('OIDC_AUTHORIZE_URL', 'https://sso.firs.gov.ng/oauth2/authorize'),
    'token_url' => env('OIDC_TOKEN_URL', 'https://sso.firs.gov.ng/oauth2/token'),
    'userinfo_url' => env('OIDC_USERINFO_URL', 'https://sso.firs.gov.ng/oauth2/userinfo'),
    'logout_url' => env('OIDC_LOGOUT_URL', 'https://sso.firs.gov.ng/oidc/logout'),

    'scopes' => env('OIDC_SCOPES', 'openid profile email'),
    'session_timeout' => env('OIDC_SESSION_TIMEOUT', 3600), // 1 hour

    /*
    |--------------------------------------------------------------------------
    | User Role Mapping
    |--------------------------------------------------------------------------
    */
    'role_mapping' => [
        'hr' => 'hr',
        'user' => 'staff',
        'admin' => 'admin',
        // Add more role mappings as needed
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard Redirects
    |--------------------------------------------------------------------------
    */
    'dashboard_redirects' => [
        'hr' => '/hr/dashboard',
        'user' => '/user/dashboard',
        'admin' => '/admin/dashboard',
        'default' => '/dashboard',
    ],
];
