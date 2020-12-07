<?php

return [
    'base_url' => 'https://graph.microsoft.com/v1.0/',

    'client_id' => '4d7cc198-b121-462f-928f-f844b7d998fc',
    'tenant_id' => '7844335e-f46d-4315-b190-d24b61c8534d',
    'object_id' => '8b289814-c03f-4579-b4f7-e4eee66396d4',
    'client_secret' => '71yjQ5G3z.RFdh3etUIh6V46.--~J8UAWS',

//    'token_endpoint_v2' => 'https://login.microsoftonline.com/common/oauth2/v2.0/token',
//    'token_endpoint_v1' => 'https://login.microsoftonline.com/common/oauth2/token',
    'graph_api_endpoint' => 'https://graph.microsoft.com',

    'token_life' => 60 * 60 * 24 * 7, // In seconds, default 1 week
    'authentication_method' => 'jwt', // Only jwt compatible at present but will add OAuth2
    'max_api_calls_per_request' => '5', // how many times can we hit the api to return results for an all() request


    'OAUTH_REDIRECT_URI' => 'https://admin.davton.local/webinar',
    'OAUTH_AUTHORITY' => 'https://login.microsoftonline.com/common',
    'OAUTH_AUTHORIZE_ENDPOINT'=>'/oauth2/v2.0/authorize',
    'OAUTH_TOKEN_ENDPOINT'=>'/oauth2/v2.0/token',
];
