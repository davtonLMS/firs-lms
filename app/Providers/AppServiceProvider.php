<?php

namespace App\Providers;

use Illuminate\Http\Request;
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
    }
}
