<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OIDCService
{
    protected $config;

    public function __construct()
    {
        $this->config = config('oidc');
    }

    /**
     * Generate authorization URL for OIDC login
     */
    public function getAuthorizationUrl(): array
    {
        $state = $this->generateState();
        session(['oidc_state' => $state]);

        $params = [
            'client_id' => $this->config['client_id'],
            'redirect_uri' => $this->config['redirect_uri'],
            'response_type' => 'code',
            'scope' => $this->config['scopes'],
            'state' => $state,
        ];


        $url = $this->config['authorize_url'] . '?' . http_build_query($params);

        return [
            'url' => $url,
            'state' => $state,
        ];
    }

    /**
     * Exchange authorization code for tokens
     */
    public function exchangeCodeForTokens(string $code): array
    {
        try {
            $response = Http::asForm()
                ->withHeaders([
                    'Accept' => 'application/json',
                ])
                ->post($this->config['token_url'], [
                    'grant_type' => 'authorization_code',
                    'client_id' => $this->config['client_id'],
                    'client_secret' => $this->config['client_secret'],
                    'code' => $code,
                    'redirect_uri' => $this->config['redirect_uri'],
                ]);

            if ($response->successful()) {
                $tokenData = $response->json();

                Log::info('OIDC Token Exchange Success', [
                    'has_access_token' => isset($tokenData['access_token']),
                    'has_refresh_token' => isset($tokenData['refresh_token']),
                    'token_type' => $tokenData['token_type'] ?? null,
                    'expires_in' => $tokenData['expires_in'] ?? null,
                ]);

                return [
                    'success' => true,
                    'data' => $tokenData,
                ];
            } else {
                Log::error('OIDC Token Exchange Failed', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'error' => 'Token exchange failed: ' . $response->body(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('OIDC Token Exchange Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error' => 'Token exchange exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get user information from OIDC provider
     */
    public function getUserInfo(string $accessToken): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
            ])->get($this->config['userinfo_url']);

            if ($response->successful()) {
                $userData = $response->json();

                Log::info('OIDC UserInfo Success', [
                    'user_id' => $userData['sub'] ?? 'unknown',
                    'email' => $userData['email'] ?? 'unknown',
                    'name' => $userData['name'] ?? 'unknown',
                    'records' => $userData ?? 'unknown',
                ]);

                return [
                    'success' => true,
                    'data' => $userData,
                ];
            } else {
                Log::error('OIDC UserInfo Failed', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'error' => 'UserInfo request failed: ' . $response->body(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('OIDC UserInfo Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error' => 'UserInfo request exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Refresh access token
     */
    public function refreshAccessToken(string $refreshToken): array
    {
        try {
            $response = Http::asForm()
                ->withHeaders([
                    'Accept' => 'application/json',
                ])
                ->post($this->config['token_url'], [
                    'grant_type' => 'refresh_token',
                    'client_id' => $this->config['client_id'],
                    'client_secret' => $this->config['client_secret'],
                    'refresh_token' => $refreshToken,
                ]);

            if ($response->successful()) {
                $tokenData = $response->json();

                Log::info('OIDC Token Refresh Success', [
                    'has_access_token' => isset($tokenData['access_token']),
                    'has_refresh_token' => isset($tokenData['refresh_token']),
                    'expires_in' => $tokenData['expires_in'] ?? null,
                ]);

                return [
                    'success' => true,
                    'data' => $tokenData,
                ];
            } else {
                Log::error('OIDC Token Refresh Failed', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'error' => 'Token refresh failed: ' . $response->body(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('OIDC Token Refresh Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error' => 'Token refresh exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Generate secure random state for CSRF protection
     */
    protected function generateState(): string
    {
        return Str::random(32);
    }

    /**
     * Validate state parameter
     */
    public function validateState(string $state): bool
    {
        $sessionState = session('oidc_state');
        session()->forget('oidc_state');

        return $sessionState && $sessionState === $state;
    }

    /**
     * Get logout URL
     */
    public function getLogoutUrl(): string
    {
        return $this->config['logout_url'];
    }
}
