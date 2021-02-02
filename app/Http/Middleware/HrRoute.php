<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class HrRoute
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
            if($role == 'hr') {
                $response = $next($request);

                $response->header('Cache-Control', 'no-cache, no-store, must-revalidate');
                $response->header('Pragma', 'no-cache');
                $response->header('Expires', ' 0 ');

                return $response;
            }
        }

        session(['error'=>'Access to page denied!']);
        return redirect('/logout?access=deny');
    }
}
