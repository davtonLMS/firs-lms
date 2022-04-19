<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Import\ExcelImport;

use App\Jobs\AssignDepartmentCoursesToStaff;
use App\Jobs\DeleteDepartmentCourses;
use App\Jobs\DisableAssignedGroupCourses;
use App\Jobs\DisableAssignedUserDepartmentCourses;
use App\Jobs\EnableAssignedGroupCourses;
use App\Jobs\SendEmail;

//use App\Models\Company_staff;
use App\Models\Certificate_user;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Course_group;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Group_Staff;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class HrCertificateController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['t'] = setRow($this->page_count);
        $this->data['pagename'] = 'certificate';
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

//            if(count($_GET) > 0) {
//                $fromDate = isset($_GET['sd']) ? $_GET['sd'] : '';
//                $toDate = isset($_GET['ed']) ? $_GET['ed'] : '';

                $certs = Certificate_user::orderBy('id','desc')
                    ->where('company_id',$company->id)
                    ->has('user')
                    ->has('course')
                    ->with('user')
                    ->with('course');

                    if(count($_GET) > 0) {
                        $fromDate = isset($_GET['sd']) ? $_GET['sd'] : '';
                        $toDate = isset($_GET['ed']) ? $_GET['ed'] : '';
                        $certs->whereBetween('created_at', [$fromDate, $toDate]);
                    }


                $certs->paginate($this->page_count);

                $this->data['certs'] = $certs;
//            } else {
//                $this->data['certs'] = Certificate_user::orderBy('id','desc')
//                    ->where('company_id',$company->id)
//                    ->has('user')
//                    ->has('course')
//                    ->with('user')
//                    ->with('course')
//                    ->paginate($this->page_count);
//            }



            return view('hr.certificate.hr_certificate')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
