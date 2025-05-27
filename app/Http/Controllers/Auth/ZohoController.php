<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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

        $localUser = User::updateOrCreate(
            ['zoho_id' => $zohoUser->id], // this is the zuid
            [
                'firstname' => $zohoUser->name,
                'role_id' =>Role::getId('staff'),
                'email' => $zohoUser->email]
        );

        Auth::login($localUser);

        return redirect('/sf/dashboard');
    }
}

