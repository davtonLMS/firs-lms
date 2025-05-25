<?php

namespace Database\Seeders;

use CourseModeSeeder;
use EmailNotificationSeeder;
use EmailSeeder;
use Illuminate\Database\Seeder;
use UserSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(CourseModeSeeder::class);
        $this->call(UserSeeder::class);
        $this->call([RouteSeeder::class]);
        $this->call(EmailSeeder::class);
        $this->call(EmailNotificationSeeder::class);
    }
}
