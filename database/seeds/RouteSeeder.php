<?php

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
//use Symfony\Component\Routing\Route;
use Illuminate\Support\Facades\Route;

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
            $method = implode('|', $route->methods()); // e.g., GET|POST
            $name = $route->getName();
            $action = $route->getActionName();

            // Optional: only include HR routes
            if (str_starts_with($uri, 'hr')) {
                DB::table('route')->updateOrInsert(
                    ['uri' => $uri, 'method' => $method],
                    ['name' => $name, 'controller' => $action]
                );
            }
        }

    }
}
