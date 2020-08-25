<?php

namespace App\ThirdParty;

use App\User;
use App\Models\Setting;


use App\Jobs\SendEmail;
use Carbon\Carbon;

class Paystack
{

    protected $secret_key;
    protected $public_key;
    protected $base_url;
    protected $mode;

    const PAYSTACK_SK = 'sk_live_d1f6155a6ea2d7a2fb5fcc8dc698ff683d8ba7a5';
    const PAYSTACK_PK = 'pk_live_81e7490dd7106bc2243e99d12ab235f8932a8135';
    const PAYSTACK_SK_STAGE = 'sk_test_5867e6a40a67f26cb18e189a1e6fa8d20cbbb8dc';
    const PAYSTACK_PK_STAGE = 'pk_test_505abc96d1b158b6f8f501f6d1b08bc143ceb58b';
    const BASE_URL = 'https://api.paystack.co';
    const BALANCE = '/balance';
    const TRANSFER_RECIPIENT = '/transferrecipient';
    const TRANSFER = '/transfer';
    const PLAN = '/plan';
    const BANK = '/bank';
    const INITIALIZE = '/transaction/initialize';
    const VERIFY = '/transaction/verify';
    const CHARGE_CARD = '/transaction/charge_authorization';
    const FINALIZE_TRANSFER = '/transfer/finalize_transfer';
    const CUSTOMER = '/customer';
    const RESOLVE_BANK = '/bank/resolve?account_number=';


    public function __construct()
    {
        $mode = Setting::getValue('site_mode');
        $this->mode = $mode;
        if($mode == 'test'){
            $this->secret_key = self::PAYSTACK_SK_STAGE;
            $this->public_key = self::PAYSTACK_PK_STAGE;
        } else {
            $this->secret_key = self::PAYSTACK_SK;
            $this->public_key = self::PAYSTACK_PK;
        }

        $this->base_url = self::BASE_URL;
    }

    protected function postRequest($payload, $url)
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

    public function exception($ex)
    {
        report($ex);
        $data['api_status'] = false;
        $data['msg'] = 'Unable to perform action at this time.'. $ex->getMessage();

        return (object) $data;
    }

    public function getRecipientCode(Object $param)
    {

        try {
            $narration = 'Get Transfer Recipienct';

            if ($this->mode == 'test') {
                $payload['account_number'] = '0000000000';
                $payload['bank_code'] = '057';
            } else {
                $payload['account_number'] = $param->account_number;
                $payload['bank_code'] = $param->bank_code;
            }

            return $this->postRequest($payload, self::TRANSFER_RECIPIENT);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function transferRecipient(Array $payload)
    {
        try {
            return $this->postRequest($payload, self::TRANSFER);
        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function getBalance()
    {
        try {
            $response = $this->getRequest(self::TRANSFER);

            if($response->status == true){
                return $response->data[0]->balance / 100;
            } else {
                return '';
            }

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function createPlan(Array $payload)
    {
        try {
            return $this->postRequest($payload,self::PLAN);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function isPlanExist($plan_code)
    {
        //GET SUBSCRIPTION CODE FOR USER
        try {

            $url = self::PLAN .'/'. rawurlencode($plan_code);
            return $this->getRequest($url);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function getBanks()
    {
        try {

            $url = self::BANK;
            return $this->getRequest($url);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function init(Object $param)
    {

        try {

            $payload['email'] = $param->email;
            $payload['amount'] = $param->amount;
            $payload['reference'] = $param->reference;
            $payload['callback_url'] = $param->callback_url;

            return $this->postRequest($payload, self::INITIALIZE);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function verify($reference)
    {
        try {

            $url = self::VERIFY . '/' . rawurlencode($reference);
            return $this->getRequest($url);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function charge(Object $param)
    {
        try {

            $payload['email'] = strtolower($param->email);
            $payload['amount'] = $param->amount * 100; //convert naira to kobo
            $payload['authorization_code'] = $param->auth_code;
            $payload['reference'] = $param->reference ;

            return $this->postRequest($payload, self::CHARGE_CARD);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function setSubscription($customer_code)
    {

        try {

            $url = self::CUSTOMER . '/' . rawurlencode($customer_code);
            $response = $this->getRequest($url);

            if(is_object($response->data)){
                if(is_object($response->data->subscriptions)) {
                    $last_subscription = end($response->data->subscriptions);
                    $subscription_code = $last_subscription->subscription_code;
                    return $subscription_code;
                } else {
                    return '';
                }
            } else {
                return '';
            }

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

    public function finalizeTransfer(Object $param)
    {
        try {

            $payload['otp'] = $param->otp;
            $payload['transfer_code'] = $param->transfer_code;

            return $this->postRequest($payload, self::FINALIZE_TRANSFER);

        } catch (\Exception $ex){
            return $this->exception($ex);
        }
    }

}
