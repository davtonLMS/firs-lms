<?php

use App\Jobs\GenerateCertificate;
use App\Jobs\SendEmail;
use App\Models\Certificate;
use App\Models\Certificate_user;
use App\Models\Course;
use App\Models\Course_user;
use App\Models\Quiz;
use App\Models\Quiz_result;
use App\Models\Scorm_log;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

if(!function_exists('getCertLink')) {
    function getCertLink($id, $created_at)
    {
        $reference = $id.strtotime($created_at);
        return url("certs/".$reference.'.pdf');
    }
}

if(!function_exists('arrayToObject')) {
    function arrayToObject($array)
    {
        if (!is_array($array)) {
            return $array;
        }

        $object = new stdClass();
        if (is_array($array) && count($array) > 0) {
            foreach ($array as $name => $value) {
                $name = strtolower(trim($name));
                if (!empty($name)) {
                    $object->$name = arrayToObject($value);
                }
            }
            return $object;
        } else {
            return FALSE;
        }
    }
}

if(!function_exists('file_get_contents_curl')) {
    function file_get_contents_curl( $url ) {

        $ch = curl_init();

        curl_setopt( $ch, CURLOPT_AUTOREFERER, TRUE );
        curl_setopt( $ch, CURLOPT_HEADER, 0 );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
        curl_setopt( $ch, CURLOPT_URL, $url );
        curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, TRUE );

        $data = curl_exec( $ch );
        curl_close( $ch );

        return $data;

    }

}

if(!function_exists('getConfig')){
    function getConfig($key)
    {
        $answer = config($key);

        if($answer == ''){
            die($key." does not exist");
        } else {
            return $answer;
        }
    }
}

if(!function_exists('getWeek')){
    function getWeek($date1, $date2)
    {
        $first = \DateTime::createFromFormat('Y-m-d', $date1);
        $second = \DateTime::createFromFormat('Y-m-d', $date2);
        if($date1 > $date2){
            return getWeek($date2, $date1);
        }

        return floor($first->diff($second)->days/7);
    }
}

if(! function_exists('send_sms')){
    function send_sms($sender,$number,$message){

        $message = str_replace(' ', '%20', $message);
        $sender = str_replace(' ', '%20', $sender);

        $username = getConfig('app.sms_username');
        $password = getConfig('app.sms_password');

        $url = "http://smsapi.dudumobile.com/index.php?user=".$username."&pass=".$password."&to=".$number."&from=".$sender."&msg=".$message;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $body = curl_exec($ch);

        if($body){
            $message = 'ok';
        } else {
            $message = 'no';
        }

        return $message;
    }
}

if(!function_exists('days_between')){
    function days_between($from_date, $to_date)
    {
        $datetime1 = new \DateTime($from_date);
        $datetime2 = new \DateTime($to_date);
        $interval = $datetime1->diff($datetime2);
        return $interval->days;
    }
}

if(! function_exists('money_price')){
    function money_price($price)
    {

        setlocale(LC_MONETARY, "en_US");
        $price = str_replace(',', '', $price);
        $price = floatval($price);
        return "₦" . number_format($price, 2);
    }
}

if(! function_exists('money_priceNoDecimal')){
    function money_priceNoDecimal($price){
        setlocale(LC_MONETARY, "en_US");
        $price = str_replace(',', '', $price);
        $price = floatval($price);

        $append = "<span>&#8358;</span>";
        return $append.number_format($price);
    }
}

if(! function_exists('asset_getUrlImage')){
    function asset_getUrlImage($target, $name)
    {

        $extension = 'jpg';
        $filename = $name.".".$extension;
        $upload_file = public_path('images').'/'.$filename;

        $ch = curl_init($target);
        $fp = fopen($upload_file, 'wb');
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_exec($ch);
        curl_close($ch);
        fclose($fp);


        return 'images/'.$filename;

    }
}

if(! function_exists('showImg')){
    function showImg($image_path){

        $img = (is_file(public_path('/').$image_path)) ? $image_path : 'admin/img/avatar.png';

        return asset($img);
    }

}

if(! function_exists('split_words')){
    function split_words($string, $char_num, $charCount=92){
        $string = strip_tags(html_entity_decode($string));

        $checkwords = explode(" ", $string);

        if( count($checkwords) <= $char_num ){
            $final_string = $string;
        } else {
            $final_string = "";
            $words = explode(" ", $string, $char_num);

            if(count($words) == $char_num){
                // $words[$char_num - 1] = '';
                $final_string = implode(" ", $words);
            } else {
                $final_string = implode(" ", $words);
                // $final_string .= $separator;
            }

            $count = strlen($final_string);
            if($count > $charCount){
                $final_string = substr($final_string, 0, $charCount);
            } else {
                $final_string = '';
            }

        }


        return $final_string;
    }
}

if(! function_exists('word_ordinal')){
    function word_ordinal($number) {
        $ends = array('th','st','nd','rd','th','th','th','th','th','th');
        if ((($number % 100) >= 11) && (($number%100) <= 13))
            return $number. 'th';
        else
            return $number. $ends[$number % 10];
    }
}

if(! function_exists('pdfDownload')){
    function pdfDownload($path, $name=''){
        // $filepath = RESOURCE_PATH.$path;
        $name = $name == '' ? 'Profile' : $name;

        if(file_exists($path) && $path != ''){
            $filename = $name; // of course find the exact filename....
            header('Pragma: public');
            header('Expires: 0');
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header('Cache-Control: private', false); // required for certain browsers
            // header('Content-Type: application/pdf');

            header('Content-Disposition: attachment; filename="'. basename($path) . '";');
            header('Content-Transfer-Encoding: binary');
            header('Content-Length: ' . filesize($path));
            readfile($path);
            exit;
            // return Url::templatePath().$path;
        } else {
            return '';
        }
    }
}

if(! function_exists('showBreadcrumb')){
    function showBreadcrumb()
    {
        $array = session('breadcrumb');
        $i=0;

        $breadstring = '<li><a href="'.url('chihome').'" ><i class="fa fa-home"></i>Home</a></li>';
        foreach ($array as  $item) {
            if($item['title'] == 'Home'){

            } else {
                if($item['title'] != ''){
                    if($i == 2){
                        $breadstring .= '<li>'.$item['title'].' </li>';
                    } else {
                        $breadstring .= '<li><a href="'.$item['url'].'" >'.$item['title'].'</a>  </li>';
                    }
                }
            }
            $i++;
        }

        echo  $breadstring;
    }


if(!function_exists('getSecretKey')){
        function getSecretKey()
        {
            $mode = \App\Models\Setting::getValue('mode');
            if($mode == 'live'){
                $key = getConfig('app.paystack_sk');
            } else {
                $key = getConfig('app.paystack_sk_stage');
            }

            return $key;

        }
    }
}

if(!function_exists('setRow')){
    function setRow($page)
    {
        if(isset($_GET['page'])){
            $i = $page * ($_GET['page'] - 1);
            $i++;
        } else {
            $i=1;
        }

        return $i;
    }
}

if(!function_exists('getModels')){
    function getModels($path, $namespace)
    {
        $out = [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(
                $path
            ), \RecursiveIteratorIterator::SELF_FIRST
        );
        foreach ($iterator as $item) {
            /**
             * @var \SplFileInfo $item
             */
            if($item->isReadable() && $item->isFile() && mb_strtolower($item->getExtension()) === 'php'){
                $out[] =  $namespace .
                    str_replace("/", "\\", mb_substr($item->getRealPath(), mb_strlen($path), -4));
            }
        }
        return $out;
    }
}

if(!function_exists('getArray')){
    function getArray($haystack, $column, $value){

        $return_value = [];

        foreach ($haystack as $index => $new_array){
            if(isset($new_array[$column])){
                if($new_array[$column] == $value){
                    $return_value = $new_array;
                }
            }
        }

        return $return_value;
    }
}

if(! function_exists('checkSubscription')){
    function checkSubscription(Request $request, $url){
        $subscription = $request->subscription;


        if(is_null($subscription))
        {
            session(['error'=>'Your subscription has expired, please go to billings to resolve']);
            return redirect($url);
        } else {
            //check if subscription is valid
            if(date('Y-m-d') > $subscription->enddate)
            {
                //subscription has expired
                session(['error'=>'Your subscription has expired, please go to billings to resolve']);
                return redirect($url);
            }
        }
    }
}

if(! function_exists('index')){
    function index($counter){
        $i = $counter;
        echo $counter;
        $i++;
    }
}

if(! function_exists('dtrim')){
    function dtrim($string){
        return trim(preg_replace('/\s\s+/', ' ', $string));
    }
}

if(! function_exists('trimQuiz')){
    function trimQuiz($string){
        $string = trim(preg_replace('/\s\s+/', ' ', $string));
        $newString = str_replace(array("\r", "\n","'"), '', $string);

        return str_replace('"', "", $newString);
    }
}

if(! function_exists('controlEmail')){
    function controlEmail(\App\Models\Mail $mail){
        $mail->to = config('app.control_email');
        $mail->save();
        SendEmail::dispatch($mail);
    }
}

if(! function_exists('setActivePage')){
    function setActivePage($path, $pagename){
        if(isset($path))
        {
            if($path == $pagename)
            {
                return 'active';
            }
        }

        return '';
    }
}

if(! function_exists('searchCompletedCoursesArray')) {
    function searchCompletedCoursesArray($multiArray, $search_val)
    {
        $resultArray = array();
        for ($i = 0; $i < count($multiArray); $i++) {
            $item = $multiArray[$i];

            if ($search_val == 0) {
                if ($item['completed_courses'] == 0) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 1) {
                if ($item['completed_courses'] >= 1 && $item['completed_courses'] <= 5) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 2) {
                if ($item['completed_courses'] >= 6 && $item['completed_courses'] <= 10) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 3) {
                if ($item['completed_courses'] >= 11 && $item['completed_courses'] <= 15) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 4) {
                if ($item['completed_courses'] >= 16 && $item['completed_courses'] <= 20) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 5) {
                if ($item['completed_courses'] >= 21) {
                    array_push($resultArray, $item);
                }
            }

        }

        return $resultArray;
    }
}

if(! function_exists('searchInCompletedArray')) {
    function searchInCompletedArray($multiArray, $search_val)
    {
        $resultArray = array();
        for ($i = 0; $i < count($multiArray); $i++) {
            $item = $multiArray[$i];

            if ($search_val == 1) {
                if ($item['incomplete_courses'] <= 5) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 2) {
                if ($item['incomplete_courses'] >= 6 && $item['incomplete_courses'] <= 15) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 3) {
                if ($item['incomplete_courses'] >= 16) {
                    array_push($resultArray, $item);
                }
            }

        }

        return $resultArray;
    }
}

if(! function_exists('searchAvgScoreArray')) {
    function searchAvgScoreArray($multiArray, $search_val)
    {
        $resultArray = array();
        for ($i = 0; $i < count($multiArray); $i++) {
            $item = $multiArray[$i];

            if ($search_val == 0) {
                if ($item['aggregate_score'] == 0) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 1) {
                if ($item['aggregate_score'] >= 1 && $item['aggregate_score'] <= 49) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 2) {
                if ($item['aggregate_score'] >= 50 && $item['aggregate_score'] <= 59) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 3) {
                if ($item['aggregate_score'] >= 60 && $item['aggregate_score'] <= 69) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 4) {
                if ($item['aggregate_score'] >= 70 && $item['aggregate_score'] <= 79) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 5) {
                if ($item['aggregate_score'] >= 80 && $item['aggregate_score'] <= 100) {
                    array_push($resultArray, $item);
                }
            }
        }

        return $resultArray;
    }
}

if(! function_exists('searchCourseAssignedArray')) {
    function searchCourseAssignedArray($multiArray, $search_val)
    {
        $resultArray = array();
        for ($i = 0; $i < count($multiArray); $i++) {
            $item = $multiArray[$i];

            if ($search_val == 0) {
                if ($item['courses_assigned'] == 0) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 1) {
                if ($item['courses_assigned'] >= 1 && $item['courses_assigned'] <= 5) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 2) {
                if ($item['courses_assigned'] >= 6 && $item['courses_assigned'] <= 10) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 3) {
                if ($item['courses_assigned'] >= 11 && $item['courses_assigned'] <= 15) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 4) {
                if ($item['courses_assigned'] >= 16 && $item['courses_assigned'] <= 20) {
                    array_push($resultArray, $item);
                }
            }

            if ($search_val == 5) {
                if ($item['courses_assigned'] >= 21) {
                    array_push($resultArray, $item);
                }
            }
        }

        return $resultArray;
    }
}

// if(!function_exists('generateCertificate')) {
//     function generateCertificate($company, $course_user)
//     {
//         //get certificate type
//         $certificate_type = Certificate::where('id',$company->certificate_id)->first();

//         if(!is_object($certificate_type)){
//             $certificate_type = Certificate::where('slug','default')->first();
//         }

//         //check if file exists
//         $path = base_path('public/certs/');
//         $reference = $course_user->id.strtotime($course_user->created_at);
//         $file_name = $path.$reference.'.pdf';
//         $url = config('app.domain')."/certview/".$course_user->id."?t=now";
//         $certificate_path = 'certs/'.$reference.'.pdf';


//         $certificate_user = new Certificate_user();
//         $certificate_user->company_id = $course_user->company_id;
//         $certificate_user->certificate_id = $certificate_type->id;
//         $certificate_user->course_id = $course_user->course->id;
//         $certificate_user->user_id = $course_user->user_id;
//         $certificate_user->url = $url;
//         $certificate_user->filename = $file_name;
//         $certificate_user->path = $certificate_path;
//         $certificate_user->save();

//         GenerateCertificate::dispatch($certificate_user);
//     }
// }
if(!function_exists('generateCertificate')) {
    function generateCertificate($company, $course_user)
    {
        //get certificate type
        $certificate_type = Certificate::where('id',$company->certificate_id)->first();

        if(!is_object($certificate_type)){
            $certificate_type = Certificate::where('slug','default')->first();
        }

        //check if file exists
        $path = base_path('public/certs/');
        $reference = $course_user->id.strtotime($course_user->created_at);
        $file_name = $path.$reference.'.pdf';
        //$url = config('app.domain')."/certview/".$course_user->id."?t=now";
        $url = $company->domain . '.' . config('app.domain') . "/certview/" . $course_user->id . "?t=now";
        $certificate_path = 'certs/'.$reference.'.pdf';


        $certificate_user = new Certificate_user();
        $certificate_user->company_id = $course_user->company_id;
        $certificate_user->certificate_id = $certificate_type->id;
        $certificate_user->course_id = $course_user->course->id;
        $certificate_user->user_id = $course_user->user_id;
        $certificate_user->url = $url;
        $certificate_user->filename = $file_name;
        $certificate_user->path = $certificate_path;
        $certificate_user->save();

        GenerateCertificate::dispatch($certificate_user);
    }
}

if(!function_exists('updateMarkScormCourse')) {
    function updateMarkScormCourse($course_user)
    {

        //get max score
        $max_score_model = Scorm_log::where('course_id',$course_user->course_id)
            ->where('user_id',$course_user->user_id)
            ->where('key','cmi.core.score.max')
            ->orderBy('id','desc')
            ->first();

        $total_mark_obtainable = 0;
        if(is_object($max_score_model))
        {
            $total_mark_obtainable = $max_score_model->value_score;
        }

        //get user score
        $user_score = Scorm_log::where('course_id',$course_user->course_id)
            ->where('user_id',$course_user->user_id)
            ->where('key','cmi.core.score.raw')
            ->max('value_score');


        //get time spent
//        $time_spent = Scorm_log::where('course_id',$course_user->course_id)
//            ->where('user_id',$course_user->user_id)
//            ->where('key','cmi.core.session_time')
//            ->get();
//
//        $unix_time = 0;
//        for($i=0; $i<count($time_spent); $i++)
//        {
//            $item = $time_spent[$i];
//
//            $comp_array = explode(':', $item->value);
//
//            $req_time = substr($comp_array[0], -2);
//            $newtime = $req_time.":".$comp_array[1].":".$comp_array[2];
//
//            $unix_time += strtotime($newtime);
//        }
//
//        $formatted_time =  date('H:i:s', $unix_time);
//
//        try {
//            $dt = new DateTime("1970-01-01 $formatted_time", new DateTimeZone('UTC'));
//        } catch (\Exception $e) {
//        }
//        $seconds_spent = (int)$dt->getTimestamp();

        $totalObtainable = $total_mark_obtainable;
        $totalScored = $user_score;

        if ($totalScored > 0) {
            $percentScore = ($totalScored * 100) / $totalObtainable;
        } else {
            $percentScore = $course_user->course->passmark;
        }

        $quizResult = Quiz_result::where('company_id',$course_user->company_id)
            ->where('course_id',$course_user->course_id)
            ->where('user_id',$course_user->user_id)
            ->orderBy('id', 'desc')
            ->first();

        if(!is_object($quizResult)){
            $quizResult = new Quiz_result();
            $quizResult->company_id = $course_user->company_id;
            $quizResult->course_id = $course_user->course_id;
            $quizResult->user_id = $course_user->user_id;
            $quizResult->correct = $user_score;
            $quizResult->active = 1;
            $quizResult->wrong = $total_mark_obtainable - $user_score;
            $quizResult->score = $user_score;
            $quizResult->total = $total_mark_obtainable;
            $quizResult->percent = $percentScore;
            $quizResult->save();
        } else {
            $quizResult->wrong = $total_mark_obtainable - $user_score;
            $quizResult->score = $user_score;
            $quizResult->total = $total_mark_obtainable;
            $quizResult->percent = $percentScore;
            $quizResult->save();
        }




        $updatedCourseUser = updateScormQuizResultToCourse($course_user, $quizResult->id);
        return $updatedCourseUser;
    }
}


if(!function_exists('markScormCourse')) {
    function markScormCourse($course_user)
    {

        //get max score
        $max_score_model = Scorm_log::where('course_id',$course_user->course_id)
            ->where('user_id',$course_user->user_id)
            ->where('key','cmi.core.score.max')
            ->orderBy('id','desc')
            ->first();

        $total_mark_obtainable = 0;
        if(is_object($max_score_model))
        {
            $total_mark_obtainable = $max_score_model->value_score;
        }

        //get user score
        $user_score = Scorm_log::where('course_id',$course_user->course_id)
            ->where('user_id',$course_user->user_id)
            ->where('key','cmi.core.score.raw')
            ->max('value_score');


        $totalObtainable = $total_mark_obtainable;
        $totalScored = $user_score;

        if ($totalScored > 0) {
            $percentScore = ($totalScored * 100) / $totalObtainable;
        } else {
            $percentScore = 0;
        }

        $result = new Quiz_result();
        $result->company_id = $course_user->company_id;
        $result->course_id = $course_user->course_id;
        $result->user_id = $course_user->user_id;
        $result->correct = $user_score;
        $result->active = 1;
        $result->wrong = $total_mark_obtainable - $user_score;
        $result->score = $user_score;
        $result->total = $total_mark_obtainable;
        $result->percent = $percentScore;
        $result->save();


        $updatedCourseUser = saveScormQuizResultToCourse($course_user, $result->id);
        return $updatedCourseUser;
    }
}


if(!function_exists('markScormCourseTest')) {
    function markScormCourseTest($course_user)
    {

        //get max score
        $max_score_model = Scorm_log::where('course_id',$course_user->course_id)
            ->where('user_id',$course_user->user_id)
            ->where('key','cmi.core.score.max')
            ->orderBy('id','desc')
            ->first();

        $total_mark_obtainable = 0;
        if(is_object($max_score_model))
        {
            $total_mark_obtainable = $max_score_model->value;
        }

        //get user score
        $user_score = Scorm_log::where('course_id',$course_user->course_id)
            ->where('user_id',$course_user->user_id)
            ->where('key','cmi.core.score.raw')
            ->max('value');


        //get time spent
        $time_spent = Scorm_log::where('course_id',$course_user->course_id)
            ->where('user_id',$course_user->user_id)
            ->where('key','cmi.core.session_time')
            ->get();

        $unix_time = 0;
        for($i=0; $i<count($time_spent); $i++)
        {
            $item = $time_spent[$i];

            $comp_array = explode(':', $item->value);

            $req_time = substr($comp_array[0], -2);
            $newtime = $req_time.":".$comp_array[1].":".$comp_array[2];

            $unix_time += strtotime($newtime);
        }

        $formatted_time =  date('H:i:s', $unix_time);

        try {
            $dt = new DateTime("1970-01-01 $formatted_time", new DateTimeZone('UTC'));
        } catch (\Exception $e) {
        }
        $seconds_spent = (int)$dt->getTimestamp();

        $totalObtainable = $total_mark_obtainable;
        $totalScored = $user_score;

        if ($totalScored > 0) {
            $percentScore = ($totalScored * 100) / $totalObtainable;
        } else {
            $percentScore = 0;
        }

        $result = new Quiz_result();
        $result->company_id = $course_user->company_id;
        $result->course_id = $course_user->course_id;
        $result->user_id = $course_user->user_id;
        $result->correct = $user_score;
        $result->wrong = $total_mark_obtainable - $user_score;
        $result->score = $user_score;
        $result->total = $total_mark_obtainable;
        $result->percent = $percentScore;
        $result->save();

        $updatedCourseUser = saveQuizResultToCourseTest($course_user);
        return $updatedCourseUser;
    }
}


if(!function_exists('saveScormQuizResultToCourse')) {
    function saveScormQuizResultToCourse($course_user, $quiz_result_id)
    {

        $quizResult = Quiz_result::where('id', $quiz_result_id)->first();

        //check
        $course_user->progress_bar = 100;
        $course_user->completed_date = date('Y-m-d H:i:s');
        $course_user->status_id = Status::getId('completed');;
        $course_user->passmark = $course_user->course->passmark;
        $course_user->score = $quizResult->percent;
        $course_user->save();


        return $course_user;
    }
}


if(!function_exists('updateScormQuizResultToCourse')) {
    function updateScormQuizResultToCourse($course_user, $quiz_result_id)
    {

        $quizResult = Quiz_result::where('id', $quiz_result_id)->first();

        //check if course has quiz attached
//        $attachedQuizCount = Quiz::where('course_id', $course_user->course_id)->count();

//        $averageScore = $quizResult->percent;

//        if ($attachedQuizCount == 0) {
//            $averageScore = 0;
//        }

        //check
        $course_user->passmark = $course_user->course->passmark;
        $course_user->score = $quizResult->percent;
        $course_user->save();


        return $course_user;
    }
}


if(!function_exists('saveQuizResultToCourse')) {
    function saveQuizResultToCourse($course_user)
    {
        $allQuiz = Quiz::where('course_id', $course_user->course_id)->count();

        if ($course_user->course->course_type->slug == 'scorm') {
            $quizResult = Quiz_result::where('course_id', $course_user->course_id)
                ->where('company_id', $course_user->company_id)
                ->where('user_id', $course_user->user_id)
                ->where('active', 1)
                ->has('company')
                ->has('course')
                ->has('user')
                ->sum('percent');
        } else {
            $quizResult = Quiz_result::where('course_user_id', $course_user->id)
//                ->where('company_id', $course_user->company_id)
//                ->where('user_id', $course_user->user_id)
                ->where('active', 1)
                ->has('company')
                ->has('quiz')
                ->has('course')
                ->has('user')
                ->sum('percent');
        }

        //check if course has quiz attached
//        $attachedQuizCount = Quiz::where('course_id', $course_user->course_id)->count();

        if ($allQuiz > 0) {
            $averageScore = $quizResult / $allQuiz;

            if ($course_user->course->passmark > $averageScore) {
                $courseStatusID = Status::getId('uncompleted');
            } else {
                $courseStatusID = Status::getId('completed');
            }

        } else {
            $averageScore = 0;
            $courseStatusID = Status::getId('uncompleted');
        }

        if ($allQuiz == 0) {
            $averageScore = 0;
            $courseStatusID = Status::getId('completed');
        }

        //check
        $course_user->progress_bar = 100;
        $course_user->completed_date = date('Y-m-d H:i:s');
        $course_user->status_id = $courseStatusID;
        $course_user->passmark = $course_user->course->passmark;
        $course_user->score = $averageScore;
        $course_user->save();


        return $course_user;
    }
}


if(!function_exists('saveQuizResultToCourseTest')) {
    function saveQuizResultToCourseTest($course_user)
    {
        $allQuiz = Quiz::where('course_id', $course_user->course_id)->count();

        if ($course_user->course->course_type->slug == 'scorm') {
            $quizResult = Quiz_result::where('course_id', $course_user->course_id)
                ->where('company_id', $course_user->company_id)
                ->where('user_id', $course_user->user_id)
                ->has('company')
                ->has('course')
                ->has('user')
                ->sum('percent');
        } else {
            $quizResult = Quiz_result::where('course_id', $course_user->course_id)
                ->where('company_id', $course_user->company_id)
                ->where('user_id', $course_user->user_id)
                ->has('company')
                ->has('quiz')
                ->has('course')
                ->has('user')
                ->sum('percent');
        }

        //check if course has quiz attached
        $attachedQuizCount = Quiz::where('course_id', $course_user->course_id)->count();

        if ($allQuiz > 0) {
            $averageScore = $quizResult / $allQuiz;

            if ($course_user->course->passmark > $averageScore) {
                $courseStatusID = Status::getId('uncompleted');
            } else {
                $courseStatusID = Status::getId('completed');
            }

        } else {
            $averageScore = 0;
            $courseStatusID = Status::getId('uncompleted');
        }

        if ($attachedQuizCount == 0 && $allQuiz == 0) {
            $averageScore = 0;
            $courseStatusID = Status::getId('completed');
        }

//        echo $course_user->course->passmark;
//        echo "<br>";
//        echo $courseStatusID;
//        echo "<br>";
//        echo $course_user->id;
//        echo "<br>";
//        echo $course_user->course->course_type->slug;
//        echo "<br>";
//        dd($averageScore);

        //check
        $course_user->progress_bar = 100;
        $course_user->status_id = $courseStatusID;
        $course_user->passmark = $course_user->course->passmark;
        $course_user->score = $averageScore;
        $course_user->save();


        return $course_user;
    }
}
