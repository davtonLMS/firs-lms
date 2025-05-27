<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
//        URL::forceScheme('https');

//        if (app()->environment('production')) {
//            URL::forceScheme('https');
//        }

        Validator::extend('single_word', function ($attribute, $value, $parameters, $validator) {
            return is_string($value) && ! preg_match('/\s/u', $value);
        });


        // Dynamically set LDAP connection settings based on the sub-domain
        $host = request()->getHost();
        $subDomain = explode('.', $host)[0];
        $this->setLdapConfiguration($subDomain);
    }


    protected function setLdapConfiguration($subDomain)
    {

        // Set the default LDAP connection based on the sub-domain
        switch ($subDomain) {
            case 'dway':
                Config::set('adldap.connections.default.hosts',explode(' ', env('LDAP_HOST_COMPANY1')));
                Config::set('adldap.connections.default.port', env('LDAP_PORT_COMPANY1'));
                Config::set('adldap.connections.default.base_dn', env('LDAP_BASE_DN_COMPANY1'));
                Config::set('adldap.connections.default.username', env('LDAP_USERNAME_COMPANY1'));
                Config::set('adldap.connections.default.password', env('LDAP_PASSWORD_COMPANY1'));
                break;

            case 'company2':
                Config::set('adldap.connections.default.hosts', explode(' ', env('LDAP_HOST_COMPANY1')));
                Config::set('adldap.connections.default.port', env('LDAP_PORT_COMPANY2'));
                Config::set('adldap.connections.default.base_dn', env('LDAP_BASE_DN_COMPANY2'));
                Config::set('adldap.connections.default.username', env('LDAP_USERNAME_COMPANY2'));
                Config::set('adldap.connections.default.password', env('LDAP_PASSWORD_COMPANY2'));
                break;

            default:
                // Set a default connection if needed
                break;
        }
    }
}
