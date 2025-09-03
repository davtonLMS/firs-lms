<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
        $user = Auth::user();
        if(is_object($user->role)){
            $role = $user->role->slug;
//            dd($role);

            $response = $next($request);
//            dd($response);

            $response->header('Cache-Control', 'no-cache, no-store, must-revalidate');
            $response->header('Pragma', 'no-cache');
            $response->header('Expires', ' 0 ');

            if($role == 'hr') {
                return $response;
            } else {
                $company = $request->tenant;
                $name = $request->route()->getName();
//                $method = implode('|', $route->methods());
//                $name = $route->getName();
                $action = $request->route()->getActionName();

                $hasAccess = DB::table('access_user')
                    ->where('user_id', $user->id)
                    ->where('company_id', $company->id)
//                    ->where('route_name', $name)
                    ->where('controller', $action)
                    ->exists();

                if (!$hasAccess) {
                    session(['error'=>'Access to page denied!']);
                    return redirect()->back()->with('error', 'Access to page denied!');
                }

                return $next($request);
            }


        }

        session(['error'=>'Access to page denied!']);
        return redirect('/logout?access=deny');
    }
}
