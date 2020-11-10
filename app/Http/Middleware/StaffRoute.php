<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StaffRoute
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

        if(is_object(Auth::user()->role)){
            $role = Auth()->user()->role->slug;
            if($role == 'staff') {
                return $next($request);
            }
        }

        session(['error'=>'Access to page denied!']);
        return redirect('/logout?access=deny');
    }
}
