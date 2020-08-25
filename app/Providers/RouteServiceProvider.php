<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';
    protected $admin_namespace = 'App\Http\Controllers\Admin';
    protected $hr_namespace = 'App\Http\Controllers\Hr';
    protected $staff_namespace = 'App\Http\Controllers\Staff';

    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        //

        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapAdminRoutes();

//        $this->mapWildRoutes();

        $this->mapWebRoutes();

        //
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));
    }

    protected function mapAdminRoutes()
    {
        $base_domain = config('app.domain');
        $domain = 'admin.'.$base_domain;

        Route::domain($domain)
            ->middleware('web')
            ->namespace($this->admin_namespace)
            ->group(base_path('routes/admin.php'));
    }

    protected function mapWildRoutes()
    {
        $base_domain = config('app.domain');
        $wild_domain = '{user}.'.$base_domain;

//        Route::group(['domain' => '{user}.leadingtraders.com.ng'], function () {
//            Route::get('/', function ($user) {
//                return 'You are visiting the sub-domain for user: '.$user;
//            });
//        });

//        Route::


//        if(config('app.env') == 'production'){
            Route::domain($wild_domain)
                ->middleware('web')
                ->namespace($this->admin_namespace)
                ->group(base_path('routes/admin.php'));
//        } else {
//            Route::domain('admin.themap.local')
//                ->middleware('web')
//                ->namespace($this->admin_namespace)
//                ->group(base_path('routes/admin.php'));
//        }
    }
}
