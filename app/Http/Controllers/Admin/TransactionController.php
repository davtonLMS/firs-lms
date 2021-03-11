<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Blogvideo;
use App\Models\Category;
use App\Models\Company;
//use App\Models\CompanyStaff;
use App\Models\Content;
use App\Models\Course;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Invoice;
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
//use Knp\Snappy\Pdf;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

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
        $this->data['pagename'] = 'transaction';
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

            if(isset($_GET['sd']) && isset($_GET['ed'])){
                $startDate = $_GET['sd'];
                $endDate = $_GET['ed'];
                $this->data['sub_transaction'] = Transaction::orderBy('id','desc')
                    ->has('company')
                    ->has('plan')
                    ->has('subscription')
                    ->whereBetween('created_at',[$startDate, $endDate])
                    ->where('status_id',Status::getId('success'))
                    ->paginate($this->page_count);


                $this->data['course_transaction'] = Transaction::orderBy('id','desc')
                    ->has('course')
                    ->has('company')
                    ->where('status_id',Status::getId('success'))
                    ->whereBetween('created_at',[$startDate, $endDate])
                    ->paginate($this->page_count);


                $this->data['webinar_transaction'] = Transaction::orderBy('id','desc')
                    ->has('webinar')
                    ->has('company')
                    ->where('status_id',Status::getId('success'))
                    ->whereBetween('created_at',[$startDate, $endDate])
                    ->paginate($this->page_count);
            } else {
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
            }



            return view('admin.transaction.transaction')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function invoice(Request $request)
    {
        try
        {
            $this->data['title'] = 'Manage Courses';
            $this->data['pagename'] = 'invoice';
            if(isset($_GET['sd']) && isset($_GET['ed'])) {
                $startDate = $_GET['sd'];
                $endDate = $_GET['ed'];

                $this->data['invoice'] = Invoice::orderBy('id', 'desc')
                    ->has('company')
                    ->has('plan')
                    ->has('status')
                    ->whereBetween('created_at',[$startDate, $endDate])
                    ->paginate($this->page_count);
            } else {
                $this->data['invoice'] = Invoice::orderBy('id', 'desc')
                    ->has('company')
                    ->has('plan')
                    ->has('status')
                    ->paginate($this->page_count);
            }

            return view('admin.transaction.invoice')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function invoiceView(Request $request, $invoice_id)
    {
        try
        {
            $this->data['title'] = 'View Invoice';

            $this->data['invoice'] = Invoice::where('id',$invoice_id)->has('status')->first();

            if(!is_object($this->data['invoice']))
            {
                session(['error'=>'Unable does not exist']);
                return back();
            }

            //current subscription

            return view('admin.transaction.invoice_view')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function downloadPdf(Request $request)
    {
        try
        {

//            $pdf = P;
//            $pdf = PDF::loadView('invoice_view');
//             download pdf
//            return $pdf->download('userlist.pdf');



        } catch (\Exception $e){
            throw new PageException($e);
        }
    }


}
