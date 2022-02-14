<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->configureRateLimiting();
//        parent::boot();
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
        $this->mapTenantRoutes();
        $this->mapWebRoutes();

//        $this->mapTenantRoutes();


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
        Route::middleware(['web'])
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

        Route::domain($wild_domain)
            ->middleware('web')
            ->namespace($this->admin_namespace)
            ->group(base_path('routes/admin.php'));
    }

    protected function mapTenantRoutes()
    {

        $domain = '{slug}.' . config('app.domain');

        Route::domain($domain)
            ->middleware(['web', 'auth', 'domain'])
            ->namespace("$this->namespace")
            ->name('tenant.')
            ->group(base_path('routes/company.php'));


        $domain = '{slug}.lms.fcmb.com';

        Route::domain($domain)
            ->middleware(['web', 'auth', 'domain'])
            ->namespace("$this->namespace")
            ->name('tenant.')
            ->group(base_path('routes/company.php'));

    }


    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60);
        });
    }
}
