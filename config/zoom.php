<?php

return [
    'api_key' => env('ZOOM_CLIENT_KEY','Dk_GTFJhR5KrtpeFov1bnw'),
    'api_secret' => env('ZOOM_CLIENT_SECRET','tTsDbbgR31HcDLwb63xX5Wgh01Obf6bvcnTj'),
    'base_url' => 'https://api.zoom.us/v2/',
    'token_life' => 60 * 60 * 24 * 7, // In seconds, default 1 week
    'authentication_method' => 'jwt', // Only jwt compatible at present but will add OAuth2
    'max_api_calls_per_request' => '5' // how many times can we hit the api to return results for an all() request
];
