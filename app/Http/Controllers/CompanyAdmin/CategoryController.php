<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Blogvideo;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyStaff;
use App\Models\Content;
use App\Models\Course;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CategoryController extends Controller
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
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function addCourse(Request $request)
    {
        try
        {
            $category = new Category();
            $category->name = $request->input('category');
            $category->slug = Str::slug($request->input('category'));
            $category->group = 'course';
            $category->save();

            if($category){
                session(['success'=>'Category saved!']);
                return back();
            }
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

//    public function add(Request $request)
//    {
//        try
//        {
//            $this->data['title'] = 'Add Course';
//
//            $this->data['courses'] = Course::orderBy('id','desc')->paginate($this->page_count);
//            $this->data['category'] = Category::where('group','course')->get();
//
//
//
//            if(isset($_POST) && !empty($_POST))
//            {
//                //add company
//                $name = $request->input('name');
////                $slug = Str::slug($name);
//                $email = $request->input('email');
//                $phone = $request->input('phone');
//                $domain = $request->input('domain');
//
//                $is_exist = Company::where('domain',$domain)->first();
//
//                if(is_object($is_exist))
//                {
//                    session(['error'=>'Company exist']);
//                    return redirect('company');
//                } else {
//                    //insert company
//                    $company = new Company();
//
//                    $company->name = $name;
//                    $company->slug = Str::slug($name);
//                    $company->email = $email;
//                    $company->phone = $phone;
//                    $company->domain = $domain;
//                    $company->save();
//
//                    if($company){
//                        //create hr account on user
//                        $password = config('app.password');
//                        $user = new User();
//                        $user->email = $email;
//                        $user->phone = $phone;
//                        $user->company_id = $company->id;
//                        $user->password = Hash::make($password);
//                        $user->email_verified_at = date('Y-m-d');
//                        $user->save();
//
//                        $full_domain = 'https://' . $domain . '.' . config('app.domain');
//
//                        $msg = Emailcontent::getContent('welcome-hr');
//                        $msg = str_replace('{{company}}', $name, $msg);
//                        $msg = str_replace('{{domain}}', $full_domain, $msg);
//
//                        $mail = new Mail;
//                        $mail->subject = 'Welcome to '.config('app.name');
//                        $mail->to = $email;
//                        $mail->content = $msg;
//                        $mail->save();
//
//                        SendEmail::dispatch($mail);
//
//                        session(['success'=>'Company Created successfully!']);
//                        return redirect('company');
//                    }
//                }
//
//            }
//
//            return view('company_admin.course.add_course')->with($this->data);
//        } catch (\Exception $e){
//            throw new PageException($e);
//        }
//    }

//    public function library(Request $request)
//    {
//        try
//        {
//            $this->data['title'] = 'Manage Company Reports';
//
//            return view('company_admin.course.library')->with($this->data);
//        } catch (\Exception $e){
//            throw new PageException($e);
//        }
//    }

}
