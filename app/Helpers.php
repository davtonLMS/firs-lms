<?php

use Illuminate\Http\Request;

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
        return "<span>&#8358;</span>" . number_format($price, 2);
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

if(! function_exists('push_toweb')){
    function push_toweb($pusharray, $user_id)
    {

        if(getConfig('app.env') == 'production'){

            $token = Token::where('user_id',$user_id)->get();

            if(!is_null($token)){
                foreach ($token as $item) {
                    $vap_public_key = getConfig('app.push_vap_public_key');
                    $vap_private_key = getConfig('app.push_vap_private_key');
                    $public_key = $item->publickey;
                    $endpoint = $item->endpoint;
                    $authKey = $item->auth;

                    $subject = getConfig('app.name').' | '.$pusharray['web_subject'];

                    $auth = array( 'VAPID' =>
                        array('subject'=>$subject,'publicKey'=>$vap_public_key,'privateKey'=>$vap_private_key)
                    );

                    $subscription = PushSubscription::create([
                        'endpoint'=>$endpoint, 'publicKey'=>$public_key, 'authToken'=>$authKey]);

                    $payload = '{
                                  "title": "'.$subject.'",
                                  "body": "'.$pusharray['web_body'].'",
                                  "icon": "'.$pusharray['web_icon'].'",
                                  "action": "'.$pusharray['web_action'].'",
                                  "requireInteraction": true
                                }';

                    $webPush = new WebPush($auth);

                    // send one notification and flush directly
                    $data = $webPush->sendNotification( $subscription, $payload, true );

                    return json_encode($payload);

                }
            }

        }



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
