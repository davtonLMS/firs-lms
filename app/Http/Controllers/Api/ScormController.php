<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Company;
use App\Models\Course_company;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Device;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Learning_path_course;
use App\Models\Learning_path_staff;
use App\Models\Scorm_log;
use App\Models\Setting;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Validator;

use App\Models\Card;
use App\Models\Transaction;
use App\Models\Status;
use App\User;



class ScormController extends Controller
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
    public function saveLog(Request $request)
    {

        $log = json_decode($request->input('data'));
        $user_id = $request->input('userId');
        $course_id = $request->input('courseId');
        $module_id = $request->input('moduleId');
        $session = $request->input('session');
        $status = $request->input('status');

        if($status == 'end'){
            //log quiz_result
        }

//        dd($log);

        foreach ($log as $key => $value){

            $scorm_log = new Scorm_log();
            $scorm_log->user_id = $user_id;
            $scorm_log->course_id = $course_id;
            $scorm_log->module_id = $module_id;
            $scorm_log->key = $key;
            $scorm_log->value = $value;
            $scorm_log->session = $session;
            $scorm_log->save();

            if ($key == 'cmi.core.lesson_status') {
//                $scorm_log = new Scorm_log();
//                $scorm_log->user_id = $user_id;
//                $scorm_log->course_id = $course_id;
//                $scorm_log->module_id = $module_id;
//                $scorm_log->session = $session;
//                $scorm_log->key = $key;
//                $scorm_log->value = $value;
//                $scorm_log->save();

                if ($value == "passed" || $value == "completed") {

                    $course_user = Course_user::where('course_id', $course_id)
                        ->where('user_id', $user_id)
                        ->has('course')
                        ->orderBy('id', 'desc')
                        ->first();

                    if ($course_user->status->slug == "completed") {

                        $updatedCourseUser = updateMarkScormCourse($course_user);

                        return response()->json(['status' => true], 200);

                        //update course_user
                    } else {


                        $updatedCourseUser = markScormCourse($course_user);

                        //generate certificate
                        $company = Company::find($course_user->company_id);
                        generateCertificate($company, $updatedCourseUser);

                        return response()->json(['status' => true], 200);
                    }


                }
            }



            if(12 ==123) {


                if ($key == 'cmi.core.score.min' && $value == '0') {
                    $scorm_log = Scorm_log::where(
                        ['key' => $key,
                            'user_id' => $user_id,
                            'course_id' => $course_id,
                            'session' => $session,
                            'value' => $value])->first();

                    if (!is_object($scorm_log)) {
                        $scorm_log = new Scorm_log();
                        $scorm_log->user_id = $user_id;
                        $scorm_log->course_id = $course_id;
                        $scorm_log->module_id = $module_id;
                        $scorm_log->key = $key;
                        $scorm_log->value = $value;
                        $scorm_log->session = $session;
                        $scorm_log->save();
                    }
                }

//            if($key == 'cmi.core.score.raw' && $value == 0){
//
//                $scorm_log = Scorm_log::where(
//                    ['key' =>  $key,
//                        'user_id' =>  $user_id,
//                        'course_id' =>  $course_id,
//                        'session' =>  $session,
//                        'value' => $value])->first();
//
//                if(!is_object($scorm_log)){
//                    $scorm_log = new Scorm_log();
//                    $scorm_log->user_id = $user_id;
//                    $scorm_log->course_id = $course_id;
//                    $scorm_log->module_id = $module_id;
//                    $scorm_log->key = $key;
//                    $scorm_log->value = $value;
//                    $scorm_log->session = $session;
//                    $scorm_log->save();
//                }
//            }

                if ($key == 'cmi.core.score.raw') {

//                $scorm_log = Scorm_log::where(
//                    ['key' =>  $key,
//                        'user_id' =>  $user_id,
//                        'course_id' =>  $course_id,
//                        'session' =>  $session,
//                        'value' => $value])->first();

//                if(!is_object($scorm_log)){
                    $scorm_log = new Scorm_log();
                    $scorm_log->user_id = $user_id;
                    $scorm_log->course_id = $course_id;
                    $scorm_log->module_id = $module_id;
                    $scorm_log->key = $key;
                    $scorm_log->value = $value;
                    $scorm_log->session = $session;
                    $scorm_log->save();
//                }
                }
//            if($key == 'cmi.core.score.raw' && $value != 0){
//
//                $scorm_log = Scorm_log::where(
//                    ['key' =>  $key,
//                        'user_id' =>  $user_id,
//                        'course_id' =>  $course_id,
//                        'session' =>  $session,
//                        'value' => $value])->first();
//
//                if(!is_object($scorm_log)){
//                    $scorm_log = new Scorm_log();
//                    $scorm_log->user_id = $user_id;
//                    $scorm_log->course_id = $course_id;
//                    $scorm_log->module_id = $module_id;
//                    $scorm_log->key = $key;
//                    $scorm_log->value = $value;
//                    $scorm_log->session = $session;
//                    $scorm_log->save();
//                }
//            }

                if ($key == 'cmi.core.score.max') {
                    $scorm_log = Scorm_log::where(
                        ['key' => $key,
                            'user_id' => $user_id,
                            'course_id' => $course_id,
                            'session' => $session,
                            'value' => $value])->first();

                    if (!is_object($scorm_log)) {
                        $scorm_log = new Scorm_log();
                        $scorm_log->user_id = $user_id;
                        $scorm_log->course_id = $course_id;
                        $scorm_log->module_id = $module_id;
                        $scorm_log->key = $key;
                        $scorm_log->value = $value;
                        $scorm_log->session = $session;
                        $scorm_log->save();
                    }
                }

                if ($key == 'cmi.core.session_time') {
                    $scorm_log = new Scorm_log();
                    $scorm_log->user_id = $user_id;
                    $scorm_log->course_id = $course_id;
                    $scorm_log->module_id = $module_id;
                    $scorm_log->key = $key;
                    $scorm_log->value = $value;
                    $scorm_log->session = $session;
                    $scorm_log->save();
                }

                if ($key == 'cmi.core.lesson_status') {
                    $scorm_log = new Scorm_log();
                    $scorm_log->user_id = $user_id;
                    $scorm_log->course_id = $course_id;
                    $scorm_log->module_id = $module_id;
                    $scorm_log->session = $session;
                    $scorm_log->key = $key;
                    $scorm_log->value = $value;
                    $scorm_log->save();

                    if ($value == "passed" || $value == "completed") {

                        $course_user = Course_user::where('course_id', $course_id)
                            ->where('user_id', $user_id)
                            ->has('course')
                            ->orderBy('id', 'desc')
                            ->first();

                        if ($course_user->status->slug == "completed") {

                            $updatedCourseUser = updateMarkScormCourse($course_user);

                            return response()->json(['status' => true], 200);

                            //update course_user
                        } else {


                            $updatedCourseUser = markScormCourse($course_user);

                            //generate certificate
                            $company = Company::find($course_user->company_id);
                            generateCertificate($company, $updatedCourseUser);

                            return response()->json(['status' => true], 200);
                        }


                    }
                }

            }
        }


        return response()->json(['status'=>true], 200);
    }

    public function saveLogTest(Request $request)
    {

        $log = json_decode($request->input('data'));

//        dd($log);

        foreach ($log as $key => $value){

            if($key == 'cmi.core.score.raw' && $value != 0){
                echo "Key Yes: ".$key."  Value Yes: ".$value."<br><br>";

            }

            echo "Key: ".$key."  Value: ".$value."<br><br>";

        }


        return response()->json(['status'=>true], 200);
    }







}
