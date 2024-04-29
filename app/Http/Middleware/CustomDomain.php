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

        if ($domain == "lms.fcmb.com") {
            $tenant = Company::where('domain', 'fcmblms')->first();

            if (is_object($tenant)) {
                $request->merge([
                    'company' => true, 'subscription' => $tenant->currentSubscription(), 'tenant' => $tenant
                ]);
            } else {
                $request->merge(['company' => false]);
            }

        } elseif ($domain == "lms.providusbank.com") {
            $tenant = Company::where('domain', 'providusacademy')->first();

//            log($tenant);

            if (is_object($tenant)) {
                $request->merge([
                    'company' => true, 'subscription' => $tenant->currentSubscription(), 'tenant' => $tenant
                ]);
            } else {
                $request->merge(['company' => false]);
            }

        } elseif ($domain == "lms.armacademy.com.ng") {
            $tenant = Company::where('domain', 'armacademy')->first();

//            log($tenant);

            if (is_object($tenant)) {
                $request->merge([
                    'company' => true, 'subscription' => $tenant->currentSubscription(), 'tenant' => $tenant
                ]);
            } else {
                $request->merge(['company' => false]);
            }

        } else {

            if ($sub != 'admin') {
                $tenant = Company::where('domain', $sub)->first();

                if (is_object($tenant)) {
                    // Append domain and tenant to the Request object for easy retrieval in the application.
                    $request->merge([
                        'company' => true, 'subscription' => $tenant->currentSubscription(), 'tenant' => $tenant
                    ]);

                } else {
                    //check if tenant is fcmb
                    $request->merge(['company' => false]);
                }
            }

            }

        return $next($request);
    }
}
