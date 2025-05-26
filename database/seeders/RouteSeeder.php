<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $routes = Route::getRoutes();

//        $allRouteNames = [];
//
//        foreach ($routes as $route) {
//            // Get route name safely
//            $name = $route->getName();
//
//            // Just collect the names (you can filter here if you want)
//            if ($name) {
//                $allRouteNames[] = $name;
//            }
//        }

// Output or inspect route names
//        dd($allRouteNames);

//        foreach ($routes as $name) {
//            if (Str::startsWith($name, 'tenant.hr.')) {
//                if($name != ""){
//                    DB::table('route')->updateOrInsert(['name' => $name, 'controller' => '']);
//                }
//            }
//        }


        foreach ($routes as $route) {
            $uri = $route->uri();
            $method = implode('|', $route->methods());
            $name = $route->getName();
            $action = $route->getActionName();


//            $name = Str::after($name, 'tenant.');
//
//            if (!$name || Str::startsWith($name, 'generated::')) {
//                continue;
//            }

            // Only include routes starting with 'hr.'
//            if (!Str::startsWith($name, 'hr.')) {
//                continue;
//            }
//
//            if($name == 'hr. '){
//                continue;
//            }
//            if($name == 'hr.'){
//                continue;
//            }


            // Optional: only include HR routes
//            if (str_starts_with($uri, 'hr')) {
//                if($name != ""){
//                    DB::table('route')->updateOrInsert(
//                        ['uri' => $uri, 'method' => $method], ['name' => $name, 'controller' => $action]
//                    );
//                }
//            }


            if (Str::startsWith($name, 'tenant.hr.')) {
                if($name != ""){
                    DB::table('route')->updateOrInsert(
                        ['uri' => $uri, 'method' => $method], ['name' => $name, 'controller' => $action]
                    );
                }
            }

        }








//        foreach (Route::getRoutes() as $route) {
//            $name = $route->getName();
//            if ($name !== null && trim($name) === 'tenant.hr.') {
//                log($route);
////                dd('Found empty-suffix route:', $route->uri());
//            }
//        }


//        foreach ($routes as $route) {
//            $uri = $route->uri();
//            $method = implode('|', $route->methods());
//            $name = $route->getName();
//            $action = $route->getActionName();
//
//
//            $name = Str::after($name, 'tenant.');
//
//            if (!$name || Str::startsWith($name, 'generated::')) {
//                continue;
//            }
//
//            // Only include routes starting with 'hr.'
//            if (!Str::startsWith($name, 'hr.')) {
//                continue;
//            }
//
//            if($name == 'hr. '){
//                continue;
//            }
//            if($name == 'hr.'){
//                continue;
//            }
//
//
//            // Optional: only include HR routes
//            if (str_starts_with($uri, 'hr')) {
//                if($name != ""){
//                    DB::table('route')->updateOrInsert(
//                        ['uri' => $uri, 'method' => $method], ['name' => $name, 'controller' => $action]
//                    );
//                }
//            }
//        }

    }
}
