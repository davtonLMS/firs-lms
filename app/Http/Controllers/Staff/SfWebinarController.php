<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Webinar;
use App\Models\Webinar_attendee;
use App\Models\Webinar_hr;
use App\Models\Webinar_register;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SfWebinarController extends Controller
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
        $this->data['pagename'] = 'webinar';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try {

            $user_id = Auth::id();

            $this->data['company'] = $company = $request->tenant;

            $this->data['webinars'] = Webinar_hr::where('user_id',$user_id)
                ->with('webinar')
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            return view('staff.webinar.staff_webinar')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function details(Request $request, $slug)
    {
        try {

            $validator = Validator::make(['webinar_slug' => $slug], [
                'webinar_slug' => 'required|string|exists:webinar,slug'
            ]);

            if ($validator->fails()) {
                $error_msg = implode(",",$validator->messages()->all());
                return redirect('sf/webinar')->with('error', $error_msg);
            }

            $this->data['company'] = $company = $request->tenant;

            $this->data['webinar'] = Webinar::where('slug',$slug)->first();

            return view('staff.webinar.staff_webinar_detail')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function registerUser(Request $request, $slug)
    {
        try {

            $validator = Validator::make(['webinar_slug' => $slug], [
                'webinar_slug' => 'required|string|exists:webinar,slug'
            ]);

            if ($validator->fails()) {
                $error_msg = implode(",",$validator->messages()->all());
                return redirect('sf/webinar')->with('error', $error_msg);
            }

            $this->data['company'] = $company = $request->tenant;

            $webinar = Webinar::where('slug',$slug)->first();

            $attendee = new  Webinar_attendee();
            $attendee->company_id = $company->id;
            $attendee->webinar_id = $webinar->id;
            $attendee->user_id = Auth::id();
            $attendee->save();

            $reg = new  Webinar_register();
            $reg->company_id = $company->id;
            $reg->webinar_id = $webinar->id;
            $reg->user_id = Auth::id();
            $reg->registered_date = date('Y-m-d H:i:s');
            $reg->save();


            //redirect users
            return redirect()->to($webinar->link);

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
