<?php

namespace App\Helpers;

use App\Models\Access_routes;
use App\Models\Route as Pageroutes;
use App\User;
use Illuminate\Support\Facades\Route;


class AccessControl
{
    /**
     */
    public function setPermissions(User $user)
    {

        $permission_array = array();
        $role = $user->role;

        if (is_object($role->accessRoles)) {
            foreach ($role->accessRoles as $item) {
                $routes = Access_routes::where('access_id', $item->access_id)->get();

                if (is_object($routes)) {
                    foreach ($routes as $key) {
                        if (is_object($key->route))
                            array_push($permission_array, $key->route->name . '@' . $key->route->method);
                    }
                }
            }
        }

        session(['role_permissions' => $permission_array]);
    }

    public function setUserPermissions(User $user)
    {

        $permission_array = array();
        $access_modules = $user->accessPaths;

        if (is_object($access_modules)) {
            foreach ($access_modules as $item) {
                $routes = Access_routes::where('access_id', $item->access_id)->get();

                if (is_object($routes)) {
                    foreach ($routes as $key) {
                        if (is_object($key->route)) {
                            array_push($permission_array, $key->route->name . '@' . $key->route->method);
                        }
                    }
                }
            }
        }

        session(['user_permissions' => $permission_array]);
    }

    //    public function setUserPermissions(User $user)
//    {
//
//        $permission_array = array();
//        $access_modules = $user->accessPaths;
//
//        if(is_object($access_modules)){
//            foreach ($access_modules as $item)
//            {
//                $routes = Access_routes::where('access_id',$item->access_id)->get();
//
//                if(is_object($routes)){
//                    foreach ($routes as $key) {
//                        if(is_object($key->route)){
//                            array_push($permission_array, $key->route->name.'@'.$key->route->method);
//                        }
//                    }
//                }
//            }
//        }
//
//        session(['user_permissions'=>$permission_array]);
//    }

    public function updateRoutes($routepath = '')
    {

        $permission_ids = []; // an empty array of stored permission IDs
        // iterate though all routes

        foreach (Route::getRoutes()->getRoutes() as $key => $route) {

            // get route action
            $action = $route->getActionname();
            //$path = $route

            // separating controller and method
            $_action = explode('@', $action);

            $controller = $_action[0];
            if ($routepath != '') {
                $check_string = "App\Http\Controllers\\" . ucfirst($routepath);
            } else {
                $check_string = "App\Http\Controllers\Admin";
            }


            if (strpos($controller, $check_string) !== false) {

                $method = end($_action);

                $name = explode($check_string . '\\', $controller);

                // check if this permission is already exists
                $permission_check = Pageroutes::where('controller', $controller)
                    ->where('method', $method)
                    ->first();

                if (!$permission_check) {
                    $permission = new Pageroutes();
                    $permission->name = $name[1];
                    $permission->controller = $controller;
                    $permission->method = $method;
                    $permission->save();
                    // add stored permission id in array
                    $permission_ids[] = $permission->id;
                }

            }
        }
    }

}
