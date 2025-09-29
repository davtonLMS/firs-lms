<?php

namespace App\Services;

use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\ProviderInterface;
use Laravel\Socialite\Two\User;

class ZohoProvider extends AbstractProvider implements ProviderInterface
{
    protected function getAuthUrl($state)
    {
        return $this->buildAuthUrlFromBase(config('services.zoho.authorize_url'), $state);
    }

    protected function getTokenUrl()
    {
        return config('services.zoho.token_url');
    }

    protected function getUserByToken($token)
    {
        $response = $this->getHttpClient()->get(config('services.zoho.userinfo_url'), [
            'headers' => ['Authorization' => 'Zoho-oauthtoken ' . $token],
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    protected function mapUserToObject(array $user)
    {
        return (new User())->setRaw($user)->map([
            'id' => $user['users'][0]['id'],
            'name' => $user['users'][0]['full_name'],
            'email' => $user['users'][0]['email'],
        ]);
    }
}

?>
