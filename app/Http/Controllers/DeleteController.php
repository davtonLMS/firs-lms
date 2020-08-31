<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class DeleteController extends Controller{

    public function __construct(){
    }


    public function index($domain, $table, $id)
    {

        if($table == 'users')
            $table = 'App\User';
        else
            $table = 'App\Models\\'.ucfirst($table);


        $model = $table::find($id);
        if($model){
            $destroy = $table::destroy($id);
        }

        session(['success'=>'Record deleted!']);

        return back();
    }


    public function soft($table, $id)
    {

        if($table == 'users')
            $table = 'App\User';
        else
            $table = 'App\Models\\'.ucfirst($table);

        $model = $table::find($id);
        if($model){
            $model->deleted_at = date('Y-m-d H:i:s');
            $model->save();
        }


        session(['success'=>'Record deleted!']);

        return back();
    }

}
