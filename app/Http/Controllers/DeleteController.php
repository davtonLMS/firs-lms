<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\User;
use Illuminate\Http\Request;

class DeleteController extends Controller
{

    public function __construct() {}


    public function index($table, $id)
    {
        // dd($table, $id, "here");


        if ($table == 'users')
        {

            $table = 'App\User';
        }
        else{

            if ($table == 'learning_path_staff') {
                $table = 'App\Models\\' . ucfirst($table);
                $model = $table::find($id);
                if ($model) {
                    $user_id = $model->user_id;
                    $learning_path_id = $model->learning_path_id;
                    $Coursetable = 'App\Models\\' . ucfirst('Course_user');
                    $course_user =  $Coursetable::where('user_id', $user_id)->where('learning_path_id', $learning_path_id)->delete();
                    
                    $destroy = $table::destroy($id);
                }
                return back();
            }
            $table = 'App\Models\\' . ucfirst($table);
        }
        $model = $table::find($id);
        if ($model) {
            $destroy = $table::destroy($id);
        }

        session(['success' => 'Record deleted!']);

        return back();
    }

    public function company($id)
    {

        //delete users first
        $deletedRows = User::where("company_id", $id)->delete();
        //        $deletedRows = Flight::where('active', 0)->delete();
        //        $deleteUsers = User::where("company_id", $id)->delete();

        $company = Company::find($id);
        $company->delete();

        session(['success' => 'Company and users deleted!']);

        return back();
    }

    public function companydel(Request $request)
    {

        // return $request->all();
        //delete users first
        // return "success";
        $ids = $request->ids;
        foreach ($ids as $id) {
            $deletedRows = User::where("company_id", $id)->delete();
            //        $deletedRows = Flight::where('active', 0)->delete();
            //        $deleteUsers = User::where("company_id", $id)->delete();

            $company = Company::find($id);
            $company->delete();
        }


        // session(['success' => 'Company and users deleted!']);

        return "success";
    }


    public function soft($table, $id)
    {

        if ($table == 'users')
            $table = 'App\User';
        else
            $table = 'App\Models\\' . ucfirst($table);

        $model = $table::find($id);
        if ($model) {
            $model->deleted_at = date('Y-m-d H:i:s');
            $model->save();
        }


        session(['success' => 'Record deleted!']);

        return back();
    }

    public static function DeleteCourseUser($table, $id)
    {
        $table = 'App\Models\\' . ucfirst($table);
        $model = $table::find($id);
        if ($model) {
            $user_id = $model->user_id;
            $learning_path_id = $model->learning_path_id;
            $Coursetable = 'App\Models\\' . ucfirst('Course_user');
            $course_user =  $Coursetable::where('user_id', $user_id)->where('learning_path_id', $learning_path_id)->delete();
        }
       return "deleted";
    }
}
