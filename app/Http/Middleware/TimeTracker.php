<?php

namespace App\Http\Middleware;

use App\Models\Course_tracker;
use App\Models\Time_tracker;
use Closure;
use Illuminate\Support\Facades\Auth;

class TimeTracker
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        //save cookie
        //get cookie

        if(isset($_COOKIE['dlms_tspsite']))
        {
            $timespent = $_COOKIE['dlms_tspsite'];

            //log cookie
            $time_tracker = new Time_tracker();
            $time_tracker->user_id = Auth::id();
            $time_tracker->timespent = $timespent;
            $time_tracker->save();

            echo  "<script>
                    function eraseTrackingCookie() {
                            document.cookie = ' dlms_tspsite =; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
                        }
                        eraseTrackingCookie()
               </script>";

        }

        if(isset($_COOKIE['cstrck']))
        {
            $cookie = $_COOKIE['cstrck'];

            //split cookie into two parts
            $data_array = explode(",", $cookie);

            $timespent = isset($data_array[0]) ? $data_array[0] : 0;
            $course_id = isset($data_array[1]) ? $data_array[1] : 0;

            //log cookie
            $time_tracker = new Course_tracker();
            $time_tracker->company_id = Auth::user()->company_id;
            $time_tracker->department_id = Auth::user()->department_id;
            $time_tracker->course_id = $course_id;
            $time_tracker->user_id = Auth::id();
            $time_tracker->timespent = $timespent;
            $time_tracker->save();

            echo  "<script>
                    function eraseTrackingCookie() {
                            document.cookie = ' cstrck =; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
                        }
                        eraseTrackingCookie()
               </script>";

        }


        return $next($request);
    }
}
