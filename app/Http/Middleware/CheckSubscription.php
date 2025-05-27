<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
        $subscription = $request->subscription;

        if(is_null($subscription))
        {
            session(['error'=>'Your subscription has expired, Please renew your subscription to access this feature.']);
            return back();
        }

        return $next($request);
    }
}
