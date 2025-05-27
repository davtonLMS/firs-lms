<?php

namespace App\Providers;

use App\Models\Role;
use App\User;
use Illuminate\Auth\Events\Registered;
use Aacotroneo\Saml2\Events\Saml2LoginEvent;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
//            Saml2LoginEvent::class,
        ],

        \SocialiteProviders\Manager\SocialiteWasCalled::class => [
            \SocialiteProviders\Zoho\ZohoExtendSocialite::class . '@handle',
        ],
    ];

//    protected $listen = [
//        \SocialiteProviders\Manager\SocialiteWasCalled::class => [
//            \SocialiteProviders\Zoho\ZohoExtendSocialite::class . '@handle',
//        ],
//    ];


    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }
}
