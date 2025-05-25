<?php

namespace Database\Seeders;

use Database\Seeders\CourseModeSeeder;
use Database\Seeders\EmailNotificationSeeder;
use Database\Seeders\EmailSeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            CourseModeSeeder::class,
            UserSeeder::class,
            RouteSeeder::class,
            EmailSeeder::class,
            EmailNotificationSeeder::class,
        ]);
    }
}
