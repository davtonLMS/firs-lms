<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Company;
use App\Models\Course_company;
use App\Models\Department;
use App\Models\Device;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Setting;
use Illuminate\Http\Request;


use Validator;

use App\Models\Card;
use App\Models\Transaction;
use App\Models\Status;
use App\User;



class DataController extends Controller
{

    /**
     * Call the parent construct
     */
    public function __construct()
    {
    }


    /**
     * checks if user's current loan status
     */
    public function getUserDepartment($user_id)
    {

        $user = User::find($user_id);
        $company = $user->company;

        if(!is_object($company))
        {
            $error_data['status'] = false;
            $error_data['msg'] = 'Company does not exist';
            return response()->json($error_data, 401);
        }


        $department = Department::where('company_id',$company->id)->get();

        if(is_object($department)){
            $data['status'] = true;
            $data['data'] = array();
            $data['data']['department'] = array();
            $data['data']['user'] = $user;
            foreach ($department as $key) {
                # code...
                array_push($data['data']['department'],
                    array('id'=>$key->id,
                        'name'=>$key->name));
            }
            $status = 200;
        } else {
            $data['status'] = false;
            $data['data'] = [];

            $status = 200;
        }


        return response()->json($data, 200);
    }

    public function getGroupDetails($group_id)
    {

        $group = Group::find($group_id);
        $company = $group->company;

        if(!is_object($company))
        {
            $error_data['status'] = false;
            $error_data['msg'] = 'Company does not exist';
            return response()->json($error_data, 401);
        }


        $courses = Course_company::where('company_id',$company->id)
            ->has('course')
            ->get();

        if(is_object($courses)){
            $data['status'] = true;
            $data['data'] = array();
            $data['data'] = array();
            foreach ($courses as $key) {
                # code...
                array_push($data['data'],
                    array('id'=>$key->course->id,
                        'name'=>$key->course->name));
            }
            $status = 200;
        } else {
            $data['status'] = false;
            $data['data'] = [];

            $status = 200;
        }


        return response()->json($data, 200);
    }

    public function getGender()
    {

        $gender = Gender::all();

        if(is_object($gender)){
            $data['status'] = true;
            $data['data'] = array();
            foreach ($gender as $key) {
                # code...
                array_push($data['data'],
                    array('id'=>$key->id,
                        'name'=>$key->name));
            }
            $status = 200;
        } else {
            $data['status'] = false;
            $data['data'] = [];

            $status = 200;
        }


        return response()->json($data, 200);
    }

}
