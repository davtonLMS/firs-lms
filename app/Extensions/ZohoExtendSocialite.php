<?php

namespace App\Extensions;

use SocialiteProviders\Manager\SocialiteWasCalled;

class ZohoExtendSocialite
{
    public function __invoke($socialite)
    {
        $provider = new \App\Services\ZohoProvider(
            request(),
            config('services.zoho.client_id'),
            config('services.zoho.client_secret'),
            config('services.zoho.redirect')
        );

        return $socialite->extend('zoho', function () use ($provider) {
            return $provider;
        });
    }
}

