<?php

namespace App\Http\Middleware;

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

            $blank = setcookie('dlms_tspsite', '', time() - 3600);

//            unset($_COOKIE['dlms_tspsite']);
        }


        return $next($request);
    }
}
