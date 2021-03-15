<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Certificate_user;
use App\Models\Community;
use App\Models\Company;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Department;
use App\Models\Role;
use App\Models\Webinar;
use App\User;
use Carbon\Carbon;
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
                'Status',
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




}
