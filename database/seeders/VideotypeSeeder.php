<?php

use App\Models\Videotype;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VideotypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = Videotype::where('slug','youtube')->first();
        if(!is_object($exist)){
            DB::table('videotype')->insert([
                'name' => 'Youtube',
                'slug' => 'youtube',
            ]);
        }


        $exist = Videotype::where('slug','vimeo')->first();
        if(!is_object($exist)){
            DB::table('videotype')->insert([
                'name' => 'Vimeo',
                'slug' => 'vimeo',
            ]);
        }

        $exist = Videotype::where('slug','sharepoint')->first();
        if(!is_object($exist)){
            DB::table('videotype')->insert([
                'name' => 'Sharepoint',
                'slug' => 'sharepoint',
            ]);
        }

        $exist = Videotype::where('slug','google')->first();
        if(!is_object($exist)){
            DB::table('videotype')->insert([
                'name' => 'Google',
                'slug' => 'google',
            ]);
        }

        $exist = Videotype::where('slug','sprout')->first();
        if(!is_object($exist)){
            DB::table('videotype')->insert([
                'name' => 'Sprout',
                'slug' => 'sprout',
            ]);
        }

    }
}
