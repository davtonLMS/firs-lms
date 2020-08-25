<?php


namespace App\ThirdParty;


use App\Models\Setting;

class Zoom
{

    protected $api_key;
    protected $api_secret;
    protected $base_url;

    public function __construct()
    {
        $this->api_key = config('zoom.api_key');
        $this->api_secret = config('zoom.api_secret');
        $this->base_url = config('zoom.base_url');
    }

    protected function postRequest($payload, $url)
    {
        $curl = curl_init();

        $token = $this->getJwtToken();

        $headers = [
            "authorization: Bearer " . $token,
            "Content-Type: application/json",
            "Accept: application/json"
        ];

        $url = $this->base_url . $url;

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => $headers,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {

            return $this->exception($err);
        }

        return json_decode($response);
    }

    protected function getRequest($url)
    {
        $curl = curl_init();

        $headers = [
            "authorization: Bearer " . $this->secret_key,
            "Content-Type: application/json",
            "cache-control: no-cache"
        ];

        $url = $this->base_url . $url;

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => $headers,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {

            return $this->exception($err);
        }

        return json_decode($response);
    }


    protected function getJwtToken() {
        $payload = [
            'iss' => $this->api_key, // Issuer of the token
//            'sub' => "secure", // Subject of the token
            'iat' => time(), // Time when JWT was issued.
            'exp' => time()+ (60 * 60) // Expiration time, in 3 days time
        ];

        // As you can see we are passing `JWT_SECRET` as the second parameter that will
        // be used to decode the token in the future.
        return \Firebase\JWT\JWT::encode($payload, $this->api_secret);
    }


    public function exception($ex)
    {
        report($ex);
        $data['api_status'] = false;
        $data['msg'] = 'Unable to perform action at this time.'. $ex->getMessage();

        return (object) $data;
    }

    public function createWebinar()
    {

        try {
            $url = 'users/tobi@davtonlearn.com/webinars';
//            $url = 'users/me/webinars';

            $post_time  = '2020-08-29';
            $start_time = gmdate("Y-m-d\TH:i:s", strtotime($post_time));
            $payload = array();

            $payload['topic']  = 'Test Webinar';
            $payload['type']   = 5;
            $payload['start_time']       = !empty($data['type']) ? $data['type'] : 2; //Scheduled
            $payload['duration'] = '60';
            $payload['timezone']   = 'Africa/Lagos';
            $payload['password']   = 'kore';
            $payload['agenda']   = 'agenda';
            $payload['recurrence']['type']   = 1;
            $payload['recurrence']['repeat_interval']   = 1;
            $payload['recurrence']['end_date_time']   = '2020-09-22T06:59:00Z';
            $payload['settings']['host_video']   = "true";
            $payload['settings']['panelists_video']   = "true";
            $payload['settings']['practice_session']   = "true";
            $payload['settings']['hd_video']   = "true";
            $payload['settings']['approval_type']   = 0;
            $payload['settings']['registration_type']   = 2;
            $payload['settings']['audio']   = "both";
            $payload['settings']['auto_recording']   = "none";
            $payload['settings']['enforce_login']   = "false";
            $payload['settings']['close_registration']   = "true";
            $payload['settings']['show_share_button']   = "true";
            $payload['settings']['allow_multiple_devices']   = "false";
            $payload['settings']['registrants_email_notification']   = "true";


            return $this->postRequest($payload, $url);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function createAMeeting($data = array())
    {
        $post_time  = $data['start_date'];
        $start_time = gmdate("Y-m-d\TH:i:s", strtotime($post_time));
        $createAMeetingArray = array();
        if (!empty($data['alternative_host_ids'])) {
            if (count($data['alternative_host_ids']) > 1) {
                $alternative_host_ids = implode(",", $data['alternative_host_ids']);
            } else {
                $alternative_host_ids = $data['alternative_host_ids'][0];
            }
        }
        $createAMeetingArray['topic']      = $data['topic'];
        $createAMeetingArray['agenda']     = !empty($data['agenda']) ? $data['agenda'] : "";
        $createAMeetingArray['type']       = !empty($data['type']) ? $data['type'] : 2; //Scheduled
        $createAMeetingArray['start_time'] = $start_time;
        $createAMeetingArray['timezone']   = 'PST';
        $createAMeetingArray['password']   = !empty($data['password']) ? $data['password'] : "";
        $createAMeetingArray['duration']   = !empty($data['duration']) ? $data['duration'] : 60;
        $createAMeetingArray['settings']   = array(
            'join_before_host'  => !empty($data['join_before_host']) ? true : false,
            'host_video'        => !empty($data['option_host_video']) ? true : false,
            'participant_video' => !empty($data['option_participants_video']) ? true : false,
            'mute_upon_entry'   => !empty($data['option_mute_participants']) ? true : false,
            'enforce_login'     => !empty($data['option_enforce_login']) ? true : false,
            'auto_recording'    => !empty($data['option_auto_recording']) ? $data['option_auto_recording'] : "none",
            'alternative_hosts' => isset($alternative_host_ids) ? $alternative_host_ids : ""
        );
        return $this->sendRequest($createAMeetingArray);
    }
}
