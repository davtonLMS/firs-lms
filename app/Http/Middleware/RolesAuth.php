<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RolesAuth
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
            if(Auth::user()->role->slug =='super-admin')
            {
//                session(['success'=>'access granted to Super Admin']);
                return $next($request);
            }
        } else {
            //logout any user without a role
            dd("logout any user without a role");
            session(['error'=>'Unauthorized access']);
            Auth::logout();
        }
        // get user role permissions
        $permissions = session('role_permissions');

        // echo json_encode($permissions);exit;
        if(is_null($permissions)){
            session(['error'=>'Please login here...']);
            \Auth::logout();
            return redirect('/login');
        }
        //get stored system permission from session
        $system_permission = session('all_permits');

        // get requested action
        $actionName = class_basename($request->route()->getActionname());

        //check if actionName is in permissions stored in session
        //if it exists, run through auth, if not allow user access
        if(in_array($actionName, $system_permission)){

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
//        session(['error'=>'Unauthorized Page']);
//        return back();
    }
}
