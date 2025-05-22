<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Webinar;
use App\Models\Webinar_attendee;
use App\Models\Webinar_hr;
use App\Models\Webinar_register;
use Carbon\Carbon;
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

            $this->data['webinars'] = Webinar_hr::where('user_id', $user_id)
                ->with('webinar')
                ->orderBy('id', 'desc')
                ->paginate($this->page_count);

            return view('staff.webinar.staff_webinar')->with($this->data);
        } catch (\Exception $e) {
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
                $error_msg = implode(",", $validator->messages()->all()); 
                return redirect('sf/webinar')->with('error', $error_msg);
            }

            $this->data['company'] = $company = $request->tenant;

            $this->data['webinar'] = $webinar = Webinar::where('slug', $slug)->first();

            $webinar->speaker = json_decode($webinar->speaker, true);
            $webinar->speaker_bio = json_decode($webinar->speaker_bio, true);


            return view('staff.webinar.staff_webinar_detail')->with($this->data);
        } catch (\Exception $e) {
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
                $error_msg = implode(",", $validator->messages()->all());
                return redirect('sf/webinar')->with('error', $error_msg);
            }

            $this->data['company'] = $company = $request->tenant;

            $webinar = Webinar::where('slug', $slug)->first();

            if (!$webinar) {
                return redirect('sf/webinar')->with('error', "Webinar not found");
            }

            // Set timezone to GMT+1
            $currentTime = Carbon::now('GMT+1');
            $startTime = Carbon::parse($webinar->start_time, 'GMT+1');
            $endTime = $webinar->end_time ? Carbon::parse($webinar->end_time, 'GMT+1') : $startTime->copy()->addHours(2);;

            // dd($currentTime, $startTime, $endTime);

            // dd($currentTime->toDateTimeString() , $startTime->toDateTimeString(), $endTime->toDateTimeString(), $currentTime->greaterThan($endTime), $currentTime->lessThan($startTime), $currentTime->greaterThan($startTime->copy()->addMinutes($webinar->duration / 2)), $currentTime->diffInMinutes($startTime) <= 30, $webinar->duration);

            $durationInMinutes = $startTime->diffInMinutes($endTime);
            $isPastHalfway = $currentTime->greaterThan($startTime->copy()->addMinutes($durationInMinutes / 2));
            $existingAttendee = Webinar_attendee::where('webinar_id', $webinar->id)
                ->where('user_id', Auth::id())
                ->first();

            if ($existingAttendee) {
                // return redirect()->to($webinar->link)
                $link = $webinar->link;

                if (!str_starts_with($link, 'http://') && !str_starts_with($link, 'https://')) {
                    $link = 'https://' . ltrim($link, '/');
                }

                return redirect()->away($link);
            }

            // If webinar has ended
            if ($currentTime->greaterThan($endTime)) {
                return back()->with('error', "Webinar has already ended.");
            }

            // If joining too early (e.g., more than 15 mins before start)
            if ($currentTime->lessThan($startTime->copy()->subMinutes(15))) {
                return back()->with('error', "Too early to join this webinar.");
                // return response()->json(['message' => 'Too early to join this webinar.'], 403);
            }

            // Determine remark
            if ($currentTime->lessThan($startTime)) {
                $remark = 'early bird';
            }  elseif ($currentTime->diffInMinutes($startTime) <= 30) {
                $remark = 'present';
            }
            elseif ($isPastHalfway) {
                $remark = 'late';
            } else {
                $remark = 'present';
            }

            $attendee = new  Webinar_attendee();
            $attendee->company_id = $company->id;
            $attendee->webinar_id = $webinar->id;
            $attendee->user_id = Auth::id();
            $attendee->remark = $remark;
            $attendee->save();

            $reg = new  Webinar_register();
            $reg->company_id = $company->id;
            $reg->webinar_id = $webinar->id;
            $reg->user_id = Auth::id();
            $reg->registered_date = date('Y-m-d H:i:s');
            $reg->save();


            //redirect users
            // return redirect()->to($webinar->link);
            $link = $webinar->link;

            if (!str_starts_with($link, 'http://') && !str_starts_with($link, 'https://')) {
                $link = 'https://' . ltrim($link, '/');
            }

            return redirect()->away($link);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
