<?php

return [
    'base_url' => 'https://graph.microsoft.com/v1.0/',
    'client_id' => 'e113d883-6e9d-4be2-b3fa-16f427494d52',
    'client_secret' => '0outk27c07KQS1R0U-Xw__O.RA~3Avme7O',
    'application_secret' => 'm.W2FrEQk~q6e86eHd._YqLyxbZNq34v~v',
    'application_password' => 'm.W2FrEQk~q6e86eHd._YqLyxbZNq34v~v',
    'tenant_id' => '7aecadf6-b711-4870-8eb9-bbcfb14876d0',
    'token_endpoint_v2' => 'https://login.microsoftonline.com/common/oauth2/v2.0/token',
    'token_endpoint_v1' => 'https://login.microsoftonline.com/common/oauth2/token',
    'graph_api_endpoint' => 'https://graph.microsoft.com',

    'token_life' => 60 * 60 * 24 * 7, // In seconds, default 1 week
    'authentication_method' => 'jwt', // Only jwt compatible at present but will add OAuth2
    'max_api_calls_per_request' => '5', // how many times can we hit the api to return results for an all() request


    'OAUTH_APP_ID' => 'e113d883-6e9d-4be2-b3fa-16f427494d52',
    'OAUTH_APP_PASSWORD' => 'm.W2FrEQk~q6e86eHd._YqLyxbZNq34v~v',
    'OAUTH_REDIRECT_URI' => 'https://admin.davton.local/graphcallback',
//    'OAUTH_SCOPES'  =>  'onlinemeetings.read onlinemeetings.readwrite',
//    'OAUTH_SCOPES'  =>  'onlinemeetings',
//    'OAUTH_SCOPES'  =>  'https://graph.microsoft.com/OnlineMeetings.Read https://graph.microsoft.com/OnlineMeetings.ReadWrite',
//    'OAUTH_SCOPES'  =>  'https://graph.microsoft.com/.default',
    'OAUTH_SCOPES' => 'openid profile offline_access user.read mailboxsettings.read calendars.readwrite',
    'OAUTH_AUTHORITY' => 'https://login.microsoftonline.com/common',
    'OAUTH_AUTHORIZE_ENDPOINT'=>'/oauth2/v2.0/authorize',
    'OAUTH_TOKEN_ENDPOINT'=>'/oauth2/v2.0/token',
];
