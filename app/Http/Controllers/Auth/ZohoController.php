<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyZoho;
use App\Models\Role;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers;
use App\User;
use Illuminate\Support\Facades\Auth;

class ZohoController extends Controller
{
    public function redirectToZoho(Request $request)
    {

        $company_id = $request->query('company_id'); // returns "external"
        $companyZoho = CompanyZoho::where('company_id',$company_id)->first();

        return Socialite::driver('zoho')
            ->with([
                'client_id' => $companyZoho->client_id,
                'client_secret' => $companyZoho->client_secret,
                'redirect_uri' => route('login.zoho.callback'),
            ])
            ->redirect();
    }

    public function handleZohoCallback(Request $request)
    {

        $host = $request->getHost();
        $company = Company::where('custom_domain', $host)->first();
        $companyZoho = CompanyZoho::where('company_id',$company->id)->first();

//        $zohoUser = Socialite::driver('zoho')
//            ->with([
//                'client_id' => $companyZoho->client_id,
//                'client_secret' => $companyZoho->client_secret,
//                'redirect_uri' => route('login.zoho.callback'),
//            ])
//            ->user();



        $code = $request->query('code');
//        $companyId = session('zoho_company_id');

//        $company = Company::findOrFail($companyId);
//        $companyZoho = CompanyZoho::where('company_id', $companyId)->firstOrFail();

        // Step 1: Exchange code for access token
        $response = Http::asForm()->post('https://accounts.zoho.com/oauth/v2/token', [
            'grant_type'    => 'authorization_code',
            'client_id'     => $companyZoho->client_id,
            'client_secret' => $companyZoho->client_secret,
            'redirect_uri'  => route('login.zoho.callback'),
            'code'          => $code,
        ]);

        if (!$response->ok()) {
            return response()->json(['error' => 'Failed to get access token', 'details' => $response->json()], 400);
        }

        $accessToken = $response['access_token'];

        // Step 2: Use access token to fetch user info
        $userResponse = Http::withToken($accessToken)
            ->get('https://accounts.zoho.com/oauth/user/info');

        if (!$userResponse->ok()) {
            return response()->json(['error' => 'Failed to get user info', 'details' => $userResponse->json()], 400);
        }

        $zohoUser = $userResponse->json();




dd($zohoUser);



        $localUser = User::updateOrCreate(
            ['zoho_id' => $zohoUser->id], // this is the zuid
            [
                'firstname' => $zohoUser->name,
                'role_id' =>Role::getId('staff'),
                'phone' =>$zohoUser->id,
                'company_id'=>$company->id,
                'email' => $zohoUser->email]
        );

        Auth::login($localUser);

//        $domain = 'https://'.$company->custom_domain.'/sf/dashboard';

        return redirect('/sf/dashboard');
    }
}

