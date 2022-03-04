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
     * @return void
     */
    public function boot()
    {
        Event::listen('Aacotroneo\Saml2\Events\Saml2LoginEvent', function (\Aacotroneo\Saml2\Events\Saml2LoginEvent $event) {
            $messageId = $event->getSaml2Auth()->getLastMessageId();
            // Add your own code preventing reuse of a $messageId to stop replay attacks

            $user = $event->getSaml2User();



//            $userData = [
//                'id' => $user->getUserId(),
//                'attributes' => $user->getAttributes(),
//                'assertion' => $user->getRawSamlAssertion()
//            ];

//            dd($user->getAttributes());

            $ssoUserID = $user->getUserId();
            $firstname = $user->getAttribute('http://schemas.xmlsoap.org/ws/2005/05/identity/claims/givenname');
            $email = $user->getAttribute('http://schemas.xmlsoap.org/ws/2005/05/identity/claims/emailaddress');

//            $inputs = [
//                'sso_user_id'  => $user->getUserId(),
//                'email'        => $user->getAttribute('http://schemas.xmlsoap.org/ws/2005/05/identity/claims/emailaddress'),
//                'firstname'   => $user->getAttribute('http://schemas.microsoft.com/identity/claims/givenname'),
////                'password'     => Hash::make('anything'),
//            ];
            $hashedPassword = Hash::make('anything');
            $userLogin = User::where('sso_user_id', $ssoUserID)->where('email', $email)->first();
            if(!$userLogin){

                $userInsert = new User();
                $userInsert->email = $email;
                $userInsert->firstname = $firstname;
                $userInsert->sso_user_id = $ssoUserID;
                $userInsert->role_id = Role::getId('staff');
                $userInsert->password = $hashedPassword;

                $userInsert->save();
//                $insert = User::create(
//                    [
//                        'email' => $email,
//                        'firstname'=>$firstname,
//                        'sso_user_id'=>$ssoUserID,
//                        'role_id'=>Role::getId('staff'),
//                        'password' =>$hashedPassword
//                    ]
//                );

                if($userInsert){
//                    $user  = $res['data'];
                    Auth::guard('web')->login($userInsert);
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
                Auth::guard('web')->login($userLogin);
            }

        });
    }
}
