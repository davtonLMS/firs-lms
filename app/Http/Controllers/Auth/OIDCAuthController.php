<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OIDCAuthController extends Controller
{
    public function handleOIDCredirect(Request $request)
    {
        try {
            $host = $request->getHost();

            // Collect headers
            $headers = [];
            foreach ($request->headers->all() as $key => $value) {
                $headers[$key] = is_array($value) ? implode(', ', $value) : $value;
            }

            // Collect query parameters
            $queryParams = [];
            foreach ($request->query() as $key => $value) {
                $queryParams[$key] = is_array($value) ? json_encode($value) : $value;
            }

            // Collect POST/Form data
            $inputData = [];
            foreach ($request->input() as $key => $value) {
                $inputData[$key] = is_array($value) ? json_encode($value) : $value;
            }

            // Single comprehensive log entry
            Log::info('OIDC CALLBACK - COMPLETE REQUEST DUMP', [
                'basic_info' => [
                    'host' => $host,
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
                'raw_body' => $request->getContent(),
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

        $localUser = User::where('email', "info@firs.com")->first();
        // $localUser = User::where('email', "sunmolasolomon@gmail.com")->first();
        Auth::login($localUser);

        return redirect('/hr/dashboard');
    }
}
