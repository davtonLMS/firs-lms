<?php

namespace Database\Seeders;

use App\Models\Scorm_type;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScormTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $exist = Scorm_type::where('slug','module')->first();
        if(!is_object($exist)){
            DB::table('scorm_type')->insert([
                'name' => 'Module',
                'slug' => 'module',
            ]);
        }

        $exist = Scorm_type::where('slug','standalone')->first();
        if(!is_object($exist)){
            DB::table('scorm_type')->insert([
                'name' => 'Standalone',
                'slug' => 'standalone',
            ]);
        }
    }
}
