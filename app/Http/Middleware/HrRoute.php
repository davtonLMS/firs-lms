<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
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

            $response = $next($request);

            $response->header('Cache-Control', 'no-cache, no-store, must-revalidate');
            $response->header('Pragma', 'no-cache');
            $response->header('Expires', ' 0 ');

            if($role == 'hr') {
//                $response = $next($request);
//
//                $response->header('Cache-Control', 'no-cache, no-store, must-revalidate');
//                $response->header('Pragma', 'no-cache');
//                $response->header('Expires', ' 0 ');

                return $response;
            } else {
//                $currentRoute = $request->route()->uri(); // gets current route URI like 'hr/staff/add'
                $company = $request->tenant;

                $name = $request->route()->getName();
                $action = $request->route()->getActionName();

                $name = Str::after($name, 'tenant.');

                $hasAccess = \DB::table('access_user')
                    ->where('user_id', $user->id)
                    ->where('company_id', $company->id)
                    ->where('route_name', $name)
                    ->exists();

                if (!$hasAccess) {
//                    return response()->json(['message' => 'Unauthorized access to route'], 403);
                    session(['error'=>'Access to page denied!']);
                    return redirect('/logout?access=deny');
                }

                return $next($request);
            }


        }

        session(['error'=>'Access to page denied!']);
        return redirect('/logout?access=deny');
    }



//    public function handle(Request $request, Closure $next)
//    {
//        $user = Auth::user();
//
//        // Example: You store permissions in a table like `route_permissions`
//        // with columns: user_id | route_name (e.g., 'hr/staff/add')
//
//        $currentRoute = $request->route()->uri(); // gets current route URI like 'hr/staff/add'
//        $company = $request->tenant;
//
//        $hasAccess = \DB::table('access_user')
//            ->where('user_id', $user->id)
//            ->where('company_id', $company->id)
//            ->where('route_name', $currentRoute)
//            ->exists();
//
//        if (!$hasAccess) {
//            return response()->json(['message' => 'Unauthorized access to route'], 403);
//        }
//
//        return $next($request);
//    }
}
