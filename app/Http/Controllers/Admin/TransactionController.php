<?php

namespace App\Http\Controllers\Admin;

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
use App\Models\Module;
use App\Models\Resource;
use App\Models\Status;
use App\Models\Topic;
use App\Models\Transaction;
use App\Models\Videotype;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TransactionController extends Controller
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
        $this->data['j'] = setRow($this->page_count);
        $this->data['k'] = setRow($this->page_count);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try
        {
            $this->data['title'] = 'Manage Courses';

            $this->data['sub_transaction'] = Transaction::orderBy('id','desc')
                ->has('company')
                ->has('plan')
                ->has('subscription')
                ->where('status_id',Status::getId('success'))
                ->paginate($this->page_count);


            $this->data['course_transaction'] = Transaction::orderBy('id','desc')
                ->has('course')
                ->has('company')
                ->where('status_id',Status::getId('success'))
                ->paginate($this->page_count);


            $this->data['webinar_transaction'] = Transaction::orderBy('id','desc')
                ->has('webinar')
                ->has('company')
                ->where('status_id',Status::getId('success'))
                ->paginate($this->page_count);

            return view('admin.transaction.transaction')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }


}
