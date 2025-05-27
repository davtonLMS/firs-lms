<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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

        dd($zohoUser);

        // Lookup or create user
        $user = User::firstOrCreate(
            ['email' => $zohoUser->getEmail()],
            ['name' => $zohoUser->getName()]
        );

        Auth::login($user);

        return redirect('/dashboard');
    }
}

