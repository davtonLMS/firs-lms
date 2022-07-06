<?php

namespace App\Http\Controllers;

use App\Models\Pushmsg;
use Illuminate\Http\Request;
use App\User;

class WebNotificationController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('home');
    }

    public function storeToken(Request $request)
    {
        auth()->user()->update(['device_key' => $request->token]);
        return response()->json(['Token successfully stored.']);
    }

    public function sendWebNotification(Request $request)
    {

        $model = new Pushmsg();
        $model->company_id = $request->company_id;
        $model->name = $request->name;
        $model->body = $request->body;
        $model->save();


        $FcmToken = User::whereNotNull('device_key')->where('company_id',$request->company_id)->pluck('device_key')->all();

        $serverKey = getConfig('app.pushKey');

        $data = [
            "registration_ids" => $FcmToken,
            "notification" => [
                "title" => $request->name,
                "body" => $request->body,
            ]
        ];
        $encodedData = json_encode($data);

        $headers = ['Authorization:key='.$serverKey,'Content-Type: application/json',];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        // Disabling SSL Certificate support temporarly
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
        // Execute post
        $result = curl_exec($ch);
        if ($result === FALSE) {
            die('Curl failed: ' . curl_error($ch));
        }
        // Close connection
        curl_close($ch);

        return redirect('hr/pushmsg')->with('success','Message sent');
    }
}
