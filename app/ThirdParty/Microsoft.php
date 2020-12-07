<?php


namespace App\ThirdParty;


use App\Models\Webinar;

class Microsoft
{
    protected $client_id;
    protected $client_secret;
    protected $tenant_id;
    protected $token;
    protected $base_url;

    public function __construct()
    {
        $this->client_id = config('teams.client_id');
        $this->client_secret = config('teams.client_secret');
        $this->tenant_id = config('teams.tenant_id');
        $this->base_url = config('teams.base_url');
    }

    protected function postRequest($payload, $url, $headers=array())
    {
        $curl = curl_init();

        if(is_array($headers) && count($headers)>0)
        {
            $_headers = $headers;
        } else {
            $_headers = [
                "Authorization: Bearer ",
                "Content-Type: application/json",
                "Accept: application/json",
                "Accept-Language: en"
            ];
        }

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => $_headers,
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

    public function getApplicationToken()
    {

        $url = 'https://login.microsoftonline.com/' . $this->tenant_id. '/oauth2/v2.0/token';

        $payload['client_id'] = $this->client_id;
        $payload['client_secret'] = $this->client_secret;
        $payload['grant_type'] = "client_credentials";
        $payload['scope'] = "https://graph.microsoft.com/.default";

        $headers['Content-Type'] = 'application/x-www-form-urlencoded';


        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($payload),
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

    public function authorizeToken()
    {

        $url = 'https://login.microsoftonline.com/' . $this->tenant_id. '/oauth2/v2.0/authorize';

        $redirect_uri = config('teams.OAUTH_REDIRECT_URI');

        $url .= "?response_type=code";
        $url .= "&response_mode=query";
        $url .= "&state=12345";
        $url .= "&redirect_uri=".urlencode($redirect_uri);
//        $url .= "&scope=https://graph.microsoft.com/.default";
//        $url .= "&scope=OnlineMeetings.ReadWrite%20User.Read";
        $url .= "&scope=OnlineMeetings.ReadWrite";
        $url .= "&client_id=" . $this->client_id;

        header('Location: ' . $url);
        exit();
    }

    public function getAccessToken($auth_code)
    {

        $url = 'https://login.microsoftonline.com/' . $this->tenant_id. '/oauth2/v2.0/token';

        $redirect_uri = config('teams.OAUTH_REDIRECT_URI');

        $payload['code'] =  $auth_code;
        $payload['client_id'] =    $this->client_id;
        $payload['client_secret'] =    $this->client_secret;
        $payload['redirect_uri'] =    $redirect_uri;
        $payload['grant_type'] =   'authorization_code';
//        $payload['scope'] = urlencode("https://graph.microsoft.com/.default");
//        $payload['scope'] = urlencode("OnlineMeetings.ReadWrite%20User.Read");
        $payload['scope'] = urlencode("OnlineMeetings.ReadWrite");


        $data = http_build_query($payload);


        $headers['Content-Type'] = 'application/x-www-form-urlencoded';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => $headers,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return $this->exception($err);
        }

        $content = json_decode($response);

        session(['access_token'=>$content->access_token]);

        return $content;
    }

    public function exception($ex)
    {
        report($ex);
        $data['api_status'] = false;
        $data['msg'] = 'Unable to perform action at this time.'. $ex->getMessage();

        return (object) $data;
    }

    public function createAMeeting(Webinar $webinar)
    {

        try {
            $url = config('teams.graph_api_endpoint') . '/v1.0/me/onlineMeetings';
            $token = session()->pull('access_token');
            $headers = [
                "Authorization: Bearer ".$token,
                "Content-Type: application/json",
            ];


            $raw_startdatetime =  $webinar->date.' '.$webinar->start_time.'.000000';
            $raw_enddatetime =  $webinar->date.' '.$webinar->end_time.'.000000';

            $startDateTime = new \DateTime($raw_startdatetime, new \DateTimeZone('Africa/Lagos'));
            $endDateTime = new \DateTime($raw_enddatetime, new \DateTimeZone('Africa/Lagos'));


            $payload = array();
            $payload['startDateTime']   = $startDateTime->format('Y-m-d\TH:i:s.uP');
            $payload['endDateTime']   = $endDateTime->format('Y-m-d\TH:i:s.uP');
            $payload['subject']  = $webinar->name;


            $curl = curl_init();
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

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function getMeeting(Webinar $webinar)
    {

        try {
            $response = unserialize($webinar->response);
            $url = config('teams.graph_api_endpoint') . '/v1.0/communications/onlineMeetings/?$filter=id%20eq%20'."'".$response->id."'";

            $token = $this->getApplicationToken();

            $headers = [
                "Authorization: Bearer ".$token->access_token,
                "Content-Type: application/json",
            ];


//            $raw_startdatetime =  $webinar->date.' '.$webinar->start_time.'.000000';
//            $raw_enddatetime =  $webinar->date.' '.$webinar->end_time.'.000000';
//
//            $startDateTime = new \DateTime($raw_startdatetime, new \DateTimeZone('Africa/Lagos'));
//            $endDateTime = new \DateTime($raw_enddatetime, new \DateTimeZone('Africa/Lagos'));
//
//
//            $payload = array();
//            $payload['startDateTime']   = $startDateTime->format('Y-m-d\TH:i:s.uP');
//            $payload['endDateTime']   = $endDateTime->format('Y-m-d\TH:i:s.uP');
//            $payload['subject']  = $webinar->name;


            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_CUSTOMREQUEST => "GET",
//                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => $headers,
            ));

            $response = curl_exec($curl);
            $err = curl_error($curl);
            curl_close($curl);

            if ($err) {
                return $this->exception($err);
            }

            return json_decode($response);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

}
