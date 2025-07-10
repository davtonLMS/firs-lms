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

        $domain = $request->getHost(); // e.g. org1.yourapp.com or customdomain.com
        $sub = explode('.', $domain)[0];

        $excluded = ['admin', 'www']; // configurable ignored subdomains

        // 1. Try custom domain first
        $company = Company::where('custom_domain', $domain)->first();

        // 2. If not custom and subdomain is allowed, try subdomain match
        if (!$company && !in_array($sub, $excluded)) {
            $company = Company::where('domain', $sub)->first();
        }

        // 3. Merge tenant data into request
        if ($company) {
            $request->merge([
                'company' => true,
                'subscription' => $company->currentSubscription(),
                'tenant' => $company
            ]);
        } else {
            $request->merge(['company' => false]);
        }


        // $domain = $request->getHost();
        // $sub = explode('.', $domain)[0];

        // $company = Company::where('custom_domain', $domain)->first();


        // if(!is_object($company)) {
        //     if ($sub != 'admin') {
        //         $company = Company::where('domain', $sub)->first();
        //     }
        // }

        // if(is_object($company)){
        //     $request->merge(['company'=>true,'subscription'=>$company->currentSubscription(),'tenant'=>$company]);
        // } else {
        //     $request->merge(['company' => false]);
        // }

        //
        //        if ($domain == "lms.fcmb.com") {
        //            $tenant = Company::where('domain', 'fcmblms')->first();
        //
        //            if (is_object($tenant)) {
        //                $request->merge([
        //                    'company' => true, 'subscription' => $tenant->currentSubscription(), 'tenant' => $tenant
        //                ]);
        //            } else {
        //                $request->merge(['company' => false]);
        //            }
        //
        //        }
        //
        //        if ($domain == "lms.providusbank.com") {
        //            $tenant = Company::where('domain', 'providusacademy')->first();
        //
        //            if (is_object($tenant)) {
        //                $request->merge([
        //                    'company' => true, 'subscription' => $tenant->currentSubscription(), 'tenant' => $tenant
        //                ]);
        //            } else {
        //                $request->merge(['company' => false]);
        //            }
        //
        //        }
        //
        //        if ($domain == "lms.armacademy.com.ng") {
        //            $tenant = Company::where('domain', 'armacademy')->first();
        //
        //            if (is_object($tenant)) {
        //                $request->merge([
        //                    'company' => true, 'subscription' => $tenant->currentSubscription(), 'tenant' => $tenant
        //                ]);
        //            } else {
        //                $request->merge(['company' => false]);
        //            }
        //
        //
        //        } else {
        //
        //            if ($sub != 'admin') {
        //                $tenant = Company::where('domain', $sub)->first();
        //
        //                if (is_object($tenant)) {
        //                    // Append domain and tenant to the Request object for easy retrieval in the application.
        //                    $request->merge([
        //                        'company' => true, 'subscription' => $tenant->currentSubscription(), 'tenant' => $tenant
        //                    ]);
        //
        //                } else {
        //                    //check if tenant is fcmb
        //                    $request->merge(['company' => false]);
        //                }
        //            }
        //
        //        }

        return $next($request);
    }
}
