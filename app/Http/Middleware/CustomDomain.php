<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Support\Facades\View;

class CustomDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $domain = $request->getHost();
        $sub = explode('.', $domain)[0];

        if($sub != 'admin')
        {
            $tenant = Company::where('domain', $sub)->first();

            $subscription = $tenant->currentSubscription();

            if(is_object($tenant)){
                // Append domain and tenant to the Request object
                // for easy retrieval in the application.
                $request->merge([
                    'company' => true,
                    'subscription' => $subscription,
                    'tenant' => $tenant
                ]);

                // Share tentant data with your views for easier
                // customization across the board
//            View::share('tenantColor', $tenant->color);
//            View::share('tenantName', $tenant->name);

            } else {
                $request->merge(['company' => false]);
            }
        }

        return $next($request);
    }
}
