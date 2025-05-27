<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Role;
use Illuminate\Http\Request;


use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers;
use App\User;
use Illuminate\Support\Facades\Auth;

class ZohoController extends Controller
{
    public function redirectToZoho()
    {
        return Socialite::driver('zoho')->redirect();
    }

    public function handleZohoCallback()
    {
        $zohoUser = Socialite::driver('zoho')->user();

        //get email identifier
        $domain = substr(strrchr($zohoUser->email, "@"), 1); // "example.com"
        $parts = explode('.', $domain);

        $emailDomain = ucfirst($parts[0]);

        $company = null;

        if(strtolower($emailDomain) == 'accionmfb'){
            $company = Company::where('slug',$emailDomain)->first();
        }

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

