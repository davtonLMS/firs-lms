<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\Division;
use App\Models\Subsidiary;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Services\OIDCService;
use App\Services\NRSSSOService;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OIDCAuthController extends Controller
{
    protected $oidcService;
    protected $nrsSSOService;

    public function __construct(OIDCService $oidcService, NRSSSOService $nrsSSOService)
    {
        $this->oidcService = $oidcService;
        $this->nrsSSOService = $nrsSSOService;
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user());
        }

        $authData = $this->oidcService->getAuthorizationUrl();

        // dd($authData);
        return view('auth.oidc-login', [
            'auth_url' => $authData['url'],
        ]);
    }

    /**
     * Handle OIDC redirect callback
     */
    public function handleOIDCredirect(Request $request)
    {
        try {
            // Log the complete request for debugging
            $this->logRequestDetails($request);

            // Check for error in callback
            if ($request->has('error')) {
                Log::error('OIDC Callback Error', [
                    'error' => $request->get('error'),
                    'error_description' => $request->get('error_description'),
                ]);

                return redirect()->route('login')
                    ->withErrors(['oidc' => 'Authentication failed: ' . $request->get('error_description', $request->get('error'))]);
            }

            // Validate required parameters
            if (!$request->has('code') || !$request->has('state')) {
                Log::error('OIDC Callback Missing Parameters', [
                    'has_code' => $request->has('code'),
                    'has_state' => $request->has('state'),
                ]);

                return redirect()->route('login')
                    ->withErrors(['oidc' => 'Invalid callback parameters']);
            }

            // // Validate state for CSRF protection 
            // if (!$this->oidcService->validateState($request->get('state'))) {
            //     Log::error('OIDC State Validation Failed', [
            //         'received_state' => $request->get('state'),
            //         'session_state' => session('oidc_state'),
            //     ]);

            //     return redirect()->route('oidc.login')
            //         ->withErrors(['oidc' => 'Invalid state parameter. Possible CSRF attack.']);
            // }

            // Exchange code for tokens
            $tokenResult = $this->oidcService->exchangeCodeForTokens($request->get('code'));

            if (!$tokenResult['success']) {
                Log::error('OIDC Token Exchange Failed', ['error' => $tokenResult['error']]);

                return redirect()->route('login')
                    ->withErrors(['oidc' => 'Failed to exchange authorization code for tokens']);
            }

            $tokenData = $tokenResult['data'];

            // Get user information
            $userInfoResult = $this->oidcService->getUserInfo($tokenData['access_token']);

            if (!$userInfoResult['success']) {
                Log::error('OIDC UserInfo Failed', ['error' => $userInfoResult['error']]);

                return redirect()->route('login')
                    ->withErrors(['oidc' => 'Failed to get user information']);
            }

            $userData = $userInfoResult['data'];
            Log::info('OIDC Login Success', [
                'userData' => $userData,
                'email' => $userData['email'] ?? null,
                'role' => $userData['role'] ?? 'none',
            ]);
            // Find or create user
            $user = $this->findOrCreateUser($userData, $tokenData);

            if (!$user) {
                return redirect()->route('login')
                    ->withErrors(['oidc' => 'Failed to create or find user account']);
            }

            // Store OIDC session data
            $this->storeOIDCSession($tokenData);

            // Log the user in
            Auth::login($user);

            Log::info('OIDC Login Success', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role->name ?? 'none',
            ]);

            // Update user details from NRS database before redirecting
            $this->updateUserFromNRS($user);

            // Redirect to appropriate dashboard
            return $this->redirectToDashboard($user);
        } catch (\Exception $e) {
            Log::error('OIDC Callback Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('login')
                ->withErrors(['oidc' => 'An unexpected error occurred during authentication']);
        }
    }


    public function logout(Request $request)
    {
        $user = Auth::user();

        Log::info('OIDC Logout', [
            'user_id' => $user->id ?? null,
            'email' => $user->email ?? null,
        ]);

        // Clear Laravel session
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Get OIDC logout URL
        $logoutUrl = $this->oidcService->getLogoutUrl();

        // Redirect to OIDC provider logout or home
        if ($logoutUrl) {
            return redirect($logoutUrl);
        }

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully');
    }


    /**
     * Find or create user from OIDC data
     */
    protected function findOrCreateUser(array $userData, array $tokenData): ?User
    {
        try {

            $company = Company::where('domain', 'learning')->first();
            $email = $userData['email'] ?? null;
            $name = $userData['name'] ?? $userData['given_name'] . ' ' . $userData['family_name'] ?? 'Unknown User';
            $oidcSubject = $userData['sub'] ?? null;

            if (!$email) {
                Log::error('OIDC User Creation Failed - No Email', ['user_data' => $userData]);
                return null;
            }

            // Try to find existing user by email
            $user = User::where('email', $email)->first();

            if ($user) {
                // Update existing user with OIDC data
                // $user->update([
                //     'oidc_subject' => $oidcSubject,
                //     'name' => $name,
                // ]);

                Log::info('OIDC User existing trying to login', [
                    'user_id' => $user->id,
                    'email' => $email,
                ]);
            } else {
                // Create new user
                $user = User::create([
                    'firstname' => $name,
                    'email' => $email,
                    'password' => Hash::make(uniqid()), // Random password since we use OIDC
                    'role_id' => Role::getId('staff'),
                    'company_id' => $company->id,
                    'password_update' => 1,

                ]);



                Log::info('OIDC User Created', [
                    'user_id' => $user->id,
                    'email' => $email,
                ]);
            }

            return $user;
        } catch (\Exception $e) {
            Log::error('OIDC User Creation Exception', [
                'message' => $e->getMessage(),
                'user_data' => $userData,
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }



    protected function determineUserRole(array $userData): ?Role
    {
        try {
            // Check if role is provided in OIDC claims
            $oidcRole = $userData['role'] ?? $userData['roles'] ?? $userData['groups'] ?? null;

            if (is_array($oidcRole)) {
                $oidcRole = $oidcRole[0] ?? null; // Take first role if multiple
            }

            $roleMappings = config('oidc.role_mapping');

            // Try to map OIDC role to local role
            if ($oidcRole && isset($roleMappings[$oidcRole])) {
                $localRoleName = $roleMappings[$oidcRole];
                return Role::where('name', $localRoleName)->first();
            }

            // Default to 'user' role if no specific role found
            return Role::where('name', 'user')->first();
        } catch (\Exception $e) {
            Log::error('Role Determination Failed', [
                'message' => $e->getMessage(),
                'user_data' => $userData,
            ]);

            // Return default user role
            return Role::where('name', 'user')->first();
        }
    }

    /**
     * Store OIDC session data
     */
    protected function storeOIDCSession(array $tokenData): void
    {
        session([
            'oidc_access_token' => $tokenData['access_token'],
            'oidc_refresh_token' => $tokenData['refresh_token'] ?? null,
            'oidc_token_expires' => now()->addSeconds($tokenData['expires_in'] ?? 3600),
            'oidc_token_type' => $tokenData['token_type'] ?? 'Bearer',
        ]);
    }

    /**
     * Update user details from NRS database
     *
     * @param User $user
     * @return void
     */
    protected function updateUserFromNRS(User $user): void
    {
        try {
            Log::info('Updating user from NRS', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            // Fetch user info from NRS SSO - include line manager and direct reports
            $nrsResult = $this->nrsSSOService->autoFetchUserInfo($user->email, true, true);

            if (!$nrsResult['success']) {
                Log::warning('Failed to fetch user info from NRS', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $nrsResult['error'] ?? 'Unknown error',
                ]);
                return;
            }

            $nrsData = $nrsResult['data'] ?? [];

            if (empty($nrsData)) {
                Log::warning('Empty NRS data received', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
                return;
            }

            Log::info('NRS Data Received', [
                'nrs_data' => $nrsData,
            ]);

            // Prepare update data
            $updateData = [];

            // Update basic user information - NRS API uses givenName and surname
            if (isset($nrsData['givenName'])) {
                $updateData['firstname'] = $nrsData['givenName'];
            }

            if (isset($nrsData['surname'])) {
                $updateData['lastname'] = $nrsData['surname'];
            }

            // Update phone - NRS API uses 'mobile'
            if (isset($nrsData['mobile']) && !empty($nrsData['mobile'])) {
                $updateData['phone'] = $nrsData['mobile'];
            }

            // Update staff ID - NRS API uses 'employeeId'
            if (isset($nrsData['employeeId']) && !empty($nrsData['employeeId'])) {
                $updateData['staffid'] = $nrsData['employeeId'];
            }

            // Update staff level/rank - NRS API uses 'title'
            if (isset($nrsData['title']) && !empty($nrsData['title'])) {
                $updateData['stafflevel'] = $nrsData['title'];
            }

            // Update department - NRS API uses 'department'
            if (isset($nrsData['department']) && !empty($nrsData['department']) && $user->company_id) {
                $departmentName = $nrsData['department'];
                $departmentSlug = Str::slug($departmentName);
                $department = Department::where('slug', $departmentSlug)
                    ->where('company_id', $user->company_id)
                    ->first();

                if (!$department) {
                    $department = new Department();
                    $department->company_id = $user->company_id;
                    $department->name = $departmentName;
                    $department->slug = $departmentSlug;
                    $department->save();
                }

                $updateData['department_id'] = $department->id;
            }

            // Note: NRS API response doesn't include division or subsidiary in the sample
            // Keeping these for future use if needed
            if (isset($nrsData['division']) && !empty($nrsData['division']) && $user->company_id) {
                $divisionName = $nrsData['division'];
                $divisionSlug = Str::slug($divisionName);
                $division = Division::where('slug', $divisionSlug)
                    ->where('company_id', $user->company_id)
                    ->first();

                if (!$division) {
                    $division = new Division();
                    $division->company_id = $user->company_id;
                    $division->name = $divisionName;
                    $division->slug = $divisionSlug;
                    $division->save();
                }

                $updateData['division_id'] = $division->id;
            }

            if (isset($nrsData['subsidiary']) && !empty($nrsData['subsidiary']) && $user->company_id) {
                $subsidiaryName = $nrsData['subsidiary'];
                $subsidiarySlug = Str::slug($subsidiaryName);
                $subsidiary = Subsidiary::where('slug', $subsidiarySlug)
                    ->where('company_id', $user->company_id)
                    ->first();

                if (!$subsidiary) {
                    $subsidiary = new Subsidiary();
                    $subsidiary->company_id = $user->company_id;
                    $subsidiary->name = $subsidiaryName;
                    $subsidiary->slug = $subsidiarySlug;
                    $subsidiary->save();
                }

                $updateData['subsidiary_id'] = $subsidiary->id;
            }



            // Update user if we have data to update
            if (!empty($updateData)) {
                $user->update($updateData);

                Log::info('User updated from NRS successfully', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'updated_fields' => array_keys($updateData),
                ]);
            } else {
                Log::info('No user data to update from NRS', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error updating user from NRS', [
                'user_id' => $user->id,
                'email' => $user->email,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            // Don't throw exception - allow login to continue even if NRS update fails
        }
    }

    /**
     * Redirect to appropriate dashboard based on user role
     */
    protected function redirectToDashboard(User $user)
    {
        $dashboardRedirects = config('oidc.dashboard_redirects');
        $userRole = $user->role->name ?? 'user';

        // $redirectUrl = $dashboardRedirects[$userRole] ?? $dashboardRedirects['default'];
        $redirectUrl = '';

        $role = $user->role;
        if (is_object($role)) {
            if ($role->slug == 'staff') {
                $redirectUrl = '/sf/dashboard';
            } else {
                $redirectUrl = '/hr/dashboard';
            }
        } else {
            $redirectUrl = '/sf/dashboard';
        }

        Log::info('Dashboard Redirect', [
            'user_id' => $user->id,
            'role' => $userRole,
            'redirect_url' => $redirectUrl,
        ]);

        return redirect($redirectUrl);
    }

    /**
     * Log request details for debugging
     */
    protected function logRequestDetails(Request $request): void
    {
        try {
            $headers = [];
            foreach ($request->headers->all() as $key => $value) {
                $headers[$key] = is_array($value) ? implode(', ', $value) : $value;
            }

            $queryParams = [];
            foreach ($request->query() as $key => $value) {
                $queryParams[$key] = is_array($value) ? json_encode($value) : $value;
            }

            $inputData = [];
            foreach ($request->input() as $key => $value) {
                $inputData[$key] = is_array($value) ? json_encode($value) : $value;
            }

            Log::info('OIDC CALLBACK - COMPLETE REQUEST DUMP', [
                'basic_info' => [
                    'host' => $request->getHost(),
                    'method' => $request->method(),
                    'full_url' => $request->fullUrl(),
                    'path' => $request->path(),
                    'query_string' => $request->getQueryString(),
                    'user_agent' => $request->userAgent(),
                    'ip_address' => $request->ip(),
                ],
                'headers' => $headers,
                'query_parameters' => $queryParams,
                'post_form_data' => $inputData,
                'server_info' => [
                    'server_name' => $request->server('SERVER_NAME'),
                    'request_uri' => $request->server('REQUEST_URI'),
                    'http_host' => $request->server('HTTP_HOST'),
                    'https' => $request->isSecure() ? 'Yes' : 'No',
                ],
                'all_request_data' => $request->all(),
            ]);
        } catch (\Exception $e) {
            Log::error('Error logging request details: ' . $e->getMessage());
        }
    }


    /**
     * Refresh OIDC token
     */
    public function refreshToken(Request $request)
    {
        try {
            $refreshToken = session('oidc_refresh_token');

            if (!$refreshToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'No refresh token available'
                ]);
            }

            $result = $this->oidcService->refreshAccessToken($refreshToken);

            if ($result['success']) {
                $this->storeOIDCSession($result['data']);

                return response()->json([
                    'success' => true,
                    'message' => 'Token refreshed successfully',
                    'expires_in' => $result['data']['expires_in'] ?? null
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Token refresh failed: ' . $result['error']
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Token Refresh Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Token refresh exception: ' . $e->getMessage()
            ]);
        }
    }
    // public function handleOIDCredirect(Request $request)
    // {
    //     try {
    //         $host = $request->getHost();

    //         // Collect headers
    //         $headers = [];
    //         foreach ($request->headers->all() as $key => $value) {
    //             $headers[$key] = is_array($value) ? implode(', ', $value) : $value;
    //         }

    //         // Collect query parameters
    //         $queryParams = [];
    //         foreach ($request->query() as $key => $value) {
    //             $queryParams[$key] = is_array($value) ? json_encode($value) : $value;
    //         }

    //         // Collect POST/Form data
    //         $inputData = [];
    //         foreach ($request->input() as $key => $value) {
    //             $inputData[$key] = is_array($value) ? json_encode($value) : $value;
    //         }

    //         // Single comprehensive log entry
    //         Log::info('OIDC CALLBACK - COMPLETE REQUEST DUMP', [
    //             'basic_info' => [
    //                 'host' => $host,
    //                 'method' => $request->method(),
    //                 'full_url' => $request->fullUrl(),
    //                 'path' => $request->path(),
    //                 'query_string' => $request->getQueryString(),
    //                 'user_agent' => $request->userAgent(),
    //                 'ip_address' => $request->ip(),
    //             ],
    //             'headers' => $headers,
    //             'query_parameters' => $queryParams,
    //             'post_form_data' => $inputData,
    //             'raw_body' => $request->getContent(),
    //             'server_info' => [
    //                 'server_name' => $request->server('SERVER_NAME'),
    //                 'request_uri' => $request->server('REQUEST_URI'),
    //                 'http_host' => $request->server('HTTP_HOST'),
    //                 'https' => $request->isSecure() ? 'Yes' : 'No',
    //             ],
    //             'all_request_data' => $request->all(),
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::error('Error logging request details: ' . $e->getMessage());
    //     }

    //     $localUser = User::where('email', "info@firs.com")->first();
    //     // $localUser = User::where('email', "sunmolasolomon@gmail.com")->first();
    //     Auth::login($localUser);

    //     return redirect('/hr/dashboard');
    // }
}
