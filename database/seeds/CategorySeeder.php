<?php

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

//class CategorySeeder extends Seeder
//{
//    /**
//     * Run the database seeds.
//     *
//     * @return void
//     */
//    public function run()
//    {
//
//        $exist = Category::where('slug','product-updates')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'Product Updates',
//                'slug' => 'product-updates',
//                'group' => 'blog',
//            ]);
//        }
//
//        $exist = Category::where('slug','lms-use-cases')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'LMS Use Cases',
//                'slug' => 'lms-use-cases',
//                'group' => 'blog',
//            ]);
//        }
//
//        $exist = Category::where('slug','learning-stories')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'Learning Stories',
//                'slug' => 'learning-stories',
//                'group' => 'blog',
//            ]);
//        }
//
//        $exist = Category::where('slug','industry-insights')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'Industry Insights',
//                'slug' => 'industry-insights',
//                'group' => 'blog',
//            ]);
//        }
//
//        $exist = Category::where('slug','text')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'Text',
//                'slug' => 'text',
//                'group' => 'topic',
//            ]);
//        }
//
//        $exist = Category::where('slug','video')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'Video',
//                'slug' => 'video',
//                'group' => 'topic',
//            ]);
//        }
//
//        $exist = Category::where('slug','scorm')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'SCORM',
//                'slug' => 'scorm',
//                'group' => 'topic',
//            ]);
//        }
//
//        $exist = Category::where('slug','microsoft-team')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'Microsoft Team',
//                'slug' => 'microsoft-team',
//                'group' => 'webinar',
//            ]);
//        }
//
//        $exist = Category::where('slug','zoom')->first();
//        if(!is_object($exist)){
//            DB::table('category')->insert([
//                'name' => 'Zoom',
//                'slug' => 'zoom',
//                'group' => 'webinar',
//            ]);
//        }
//
//
//
//
//    }
//}
