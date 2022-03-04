<?php

namespace App\Providers;

//use Aacotroneo\Saml2\Events\Saml2LoginEvent;
use App\Models\Role;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class SAML2ServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Event::listen('Aacotroneo\Saml2\Events\Saml2LoginEvent', function (\Aacotroneo\Saml2\Events\Saml2LoginEvent $event) {
            $messageId = $event->getSaml2Auth()->getLastMessageId();
            // Add your own code preventing reuse of a $messageId to stop replay attacks

            $user = $event->getSaml2User();



            $userData = [
                'id' => $user->getUserId(),
                'attributes' => $user->getAttributes(),
                'assertion' => $user->getRawSamlAssertion()
            ];

            dd($userData);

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
    }
}
