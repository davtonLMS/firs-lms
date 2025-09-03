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

        foreach ($routes as $route) {
            $uri = $route->uri();
            $method = implode('|', $route->methods());
            $name = $route->getName();
            $action = $route->getActionName();

            if (Str::startsWith($name, 'tenant.hr.')) {
                if($name != ""){
                    DB::table('route')->updateOrInsert(
                        ['uri' => $uri, 'method' => $method], ['name' => $name, 'controller' => $action]
                    );
                }
            }

        }
    }
}
