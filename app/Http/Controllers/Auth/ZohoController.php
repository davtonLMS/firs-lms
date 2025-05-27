<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyZoho;
use App\Models\Role;
use Illuminate\Http\Request;


use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers;
use App\User;
use Illuminate\Support\Facades\Auth;

class ZohoController extends Controller
{
    public function redirectToZoho(Request $request)
    {
//        return Socialite::driver('zoho')->redirect();

        $company_id = $request->query('company_id'); // returns "external"

        $company = Company::where('id',$company_id)->first();
        $companyZoho = CompanyZoho::where('company_id',$company_id)->first();

        return Socialite::driver('zoho')
            ->with([
                'client_id' => $companyZoho->client_id,
                'client_secret' => $companyZoho->client_secret,
                'redirect' => 'https://'.$company->custom_domain.'/login/zoho/callback',
            ])
            ->redirect();
    }

    public function handleZohoCallback(Request $request)
    {

        $host = $request->getHost();
        $company = Company::where('custom_domain', $host)->first();

        $company = Company::where('id',$company->id)->first();
        $companyZoho = CompanyZoho::where('company_id',$company->id)->first();


        $zohoUser = Socialite::driver('zoho')
            ->with([
                'client_id' => $companyZoho->client_id,
                'client_secret' => $companyZoho->client_secret,
                'redirect' => 'https://'.$company->custom_domain.'/login/zoho/callback',
            ])
            ->user();

        //get email identifier
//        $domain = substr(strrchr($zohoUser->email, "@"), 1); // "example.com"
//        $parts = explode('.', $domain);
//
//        $emailDomain = ucfirst($parts[0]);
//
//        $company = null;
//
//        if(strtolower($emailDomain) == 'accionmfb'){
//            $company = Company::where('slug',$emailDomain)->first();
//        }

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

        return redirect('/sf/dashboard');
    }
}

