<?php

use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $count = State::count();
        if($count == 0)
        {
            $sql = file_get_contents(database_path() . '/seeds/state.sql');
            DB::statement($sql);
        }
    }
}
