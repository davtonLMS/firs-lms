<?php

//use Database\Seeders\CourseTypeSeeder;
use Database\Seeders\RouteSeeder;
//use Database\Seeders\ScormTypeSeeder;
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
//        $this->call(RouteSeeder::class);
        $this->call([
            RouteSeeder::class,
        ]);

//        $this->call(CategorySeeder::class);
    //    $this->call(PlanSeeder::class);
//        $this->call(RoleSeeder::class);
//        $this->call(StatusSeeder::class);
//        $this->call(SettingSeeder::class);
        $this->call(EmailSeeder::class);
//        $this->call(VideotypeSeeder::class);
//        $this->call(CourseAssignmentTypeSeeder::class);
//        $this->call(GenderSeeder::class);
//        $this->call(AccessSeeder::class);
//        $this->call(CountrySeeder::class);
//        $this->call(StateSeeder::class);
//        $this->call(CourseTypeSeeder::class);
//        $this->call(ScormTypeSeeder::class);
//        $this->call(CertificateSeeder::class);
        $this->call(EmailNotificationSeeder::class);
    }
}
