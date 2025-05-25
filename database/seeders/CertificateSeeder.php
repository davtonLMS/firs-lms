<?php

use App\Models\Certificate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CertificateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = Certificate::where('slug','default')->first();
        if(!is_object($exist)){
            DB::table('certificate')->insert([
                'name' => 'Default',
                'slug' => 'default',
            ]);
        }

        $exist = Certificate::where('slug','style-a')->first();
        if(!is_object($exist)){
            DB::table('certificate')->insert([
                'name' => 'Style A',
                'slug' => 'style-a',
            ]);
        }

        $exist = Certificate::where('slug','style-b')->first();
        if(!is_object($exist)){
            DB::table('certificate')->insert([
                'name' => 'Style B',
                'slug' => 'style-b',
            ]);
        }

    }
}
