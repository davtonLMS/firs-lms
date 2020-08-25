<?php

return [
    'base_url' => 'https://graph.microsoft.com/v1.0/',
    'client_id' => 'e113d883-6e9d-4be2-b3fa-16f427494d52',
    'client_secret' => '0outk27c07KQS1R0U-Xw__O.RA~3Avme7O',
    'tenant_id' => '7aecadf6-b711-4870-8eb9-bbcfb14876d0',
    'token_endpoint_v2' => 'https://login.microsoftonline.com/common/oauth2/v2.0/token',
    'token_endpoint_v1' => 'https://login.microsoftonline.com/common/oauth2/token',
    'graph_api_endpoint' => 'https://graph.microsoft.com',
    'token_life' => 60 * 60 * 24 * 7, // In seconds, default 1 week
    'authentication_method' => 'jwt', // Only jwt compatible at present but will add OAuth2
    'max_api_calls_per_request' => '5' // how many times can we hit the api to return results for an all() request
];
