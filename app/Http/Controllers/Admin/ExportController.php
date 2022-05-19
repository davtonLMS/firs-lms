<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\GenerateMasterReport;
use App\Models\Certificate;
use App\Models\Certificate_user;
use App\Models\Community;
use App\Models\Company;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Division;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Learning_path;
use App\Models\Quiz_result;
use App\Models\Report;
use App\Models\Role;
use App\Models\Status;
use App\Models\Subsidiary;
use App\Models\Webinar;
use App\User;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ExportController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function company()
    {

        $records = Company::orderBy('id','desc')->get();


        $filename = 'company.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Staff',
                'Departments',
                'Courses',
                'Status',
                'Location',
                'Date',
            ));


        $i=1;
        foreach ($records as $item) {
            $staff_count = is_object($item->staffs) ?  $item->staffs->count() : '';
            $department_count = is_object($item->departments) ? $item->departments->count() : '' ;
            $course_count = is_object($item->courses) ? $item->courses->count() : '';
            $status = is_object($item->status) ? $item->status->name : '';
            $location = is_object($item->location) ? $item->location->name : '';


            fputcsv($output,
                array(
                    $i,
                    $item->name,
                    $staff_count,
                    $department_count,
                    $course_count,
                    $status,
                    $location,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function leaderboard($company_id)
    {

        $records = Quiz_result::where('company_id', $company_id)
            ->has('company')
            ->orderBy('percent','desc')
            ->has('quiz')
            ->has('user')
            ->get();


        $filename = 'companyLeaderboard.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Result',
                'Trophy',
            ));


        $i=1;
        foreach ($records as $item) {
            $user = '';
            if(is_object($item->user))
            {
                $user = $item->user->firstname.' '.$item->user->lastname;
            }



            fputcsv($output,
                array(
                    $i,
                    $user,
                    $item->percent,
                    $item->percent,
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function companyCourse($company_id)
    {

        $records = Course_company::where('company_id',$company_id)
            ->has('course')
            ->with('course')
            ->get();


        $filename = 'companyCourses.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Category',
                'Type',
                'Rating',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {
            if(is_object($item->course))
            {
                $category = is_object($item->course->category) ?  $item->course->category->name : '';
                $type = is_object($item->course->company) ? 'Custom Course' : 'Davton Course' ;

                if(is_object($item->course->course_rating))
                {
                    $rating = $item->course->course_rating->avg('rate');
                    $rating = is_null($rating) ? 0 : $rating;
                } else {
                    $rating = 0;
                }


                fputcsv($output,
                    array(
                        $i,
                        $item->course->name,
                        $category,
                        $type,
                        $rating,
                        date('Y-m-d', strtotime($item->created_at))
                    ));
            }





            $i++;
        }

        fclose($output);
        exit;
    }

    public function companyDepartment($company_id)
    {

        $records = Department::where('company_id', $company_id)
            ->orderBy('id', 'desc')
            ->get();


        $filename = 'companyDepartments.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Staff',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {
                $staff = is_object($item->staff) ?  $item->staff->count() : '';


                fputcsv($output,
                    array(
                        $i,
                        $item->name,
                        $staff,
                        date('Y-m-d', strtotime($item->created_at))
                    ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function staff()
    {

        $records = User::orderBy('id','desc')
            ->where('role_id',Role::getId('staff'))
            ->has('company')
            ->get();


        $filename = 'staff.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Email',
                'Company',
                'Department',
                'Status',
                'Registered',
            ));


        $i=1;
        foreach ($records as $item) {

            $company = is_object($item->company) ?  $item->company->name : '';
            $department = is_object($item->department) ?  $item->department->name : '';
            $status = is_object($item->status) ?  $item->status->name : '';


            fputcsv($output,
                array(
                    $i,
                    $item->firstname.' '.$item->lastname,
                    $item->email,
                    $company,
                    $department,
                    $status,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function departmentStaff($department_id)
    {

        $records = User::orderBy('id','desc')
            ->where('department_id',$department_id)
            ->where('role_id',Role::getId('staff'))
            ->has('company')
            ->get();


        $filename = 'department_staff.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Email',
                'Company',
                'Department',
                'Status',
                'Registered',
            ));


        $i=1;
        foreach ($records as $item) {

            $company = is_object($item->company) ?  $item->company->name : '';
            $department = is_object($item->department) ?  $item->department->name : '';
            $status = is_object($item->status) ?  $item->status->name : '';


            fputcsv($output,
                array(
                    $i,
                    $item->firstname.' '.$item->lastname,
                    $item->email,
                    $company,
                    $department,
                    $status,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function courses()
    {

        $records =  Course::orderBy('id','desc')
            ->with('category')
            ->with('type')
            ->get();


        $filename = 'courses.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Category',
                'Company',
                'Type',
                'Rating',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {

            $category = is_object($item->category) ?  $item->category->name : '';
            $company = is_object($item->company) ?  $item->company->name : '';


            $type = is_object($item->company) ? 'Custom Course' : 'Davton Course' ;
            $rating = 0;
            if(is_object($item->course_rating))
            {
                $rating = $item->course_rating->avg('rate');
                $rating = is_null($rating) ? 0 : $rating;
            }

            fputcsv($output,
                array(
                    $i,
                    $item->name,
                    $category,
                    $company,
                    $type,
                    $rating,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function certificates()
    {

        $records =  Certificate_user::orderBy('id','desc')
            ->has('user')
            ->has('course')
            ->with('user')
            ->with('course')
            ->get();


        $filename = 'certificates.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');

        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Course',
                'Date',
            ));

        $i=1;
        foreach ($records as $item) {

            $user = '';
            if(is_object($item->user)){
                $user = $item->user->firstname.' '.$item->user->lastname;
            }

            $course = is_object($item->course) ?  $item->course->name : '';

            fputcsv($output,
                array(
                    $i,
                    $user,
                    $course,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function community()
    {

        $records =   Community::orderBy('id','desc')
            ->has('user')
            ->get();


        $filename = 'community.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');

        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Post',
                'Date',
            ));

        $i=1;
        foreach ($records as $item) {

            $user = '';
            if(is_object($item->user)){
                $user = $item->user->firstname.' '.$item->user->lastname;
            }

            fputcsv($output,
                array(
                    $i,
                    $user,
                    $item->content,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function webinar()
    {

        $records =   Webinar::orderBy('id','desc')->get();


        $filename = 'webinar.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');

        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Medium',
                'Date',
                'Time',
//                'Status',
                'Participant',
                'Created',
            ));

        $i=1;
        foreach ($records as $item) {

            $medium = is_object($item->medium) ? $item->medium->name : '';

            fputcsv($output,
                array(
                    $i,
                    $item->name,
                    $medium,
                    $item->date,
                    $item->start_time.' - '.$item->end_time,
                    $item->participants,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrStaff(Request $request)
    {
        $company = $request->tenant;

        $records = User::orderBy('id','desc')
            ->where('company_id',$company->id)
            ->where('role_id',Role::getId('staff'))
            ->has('company')
            ->get();


        $filename = 'company_staff.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Staff ID',
                'Email',
                'Company',
                'Self Enrolled Courses',
                'Department',
                'Division',
                'Subsidiary',
                'Status',
                'Registered',
            ));


        $i=1;
        foreach ($records as $item) {

            $company = is_object($item->company) ?  $item->company->name : '';
            $department = is_object($item->department) ?  $item->department->name : '';
            $division = is_object($item->division) ?  $item->division->name : '';
            $subsidiary = is_object($item->subsidiary) ?  $item->subsidiary->name : '';
            $status = is_object($item->status) ?  $item->status->name : '';
            $selfEnrolledCoursesCount = $item->selfEnrolledCourse();


            fputcsv($output,
                array(
                    $i,
                    $item->firstname.' '.$item->lastname,
                    $item->staffid,
                    $item->email,
                    $company,
                    $selfEnrolledCoursesCount,
                    $department,
                    $division,
                    $subsidiary,
                    $status,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrGroup(Request $request)
    {
        $company = $request->tenant;

        $records = Group::orderBy('id','desc')
            ->where('company_id',$company->id)
            ->has('company')
            ->get();


        $filename = 'company_learninggroup.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Staff',
                'Courses',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {

            $staffCount = is_object($item->staff) ?  $item->staff->count() : '';
            $courseCount = is_object($item->course) ?  $item->course->count() : '';


            fputcsv($output,
                array(
                    $i,
                    $item->name,
                    $staffCount,
                    $courseCount,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrGroupStaff(Request $request, $group_id)
    {

        $records = Group_staff::where('group_id', $group_id)
            ->has('user')
            ->orderBy('id','desc')
            ->get();


        $filename = 'company_learninggroup_staff.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');

        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Department',
                'Email',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {
            if(is_object($item->user))
            {
                $department = is_object($item->user->department) ?  $item->user->department->name : '';

                fputcsv($output,
                    array(
                        $i,
                        $item->user->firstname.' '.$item->user->lastname,
                        $department,
                        $item->user->email,
                        date('Y-m-d', strtotime($item->created_at))
                    ));
            }


            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrDepartment(Request $request)
    {
        $company = $request->tenant;

        $records = Department::orderBy('id','desc')
            ->where('company_id',$company->id)
            ->has('company')
            ->get();


        $filename = 'company_department.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Staff',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {

            $staffCount = is_object($item->staff) ?  $item->staff->count() : '';

            fputcsv($output,
                array(
                    $i,
                    $item->name,
                    $staffCount,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrSubsidiary(Request $request)
    {
        $company = $request->tenant;

        $records = Subsidiary::orderBy('id','desc')
            ->where('company_id',$company->id)
            ->has('company')
            ->get();


        $filename = 'company_subsidiary.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Staff',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {

            $staffCount = is_object($item->staff) ?  $item->staff->count() : '';

            fputcsv($output,
                array(
                    $i,
                    $item->name,
                    $staffCount,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrDivision(Request $request)
    {
        $company = $request->tenant;

        $records = Division::orderBy('id','desc')
            ->where('company_id',$company->id)
            ->has('company')
            ->get();


        $filename = 'company_division.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Staff',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {

            $staffCount = is_object($item->staff) ?  $item->staff->count() : '';

            fputcsv($output,
                array(
                    $i,
                    $item->name,
                    $staffCount,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrDepartmentStaff(Request $request, $department_id)
    {

        $records = User::orderBy('id','desc')
            ->where('department_id',$department_id)
            ->where('role_id',Role::getId('staff'))
            ->has('company')
            ->get();


        $filename = 'company_departmentstaff.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'First Name',
                'Last Name',
                'Email',
                'Status',
                'Registered',
            ));


        $i=1;
        foreach ($records as $item) {

            $status = is_object($item->status) ?  $item->status->name : '';


            fputcsv($output,
                array(
                    $i,
                    $item->firstname,
                    $item->lastname,
                    $item->email,
                    $status,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrCourses(Request $request)
    {
        $company = $request->tenant;

        $records =  Course_company::where('company_id',$company->id)
            ->has('course')
            ->has('company')
            ->orderBy('id','desc')
            ->get();


        $filename = 'company_courses.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Category',
                'Type',
                'Rating',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {
            if(is_object($item->course))
            {
                $category = is_object($item->course->category) ?  $item->course->category->name : '';
                $type = is_object($item->course->company) ? 'Custom Course' : 'Davton Course' ;
                $rating = 0;
                if(is_object($item->course->course_rating))
                {
                    $rating = $item->course->course_rating->avg('rate');
                    $rating = is_null($rating) ? 0 : $rating;
                }

                fputcsv($output,
                    array(
                        $i,
                        $item->course->name,
                        $category,
                        $type,
                        $rating,
                        date('Y-m-d', strtotime($item->created_at))
                    ));
            }


            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrCourseStaff(Request $request, $course_id)
    {
        $company = $request->tenant;

        $records = Course_user::where('course_id',$course_id)
            ->where('company_id',$company->id)
            ->whereNull('visible')
            ->has('user')
            ->get();


        $courseStaffs = array();
        for($i=0; $i<count($records); $i++)
        {
            $item = $records[$i];

            if(is_object($item->user))
            {
                $array['i'] = $i+1;
                $array['id'] = $item->id;
                $array['staffid'] = $item->user->staffid;
                $array['self_enrolled_course'] = $item->user->selfEnrolledCourse();
                $array['course_mode'] = is_object($item->assignmentType) ? $item->assignmentType->description : '';
                $array['date_enrolled'] = $item->assigned_date;
                $array['date_completed'] = $item->completed_date;
                $array['user_name'] = $item->user->firstname.' '.$item->user->lastname;
                $array['department'] = is_object($item->user->department) ? $item->user->department->name : '';
                $array['division'] = is_object($item->user->division) ? $item->division->department->name : '';
                $array['subsidiary'] = is_object($item->user->subsidiary) ? $item->subsidiary->department->name : '';
                $array['gender'] = is_object($item->user->gender) ? $item->user->gender->name : '';
                $array['duration'] = is_object($item->duration) ? $item->duration->duration : 0;
                $array['created_at'] = $item->created_at;

                $quiz_results = Quiz_result::where('company_id', $company->id)
                    ->where('course_id',$course_id)
                    ->where('user_id',$item->user_id)
                    ->has('company')
                    ->has('quiz')
                    ->has('course')
                    ->has('user')
                    ->orderBy('percent','desc')
                    ->groupBy('quiz_id')
                    ->get();


                $totalScore = 0;
                foreach ($quiz_results as $qui)
                {
                    $totalScore = $totalScore + $qui->percent;
                }

                $resultCount = count($quiz_results);

                if($resultCount == 0)
                {
                    $array['aggregate_score'] = 'Nil';
                } else {
                    $array['aggregate_score'] = $totalScore / $resultCount;
                }


                $array['status'] = is_object($item->status) ? $item->status->name : '';
                $array['status_id'] = $item->status_id;
            }

            if(isset($_GET['score']) && !empty($_GET['score']))
            {
                $filterScore = $_GET['score'];

                if($filterScore == 0){
                    if($array['aggregate_score'] == 0){
                        array_push($courseStaffs, $array);
                    }
                }

                if($filterScore == 1){
                    if($array['aggregate_score'] >= 1 && $array['aggregate_score'] <= 49){
                        array_push($courseStaffs, $array);
                    }
                }

                if($filterScore == 2){
                    if($array['aggregate_score'] >= 50 && $array['aggregate_score'] <= 59){
                        array_push($courseStaffs, $array);
                    }
                }

                if($filterScore == 3){
                    if($array['aggregate_score'] >= 60 && $array['aggregate_score'] <= 69){
                        array_push($courseStaffs, $array);
                    }
                }

                if($filterScore == 4){
                    if($array['aggregate_score'] >= 70 && $array['aggregate_score'] <= 79){
                        array_push($courseStaffs, $array);
                    }
                }


                if($filterScore == 5){
                    if($array['aggregate_score'] >= 80 && $array['aggregate_score'] <= 100){
                        array_push($courseStaffs, $array);
                    }
                }

            } else {
                array_push($courseStaffs, $array);
            }


        }

        $filename = 'company_courseStaff.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Staff ID',
                'Name',
                'Department',
                'Division',
                'Subsidiary',
                'Gender',
                'Course Mode',
                'Self Enrolled Courses',
                'Date Enrolled',
                'Date Completed',
                'Score',
                'Status',
            ));


        $i=1;
        foreach ($courseStaffs as $item) {
            fputcsv($output,
                array(
                    $item['i'],
                    $item['staffid'],
                    $item['user_name'],
                    $item['department'],
                    $item['division'],
                    $item['subsidiary'],
                    $item['gender'],
                    $item['course_mode'],
                    $item['self_enrolled_course'],
                    $item['date_enrolled'],
                    $item['date_completed'],
                    $item['aggregate_score'],
                    $item['status'],
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrLearningPath(Request $request)
    {
        $company = $request->tenant;

        $records = Learning_path::where('company_id',$company->id)->get();



        $filename = 'company_learningpath.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');


        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Level',
                'Created',
            ));


        $i=1;
        foreach ($records as $item) {

                fputcsv($output,
                    array(
                        $i,
                        $item->name,
                        $item->level,
                        date('Y-m-d', strtotime($item->created_at))
                    ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrCertificates(Request $request)
    {
        $company = $request->tenant;
        $records =  Certificate_user::orderBy('id','desc')
            ->where('company_id',$company->id)
            ->has('user')
            ->has('course')
            ->with('user')
            ->with('course')
            ->get();


        $filename = 'company_certificates.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');

        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Course',
                'Date',
            ));

        $i=1;
        foreach ($records as $item) {

            $user = '';
            if(is_object($item->user)){
                $user = $item->user->firstname.' '.$item->user->lastname;
            }

            $course = is_object($item->course) ?  $item->course->name : '';

            fputcsv($output,
                array(
                    $i,
                    $user,
                    $course,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrWebinar(Request $request)
    {
        $company = $request->tenant;
        $records =   Webinar::where('company_id',$company->id)->orderBy('id','desc')->get();


        $filename = 'company_webinar.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');

        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Name',
                'Medium',
                'Date',
                'Time',
//                'Status',
                'Participants',
                'Created',
            ));

        $i=1;
        foreach ($records as $item) {

            $medium = is_object($item->medium) ? $item->medium->name : '';

            fputcsv($output,
                array(
                    $i,
                    $item->name,
                    $medium,
                    $item->date,
                    $item->start_time.' - '.$item->end_time,
                    $item->participants,
                    date('Y-m-d', strtotime($item->created_at))
                ));

            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrReports(Request $request, $company_id)
    {
        $staffRecords = User::where('company_id',$company_id);

        if(isset($_GET['fromDate']) && isset($_GET['toDate'])){
            if(!empty($_GET['fromDate']) && !empty($_GET['toDate']))
                $staffRecords->whereBetween('created_at',[$_GET['fromDate'], $_GET['toDate']]);
        }


        $staffs = $staffRecords->get();

        $complete_status_id = Status::getId('completed');
        $incomplete_status_id = Status::getId('uncompleted');

        $courseStaffs = array();
        for($i=0; $i<count($staffs); $i++)
        {
            $item = $staffs[$i];

            $array['i'] = $i+1;
            $array['id'] = $item->id;
            $array['staffid'] = $item->staffid;
            $array['user_name'] = $item->firstname.' '.$item->lastname;
            $array['self_enrolled_courses'] = $item->selfEnrolledCourse();
            $array['department'] = is_object($item->department) ? $item->department->name : '';
            $array['division'] = is_object($item->department) ? $item->department->name : '';
            $array['subsidiary'] = is_object($item->department) ? $item->department->name : '';
            $array['gender'] = is_object($item->gender) ? $item->gender->name : '';
            $array['courses_assigned'] = Course_user::where('company_id',$company_id)
                ->where('user_id',$item->id)
                ->count();
            $array['completed_courses'] = Course_user::where('company_id',$company_id)
                ->where('user_id',$item->id)
                ->where('status_id',$complete_status_id)
                ->count();
            $array['incomplete_courses'] = Course_user::where('company_id',$company_id)
                ->where('user_id',$item->id)
                ->where('status_id',$incomplete_status_id)
                ->count();

            $array['created_at'] = $item->created_at;

            $quiz_results = Quiz_result::where('company_id', $company_id)
                ->where('user_id',$item->id)
                ->has('company')
                ->has('quiz')
                ->has('course')
                ->has('user')
                ->orderBy('percent','desc')
                ->groupBy('quiz_id')
                ->get();


            $totalScore = 0;
            foreach ($quiz_results as $qui)
            {
                $totalScore = $totalScore + $qui->percent;
            }

            $resultCount = count($quiz_results);

            if($resultCount == 0)
            {
                $array['aggregate_score'] = 'Nil';
            } else {
                $array['aggregate_score'] = $totalScore / $resultCount;
            }

            array_push($courseStaffs, $array);
        }


        if(count($_GET) > 0)
        {

            if(isset($_GET['completedCourse']) && !empty($_GET['completedCourse']))
            {
                $resultArray1 = searchCompletedCoursesArray($courseStaffs, $_GET['completedCourse']);
            }

            if(isset($_GET['uncompletedCourse']) && !empty($_GET['uncompletedCourse']))
            {
                $resultArray2 = searchInCompletedArray($courseStaffs, $_GET['uncompletedCourse']);
            }

            if(isset($_GET['averageScore']) && !empty($_GET['averageScore']))
            {
                $resultArray3 = searchAvgScoreArray($courseStaffs, $_GET['averageScore']);
            }

            if(isset($_GET['assignedCourse']) && !empty($_GET['assignedCourse']))
            {
                $resultArray4 = searchCourseAssignedArray($courseStaffs, $_GET['assignedCourse']);
            }

            $mergedArray = array_merge($resultArray1, $resultArray2, $resultArray3, $resultArray4);

            foreach ($mergedArray as $current_key => $current_array) {
                $search_key = array_search($current_array, $mergedArray);
                if ($current_key != $search_key) {
                    unset($mergedArray[$current_key]);
                }
            }

            $csvRecords = $mergedArray;
        } else {
            $csvRecords = $courseStaffs;
        }


        $filename = 'reports.csv';
        $now = gmdate("D, d M Y H:i:s");

        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
        header("Last-Modified: {$now} GMT");

        // force download
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");

        // disposition / encoding on response body
        header("Content-Disposition: attachment;filename={$filename}");
        header("Content-Transfer-Encoding: binary");

        // create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');

        // output the column headings
        fputcsv($output,
            array(
                'S/No',
                'Staff ID',
                'Name',
                'Department',
                'Division',
                'Subsidiary',
                'No. of Self Enrolled Courses',
                'No. of Courses Assigned/Enrolled',
                'Average Score(100%)',
                'Gender',
                'No. of Completed',
                'No. of Uncompleted',
            ));
        $i = 1;
        foreach ($csvRecords as $item) {
            fputcsv($output,
                array(
                    $i,
                    $item['staffid'],
                    $item['user_name'],
                    $item['department'],
                    $item['division'],
                    $item['subsidiary'],
                    $item['self_enrolled_courses'],
                    $item['courses_assigned'],
                    $item['aggregate_score'],
                    $item['gender'],
                    $item['completed_courses'],
                    $item['incomplete_courses'],
                ));
            $i++;
        }

        fclose($output);
        exit;
    }

    public function hrMasterReports(Request $request, $company_id)
    {
//        phpinfo();
        $report = new Report();
        $report->company_id = $company_id;
        $report->save();

        GenerateMasterReport::dispatch($report);

        return back()->with('success',"Report is being compiled and will be available in your email in few minutes");

//        $courseUserRecords = Course_user::where('company_id',$company_id)->orderBy('id','desc')->get();
//
//        $tz = 'Africa/Lagos';
//
//        $courseStaffs = array();
//        for($i=0; $i<count($courseUserRecords); $i++)
//        {
//            $item = $courseUserRecords[$i];
//
//            $array['i'] = $i+1;
//            $array['id'] = $item->id;
//            $array['staffid'] = is_object($item->user) ? $item->user->staffid : '';
//            $array['staff_name'] = is_object($item->user) ? $item->user->firstname.' '.$item->user->lastname : '';
//            $array['staff_email'] = is_object($item->user) ? $item->user->email : '';
//            $array['staff_level'] = is_object($item->user) ? $item->user->stafflevel : '';
//            $array['department'] = '';
//            if(is_object($item->user)){
//                if(is_object($item->user->department)){
//                    $array['department'] = $item->user->department->name;
//                }
//            }
//
//            $array['division'] = '';
//            if(is_object($item->user)){
//                if(is_object($item->user->division)){
//                    $array['division'] = $item->user->division->name;
//                }
//            }
//
//            $array['subsidiary'] = '';
//            if(is_object($item->user)){
//                if(is_object($item->user->subsidiary)){
//                    $array['subsidiary'] = $item->user->subsidiary->name;
//                }
//            }
//
//            $array['course_mode'] = is_object($item->courseMode) ? $item->courseMode->name : '';
//            $array['course_name'] = is_object($item->course) ? $item->course->name : '';
//
//            $array['course_score'] = $item->score;
//
//            $date_assigned = date('Y m d',strtotime($item->assigned_date));
//            $date_completed = date('Y m d',strtotime($item->completed_date));
//
//            if($date_assigned == "1970 01 01"){
//                $date_assigned = "";
//            } else {
//
//                try {
//                    $dt = new DateTime($item->assigned_date, new DateTimeZone('UTC'));
//                } catch (\Exception $e) {
//                }
//                $dt->setTimezone(new DateTimeZone($tz)); //adjust the object to correct timestamp
//                $date_assigned = $dt->format('Y-m-d g:ia');
//            }
//
//            if($date_completed == "1970 01 01"){
//                $date_completed = "";
//            } else {
//                try {
//                    $dt = new DateTime($item->completed_date, new DateTimeZone('UTC'));
//                } catch (\Exception $e) {
//                }
//                $dt->setTimezone(new DateTimeZone($tz)); //adjust the object to correct timestamp
//                $date_completed = $dt->format('Y-m-d g:ia');
//            }
//
//
//
//            $array['date_assigned']  = $date_assigned;
//            $array['date_completed'] = $date_completed;
//
//            $array['gender'] = '';
//            if(is_object($item->user)){
//                if(is_object($item->user->gender)){
//                    $array['gender'] = $item->user->gender->name;
//                }
//            }
//
//            $array['course_status'] = '';
//            if(is_object($item->status)){
//                $array['course_status'] = $item->status->name;
//            }
//
//            array_push($courseStaffs, $array);
//        }
//
//        $path = base_path('public/report_exports/');
//        $filename = $path.uniqid().'master_reports.csv';
//        $now = gmdate("D, d M Y H:i:s");
//
//        header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
//        header("Cache-Control: max-age=0, no-cache, must-revalidate, proxy-revalidate");
//        header("Last-Modified: {$now} GMT");
//
//        // force download
////        header("Content-Type: application/force-download");
////        header("Content-Type: application/octet-stream");
////        header("Content-Type: application/download");
//
//        // disposition / encoding on response body
//        header("Content-Disposition: attachment;filename={$filename}");
//        header("Content-Transfer-Encoding: binary");
//
//        // create a file pointer connected to the output stream
//        $output = fopen('php://output', 'w');
//
//        // output the column headings
//        fputcsv($output,
//            array(
//                'S/No',
//                'Staff ID',
//                'Staff Name',
//                'Staff Email Address',
//                'Staff Level/Grade',
//                'Department',
//                'Division',
//                'Subsidiary',
//                'Course Mode',
//                'Course Name',
//                'Course Score',
//                'Date Assigned',
//                'Date Completed',
//                'Gender',
//                'Course Status',
//            ));
//
//        $i = 1;
//        foreach ($courseStaffs as $item) {
//            fputcsv($output,
//                array(
//                    $i,
//                    $item['staffid'],
//                    $item['staff_name'],
//                    $item['staff_email'],
//                    $item['staff_level'],
//                    $item['department'],
//                    $item['division'],
//                    $item['subsidiary'],
//                    $item['course_mode'],
//                    $item['course_name'],
//                    $item['course_score'],
//                    $item['date_assigned'],
//                    $item['date_completed'],
//                    $item['gender'],
//                    $item['course_status'],
//                ));
//            $i++;
//        }
//
//        fclose($output);
//        exit;
    }


}
