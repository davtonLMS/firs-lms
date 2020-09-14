<?php


namespace App\ThirdParty;


class Microsoft
{
    protected $client_id;
    protected $client_secret;
    protected $tenant_id;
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

    public function getToken() {

        $url = 'https://login.microsoftonline.com/' . $this->tenant_id. '/oauth2/v2.0/token';

        $payload = "client_id=" . $this->client_id ."&scope=".urlencode('https://graph.microsoft.com/.default');
        $payload .= "&client_secret=" . $this->client_secret ."&grant_type=client_credentials";
        $headers['Content-Type'] = 'application/x-www-form-urlencoded';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $payload,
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

    public function authorizeToken() {

        $url = 'https://login.microsoftonline.com/common/oauth2/v2.0/authorize';


//        https://login.microsoftonline.com/common/oauth2/v2.0/authorize?
//        client_id=6731de76-14a6-49ae-97bc-6eba6914391e
//        &response_type=code
//        &redirect_uri=http%3A%2F%2Flocalhost%2Fmyapp%2F
//        &response_mode=query
//        &scope=offline_access%20user.read%20mail.read
//        &state=12345

        $redirect_uri = config('teams.OAUTH_REDIRECT_URI');

        $url .= "?response_type=code";
        $url .= "&response_mode=query";
        $url .= "&state=12345";
        $url .= "&redirect_uri=".urlencode($redirect_uri);
        $url .= "&scope=https://graph.microsoft.com/.default";
        $url .= "&client_id=" . $this->client_id;

        return $url;
        exit;

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => "GET",
//            CURLOPT_HTTPHEADER => $headers,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {

            return $this->exception($err);
        }

        dd($response);

        return json_decode($response);
    }

    public function getAccessToken() {

        $directory = '7443ebd6-96cd-41af-be34-c37e7924f194';
//        $url = 'https://login.microsoftonline.com/' . $this->tenant_id. '/oauth2/v2.0/token';
        $url = 'https://login.microsoftonline.com/' . $directory. '/oauth2/token';

        $payload = "grant_type=password";
        $payload .= "&client_id=" . $this->client_id;
        $payload .= "&client_secret=" . $this->client_secret;
        $payload .= "&resource=https://graph.microsoft.com";
        $payload .= "&username=Davton LMS";
        $payload .= "&password=D@vton8020";


        $headers['Content-Type'] = 'application/x-www-form-urlencoded';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $payload,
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

    public function exception($ex)
    {
        report($ex);
        $data['api_status'] = false;
        $data['msg'] = 'Unable to perform action at this time.'. $ex->getMessage();

        return (object) $data;
    }

    public function createAMeeting()
    {

        try {
            $url = config('teams.graph_api_endpoint') . '/beta//me/onlineMeetings';
            $url = config('teams.graph_api_endpoint') . '/v1.0/me/onlineMeetings';

            $token = $this->getToken();

            $headers = [
                "Authorization: Bearer ".$token->access_token,
                "Content-Type: application/json",
//                "Accept: application/json",
                "Accept-Language: en"
            ];


            $payload = array();
            $payload['subject']  = 'Test Webinar';
            $payload['startDateTime']   = "2020-09-25T14:30:34.2444915-07:00";
            $payload['endDateTime']   = "2020-09-25T15:00:34.2464912-07:00";

            return $this->postRequest($payload, $url, $headers);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

}
