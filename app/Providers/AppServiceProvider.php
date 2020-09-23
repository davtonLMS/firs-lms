<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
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
//        if (config('app.env') === 'production') {
//            $request = new Request();
//            $scheme = $request->getScheme();
//            if ($scheme == 'http'){
//                URL::forceScheme('https');
//            }
//        }
    }
}
