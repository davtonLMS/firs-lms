<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyZoho;
use App\Models\Role;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers;
use App\User;
use Illuminate\Support\Facades\Auth;

class ZohoController extends Controller
{
    public function redirectToZoho(Request $request)
    {

        $company_id = $request->query('company_id'); // returns "external"
        $companyZoho = CompanyZoho::where('company_id', $company_id)->first();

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
        $companyZoho = CompanyZoho::where('company_id', $company->id)->first();

        $code = $request->query('code');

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

        $responseData = $response->json();
        $accessToken = $responseData['access_token'];

        // Step 2: Use access token to fetch user info
        $userResponse = Http::withToken($accessToken)->get('https://accounts.zoho.com/oauth/user/info');

        if (!$userResponse->ok()) {
            return response()->json(['error' => 'Failed to get user info', 'details' => $userResponse->json()], 400);
        }

        $zohoUser = $userResponse->json();



        $parts = explode('@', $zohoUser['Email']);
        $domainParts = explode('.', $parts[1]);
        $emailDomain = $domainParts[0];


        if ($emailDomain != $company->domain) {
            return redirect('/login')->with('error', 'invalid account!');;
        }

        // $localUser = User::updateOrCreate(
        //     ['zoho_id' => $zohoUser['ZUID']], // this is the zuid
        //     [
        //         'firstname' => $zohoUser['First_Name'],
        //         'role_id' => Role::getId('staff'),
        //         'phone' => $zohoUser['ZUID'],
        //         'company_id' => $company->id,
        //         'password_update'=>1,
        //         'email' => $zohoUser['Email']
        //     ]
        // );


        $localUser = User::where('zoho_id', $zohoUser['ZUID'])->first();

        if (!$localUser) {
            $localUser = User::where('email', $zohoUser['Email'])->first();
        }

        if ($localUser) {
            $localUser->update([
                'zoho_id' => $zohoUser['ZUID'],
                'firstname' => $zohoUser['First_Name'],
                'role_id' => Role::getId('staff'),
                'phone' => $zohoUser['ZUID'],
                'company_id' => $company->id,
                'password_update' => 1,
                'email' => $zohoUser['Email'], // keep it updated just in case
            ]);
        } else {
            $localUser = User::create([
                'zoho_id' => $zohoUser['ZUID'],
                'firstname' => $zohoUser['First_Name'],
                'role_id' => Role::getId('staff'),
                'phone' => $zohoUser['ZUID'],
                'company_id' => $company->id,
                'password_update' => 1,
                'email' => $zohoUser['Email'],
            ]);
        }

        Auth::login($localUser);

        $role = $localUser->role;
        if (is_object($role)) {
            if ($role->slug == 'staff') {
                return redirect('/sf/dashboard');
            } else {
                return redirect('/hr/dashboard');
            }
        } else {
            return redirect('/sf/dashboard');
        }
        // return redirect('/sf/dashboard');
    }
}
