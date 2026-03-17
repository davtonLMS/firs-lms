<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NRSSSOService
{
    protected $config;
    protected $baseUrl;
    protected $baseUrl_IP;
    protected $apiKey;
    protected $clientId;
    protected $clientSecret;
    public function __construct()
    {
        $this->config = config('nrs_sso');
        // Ensure base URL doesn't have trailing slash
        $this->baseUrl = rtrim($this->config['base_url'] ?? '', '/');
        $this->baseUrl_IP = rtrim($this->config['base_url_ip'] ?? '', '/');
        $this->apiKey = $this->config['api_key'] ?? '';
        $this->clientId = $this->config['client_id'] ?? '';
        $this->clientSecret = $this->config['client_secret'] ?? '';
    }

    /**
     * Authenticate client and get access/refresh tokens
     *
     * @param string $clientId
     * @param string $clientSecret
     * @return array
     */
    public function login(): array
    {
        try {
            if (!$this->isAbsoluteUrl($this->baseUrl)) {
                Log::error('NRS SSO: base_url is missing or not absolute. Set NRS_SSO_BASE_URL in .env (e.g. https://gateway.nrs.gov.ng).');
                return [
                    'success' => false,
                    'error' => 'NRS SSO base URL not configured. Set NRS_SSO_BASE_URL in .env to a full URL (e.g. https://gateway.nrs.gov.ng).',
                ];
            }
            $response = Http::withHeaders([
                'X-API-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/api/v1/auth/login', [
                'clientId' => $this->clientId,
                'clientSecret' => $this->clientSecret,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                Log::info('NRS SSO Login Success', [
                    'client_id' => $this->clientId,
                    'has_access_token' => isset($data['accessToken']),
                    'has_refresh_token' => isset($data['refreshToken']),
                    'data' => $data,
                ]);

                return [
                    'success' => true,
                    'data' => [
                        'status' => $data['status'] ?? 'success',
                        'message' => $data['message'] ?? 'Authentication successful',
                        'accessToken' => $data['accessToken'] ?? null,
                        'refreshToken' => $data['refreshToken'] ?? null,
                    ],
                ];
            } else {
                $errorBody = $response->json();

                Log::error('NRS SSO Login Failed', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'client_id' => $this->clientId,
                ]);

                return [
                    'success' => false,
                    'error' => $errorBody['message'] ?? 'Authentication failed',
                    'status_code' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('NRS SSO Login Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'client_id' => $this->clientId,
            ]);

            return [
                'success' => false,
                'error' => 'Login exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get user information from NRS SSO directory
     *
     * @param string $accessToken
     * @param string $email
     * @param bool $includeLineManager
     * @param bool $includeDirectReports
     * @return array
     */
    public function getUserInfo(
        string $accessToken,
        string $email,
        bool $includeLineManager = false,
        bool $includeDirectReports = false
    ): array {
        try {
            // Validate and normalize access token
            $accessToken = trim($accessToken);
            if (empty($accessToken)) {
                Log::error('NRS SSO getUserInfo: Empty access token provided');
                return [
                    'success' => false,
                    'error' => 'Access token is required',
                ];
            }

            // Normalize email to uppercase as NRS API appears to be case-sensitive
            $normalizedEmail = strtoupper(trim($email));

            if (empty($normalizedEmail)) {
                Log::error('NRS SSO getUserInfo: Empty email provided');
                return [
                    'success' => false,
                    'error' => 'Email is required',
                ];
            }

            // Use static endpoint as provided by NRS API
            $endpoint = '/api/v1/services/sso-user-lookup';
            $fullUrl = $this->baseUrl . $endpoint;

            // Build URL exactly as Postman: email=MUHAMMAD.LAWAL@NRS.GOV.NG&includeLineManager=true&includeDirectReports=true
            // Always include both parameters as true to match Postman
            $completeUrl = $fullUrl . '?email=' . $normalizedEmail . '&includeLineManager=true&includeDirectReports=true';

            // Log only the URL
            Log::info('NRS SSO URL: ' . $completeUrl);

            $headers = [
                'X-Api-Key' => trim($this->apiKey),
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ];

            if (!empty($accessToken)) {
                $headers['Authorization'] = 'Bearer ' . $accessToken;
            }

            $response = Http::withHeaders($headers)->get($completeUrl);

            if ($response->successful()) {
                $userData = $response->json();

                // Log::info('NRS SSO UserInfo Success', [
                //     'email' => $email,
                //     'has_data' => !empty($userData),
                // ]);

                return [
                    'success' => true,
                    'data' => $userData,
                ];
            } else {
                $errorBody = $response->body();
                $errorJson = $response->json();

                Log::error('NRS SSO FAILED - URL: ' . $completeUrl . ' | Status: ' . $response->status() . ' | Error: ' . $errorBody);

                return [
                    'success' => false,
                    'error' => 'UserInfo request failed: ' . $errorBody,
                    'error_details' => $errorJson,
                    'status_code' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('NRS SSO UserInfo Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'email' => $email,
            ]);

            return [
                'success' => false,
                'error' => 'UserInfo request exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Fetch user info from NRS using internal IP (no login). Use when app and NRS are on same network.
     * Requires NRS_SSO_BASE_URL_IP in .env (e.g. http://10.2.0.128:8089).
     */
    public function getUserInfoNEW(
        string $email,
        bool $includeLineManager = false,
        bool $includeDirectReports = false
    ): array {
        try {
            if (!$this->isAbsoluteUrl($this->baseUrl_IP)) {
                Log::error('NRS SSO: base_url_ip is missing or not absolute. Set NRS_SSO_BASE_URL_IP in .env for direct (no-login) access, e.g. http://10.2.0.128:8089');
                return [
                    'success' => false,
                    'error' => 'NRS SSO base URL (IP) not configured. Set NRS_SSO_BASE_URL_IP in .env to the full internal API URL (e.g. http://10.2.0.128:8089).',
                ];
            }
            // Normalize email to uppercase as NRS API appears to be case-sensitive
            $normalizedEmail = strtoupper(trim($email));

            if (empty($normalizedEmail)) {
                Log::error('NRS SSO getUserInfo: Empty email provided');
                return [
                    'success' => false,
                    'error' => 'Email is required',
                ];
            }

            // Use static endpoint as provided by NRS API
            $endpoint = '/v1/services/sso-user-lookup';
            $fullUrl = $this->baseUrl_IP . $endpoint;

            // Build URL exactly as Postman: email=MUHAMMAD.LAWAL@NRS.GOV.NG&includeLineManager=true&includeDirectReports=true
            // Always include both parameters as true to match Postman
            $completeUrl = $fullUrl . '?email=' . $normalizedEmail . '&includeLineManager=true&includeDirectReports=true';

            // Log only the URL
            Log::info('NRS SSO URL: ' . $completeUrl);

            $headers = [
                // 'X-Api-Key' => trim($this->apiKey),
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ];



            $response = Http::withHeaders($headers)->get($completeUrl);

            if ($response->successful()) {
                $userData = $response->json();

                Log::info('NRS SSO UserInfo Success', [
                    'email' => $email,
                    'has_data' => !empty($userData),
                ]);

                return [
                    'success' => true,
                    'data' => $userData,
                ];
            } else {
                $errorBody = $response->body();
                $errorJson = $response->json();

                Log::error('NRS SSO FAILED - URL: ' . $completeUrl . ' | Status: ' . $response->status() . ' | Error: ' . $errorBody);

                return [
                    'success' => false,
                    'error' => 'UserInfo request failed: ' . $errorBody,
                    'error_details' => $errorJson,
                    'status_code' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('NRS SSO UserInfo Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'email' => $email,
            ]);

            return [
                'success' => false,
                'error' => 'UserInfo request exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Make an authenticated request to NRS SSO API
     *
     * @param string $accessToken
     * @param string $method
     * @param string $endpoint
     * @param array $data
     * @return array
     */
    public function makeAuthenticatedRequest(
        string $accessToken,
        string $method,
        string $endpoint,
        array $data = []
    ): array {
        try {
            $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

            $request = Http::withHeaders([
                'X-API-Key' => $this->apiKey,
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ]);

            $response = match(strtoupper($method)) {
                'GET' => $request->get($url, $data),
                'POST' => $request->post($url, $data),
                'PUT' => $request->put($url, $data),
                'PATCH' => $request->patch($url, $data),
                'DELETE' => $request->delete($url, $data),
                default => throw new \InvalidArgumentException("Unsupported HTTP method: {$method}"),
            };

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status_code' => $response->status(),
                ];
            } else {
                Log::error('NRS SSO Authenticated Request Failed', [
                    'method' => $method,
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'error' => 'Request failed: ' . $response->body(),
                    'status_code' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('NRS SSO Authenticated Request Exception', [
                'message' => $e->getMessage(),
                'method' => $method,
                'endpoint' => $endpoint,
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error' => 'Request exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Automatically authenticate and fetch user information from NRS SSO
     * This method handles the full flow: login -> get access token -> fetch user info
     *
     * @param string $email User email address
     * @param bool $includeLineManager Whether to include line manager info
     * @param bool $includeDirectReports Whether to include direct reports info
     * @return array
     */
    public function autoFetchUserInfo(
        string $email,
        bool $includeLineManager = false,
        bool $includeDirectReports = false
    ): array {
        try {
            // Step 1: Authenticate and get access token
            $loginResult = $this->login();

            if (!$loginResult['success']) {
                Log::error('NRS SSO AutoFetch: Login failed', [
                    'email' => $email,
                    'error' => $loginResult['error'] ?? 'Unknown error',
                ]);

                return [
                    'success' => false,
                    'error' => 'Authentication failed: ' . ($loginResult['error'] ?? 'Unknown error'),
                ];
            }

            $accessToken = $loginResult['data']['accessToken'] ?? null;

            if (!$accessToken) {
                Log::error('NRS SSO AutoFetch: No access token received', [
                    'email' => $email,
                    'login_result' => $loginResult,
                ]);

                return [
                    'success' => false,
                    'error' => 'No access token received from authentication',
                ];
            }

            // Step 2: Fetch user info using the access token
            $userInfoResult = $this->getUserInfo(
                $accessToken,
                $email,
                $includeLineManager,
                $includeDirectReports
            );

            if (!$userInfoResult['success']) {
                Log::error('NRS SSO AutoFetch: UserInfo fetch failed', [
                    'email' => $email,
                    'error' => $userInfoResult['error'] ?? 'Unknown error',
                ]);

                return [
                    'success' => false,
                    'error' => 'Failed to fetch user info: ' . ($userInfoResult['error'] ?? 'Unknown error'),
                ];
            }

            Log::info('NRS SSO AutoFetch: Success', [
                'email' => $email,
                'has_user_data' => !empty($userInfoResult['data']),
            ]);

            return [
                'success' => true,
                'data' => $userInfoResult['data'],
                'access_token' => $accessToken,
            ];
        } catch (\Exception $e) {
            Log::error('NRS SSO AutoFetch Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'email' => $email,
            ]);

            return [
                'success' => false,
                'error' => 'AutoFetch exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Fetch user info directly from NRS (no login). Use when app and NRS API are on same network.
     * Uses NRS_SSO_BASE_URL_IP; ensure it is set in .env on the server.
     */
    public function autoFetchUserInfoNew(
        string $email,
        bool $includeLineManager = false,
        bool $includeDirectReports = false
    ): array {
        try {
            // Direct call to user lookup (uses base_url_ip; no auth/login)
            $userInfoResult = $this->getUserInfoNEW(
                $email,
                $includeLineManager,
                $includeDirectReports
            );

            if (!$userInfoResult['success']) {
                Log::error('NRS SSO AutoFetch: UserInfo fetch failed', [
                    'email' => $email,
                    'error' => $userInfoResult['error'] ?? 'Unknown error',
                ]);

                return [
                    'success' => false,
                    'error' => 'Failed to fetch user info: ' . ($userInfoResult['error'] ?? 'Unknown error'),
                ];
            }

            Log::info('NRS SSO AutoFetch: Success', [
                'email' => $email,
                'has_user_data' => !empty($userInfoResult['data']),
            ]);

            return [
                'success' => true,
                'data' => $userInfoResult['data'],
            ];
        } catch (\Exception $e) {
            Log::error('NRS SSO AutoFetch Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'email' => $email,
            ]);

            return [
                'success' => false,
                'error' => 'AutoFetch exception: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Refresh access token using refresh token
     *
     * @param string $refreshToken
     * @return array
     */
    public function refreshToken(string $refreshToken): array
    {
        try {
            $response = Http::withHeaders([
                'X-API-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/api/v1/auth/refresh', [
                'refreshToken' => $refreshToken,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                Log::info('NRS SSO Token Refresh Success', [
                    'has_access_token' => isset($data['accessToken']),
                    'has_refresh_token' => isset($data['refreshToken']),
                ]);

                return [
                    'success' => true,
                    'data' => [
                        'accessToken' => $data['accessToken'] ?? null,
                        'refreshToken' => $data['refreshToken'] ?? null,
                    ],
                ];
            } else {
                Log::error('NRS SSO Token Refresh Failed', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'error' => 'Token refresh failed: ' . $response->body(),
                    'status_code' => $response->status(),
                ];
            }
        } catch (\Exception $e) {
            Log::error('NRS SSO Token Refresh Exception', [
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
     * Ensure we never request a relative URL (avoids "Could not resolve host: api" when base URL is missing).
     */
    protected function isAbsoluteUrl(string $url): bool
    {
        $url = trim($url);
        return $url !== '' && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'));
    }
}
