<?php

namespace App\ThirdParty;

class Goservice
{

    protected $base_url;
    protected $mode;
    const BASE_URL = 'http://127.0.0.1:3000/';


    public function __construct()
    {
        $this->base_url = self::BASE_URL;
    }

    public function postRequest($payload, $url)
    {
        $curl = \curl_init();

        $headers = [
            "Content-Type: application/json",
            "cache-control: no-cache"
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

            return $this->exceptionTest($err);
        }

        return json_decode($response);
    }

    public function loginWithAD($payload, $url)
    {
        return $this->postRequest($payload, $url);
    }

    public function sendExportMasterReport($url, $emails)
    {
        $curl = \curl_init();

        $url = $this->base_url . $url."?email=".$emails;

        $headers = ["Content-Type: application/json", "cache-control: no-cache"];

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
            dd($err);

            return $this->exception($err);
        }

        return json_decode($response);
    }

    public function callLoginReminder($url)
    {
        $curl = \curl_init();

        $url = $this->base_url . $url;

        $headers = ["Content-Type: application/json", "cache-control: no-cache"];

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
            dd($err);

            return $this->exception($err);
        }

        return json_decode($response);
    }

    public function onboardGroup($id)
    {
        $curl = \curl_init();

        $url = $this->base_url . "onboard/groupmembers/".$id;

        $headers = ["Content-Type: application/json", "cache-control: no-cache"];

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

    public function getRequest($url)
    {
        $curl = \curl_init();

        $url = $this->base_url . $url;

        $headers = ["Content-Type: application/json", "cache-control: no-cache"];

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

    public function exception($ex)
    {
        report($ex);
        $data['api_status'] = false;
        $data['msg'] = 'Unable to perform action at this time.'. $ex;

        return (object) $data;
    }

    public function exceptionTest($ex)
    {
        report($ex);
        $data['status'] = false;
        $data['message'] = 'Unable to perform action at this time.'. $ex;

        return (object) $data;
    }
}
