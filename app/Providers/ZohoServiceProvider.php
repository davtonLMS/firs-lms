<?php

namespace App\Providers;

use SocialiteProviders\Manager\SocialiteWasCalled;
use App\Extensions\ZohoExtendSocialite;

class ZohoServiceProvider extends \Illuminate\Support\ServiceProvider
{
    public function boot(SocialiteWasCalled $socialiteWasCalled)
    {
        $socialiteWasCalled->extendSocialite('zoho', ZohoExtendSocialite::class);
    }
}
