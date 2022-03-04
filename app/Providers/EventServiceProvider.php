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
            Saml2LoginEvent::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {


        Event::listen('Illuminate\Foundation\Support\Providers\Saml2LoginEvent', function (Saml2LoginEvent $event) {

            Log::info('app/Providers/EventServiceProvider.php');
            Log::info('saml2 Korede login');
            $messageId = $event->getSaml2Auth()->getLastMessageId();
            // Add your own code preventing reuse of a $messageId to stop replay attacks

            $user = $event->getSaml2User();

            dd("sso working");
            $userData = [
                'id' => $user->getUserId(),
                'attributes' => $user->getAttributes(),
                'assertion' => $user->getRawSamlAssertion()
            ];

            $inputs = [
                'sso_user_id'  => $user->getUserId(),
//                'username'     => self::getValue($user->getAttribute('http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name')),
                'email'        => self::getValue($user->getAttribute('http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name')),
                'firstname'   => self::getValue($user->getAttribute('http://schemas.microsoft.com/identity/claims/displayname')),
                'lastname'    => self::getValue($user->getAttribute('http://schemas.microsoft.com/identity/claims/displayname')),
                'password'     => Hash::make('anything'),
            ];

            $user = User::where('sso_user_id', $inputs['sso_user_id'])->where('email', $inputs['email'])->first();
            if(!$user){
//                $res = PortalUser::store($inputs);

                $insert = User::create(
                    [
                        'email' => $inputs['email'],
                        'firstname'=>$inputs['firstname'],
                        'lastname'=>$inputs['lastname'],
                        'sso_user_id'=>$inputs['sso_user_id'],
                        'role_id'=>Role::getId('staff'),
                        'password' => Hash::make($inputs['password']),
                    ]
                );

                if($insert){
//                    $user  = $res['data'];
                    Auth::guard('web')->login($insert);
                } else {
                    Log::info('SAML USER Error ');
                }
//
//                if($res['status'] == 'success'){
//                    $user  = $res['data'];
//                    Auth::guard('web')->login($user);
//                }else{
//                    Log::info('SAML USER Error '.$res['messages']);
//                }
            }else{
                Auth::guard('web')->login($user);
            }

        });

        parent::boot();

        //
    }
}
