<?php

use Database\Seeders\RouteSeeder;
use Illuminate\Database\Seeder;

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
