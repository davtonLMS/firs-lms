<?php

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $count = Country::count();
        if($count == 0)
        {
            $sql = file_get_contents(database_path() . '/seeds/country.sql');
            DB::statement($sql);
        }

    }
}
