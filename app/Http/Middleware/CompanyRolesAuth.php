<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CompanyRolesAuth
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
        // get user role permissions
        $permissions = session('user_permissions');

        // get requested action
        $actionName = class_basename($request->route()->getActionname());

        //check if actionName is in permissions stored in session
        //if it exists, run through auth, if not allow user access
        if(is_array($permissions) && count($permissions) > 0){

            var_dump($permissions);
            var_dump($actionName);
            exit;

            //route exists in system's permission
            //check if role has access
            if(in_array($actionName, $permissions)){
                return $next($request);
            } else {
                session(['error'=>'Unauthorized Access']);
                return back();
            }
        } else {
            //route is not in system permission list
            //this means the route is open to all categories of roles

            return $next($request);
        }

        // none authorized request
    }
}
