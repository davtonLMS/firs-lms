<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Company;
use App\Models\Course_company;
use App\Models\Department;
use App\Models\Device;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Services\NRSSSOService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

use App\Models\Card;
use App\Models\Transaction;
use App\Models\Status;
use App\User;



class DataController extends Controller
{

    /**
     * Call the parent construct
     */
    public function __construct() {}


    /**
     * checks if user's current loan status
     */
    public function getUserDepartment($user_id)
    {

        $user = User::find($user_id);
        $company = $user->company;

        if (!is_object($company)) {
            $error_data['status'] = false;
            $error_data['msg'] = 'Company does not exist';
            return response()->json($error_data, 401);
        }


        $department = Department::where('company_id', $company->id)->get();

        if (is_object($department)) {
            $data['status'] = true;
            $data['data'] = array();
            $data['data']['department'] = array();
            $data['data']['user'] = $user;
            foreach ($department as $key) {
                # code...
                array_push(
                    $data['data']['department'],
                    array(
                        'id' => $key->id,
                        'name' => $key->name
                    )
                );
            }
            $status = 200;
        } else {
            $data['status'] = false;
            $data['data'] = [];

            $status = 200;
        }


        return response()->json($data, 200);
    }

    public function getGroupDetails($group_id)
    {

        $group = Group::find($group_id);
        $company = $group->company;

        if (!is_object($company)) {
            $error_data['status'] = false;
            $error_data['msg'] = 'Company does not exist';
            return response()->json($error_data, 401);
        }


        $courses = Course_company::where('company_id', $company->id)
            ->has('course')
            ->get();

        if (is_object($courses)) {
            $data['status'] = true;
            $data['data'] = array();
            $data['data'] = array();
            foreach ($courses as $key) {
                # code...
                array_push(
                    $data['data'],
                    array(
                        'id' => $key->course->id,
                        'name' => $key->course->name
                    )
                );
            }
            $status = 200;
        } else {
            $data['status'] = false;
            $data['data'] = [];

            $status = 200;
        }


        return response()->json($data, 200);
    }

    public function getGender()
    {

        $gender = Gender::all();

        if (is_object($gender)) {
            $data['status'] = true;
            $data['data'] = array();
            foreach ($gender as $key) {
                # code...
                array_push(
                    $data['data'],
                    array(
                        'id' => $key->id,
                        'name' => $key->name
                    )
                );
            }
            $status = 200;
        } else {
            $data['status'] = false;
            $data['data'] = [];

            $status = 200;
        }


        return response()->json($data, 200);
    }


    public function getStaffUserByCompany($companyId, Request $request)
    {
        $staffRoleId = \App\Models\Role::getId('staff');

        $query = \App\User::latest()
            ->where('company_id', $companyId)
            ->where('role_id', $staffRoleId);

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw("MATCH(firstname, lastname, email, staffid) AGAINST(? IN BOOLEAN MODE)", [$search])
                    ->orWhere('firstname', 'like', "%{$search}%")
                    ->orWhere('lastname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('staffid', 'like', "%{$search}%");
            });
        }

        return response()->json(
            $query->limit(10)->get(),
            200
        );
    }


    public function getDepartmentByCompany($companyId, Request $request)
    {
        return response()->json(
            $this->searchByName(\App\Models\Department::class, $companyId, $request),
            200
        );
    }


    public function getGroupByCompany($companyId, Request $request)
    {
        return response()->json(
            $this->searchByName(\App\Models\Group::class, $companyId, $request),
            200
        );
    }



    public function getDivisionByCompany($companyId, Request $request)
    {
        return response()->json(
            $this->searchByName(\App\Models\Division::class, $companyId, $request),
            200
        );
    }



    public function getSubsidiaryByCompany($companyId, Request $request)
    {
        return response()->json(
            $this->searchByName(\App\Models\Subsidiary::class, $companyId, $request),
            200
        );
    }



    private function searchByName($model, $companyId, Request $request)
    {
        $query = $model::with('staff')
            ->withCount('staff')
            ->latest()
            ->where('company_id', $companyId);

        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        return $query->limit(10)->get();
    }

    /**
     * Test NRS SSO Service - Fetch user info from NRS database
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function testNRSSSO(Request $request)
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'include_line_manager' => 'sometimes|boolean',
                'include_direct_reports' => 'sometimes|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $email = $request->input('email');
            $includeLineManager = $request->input('include_line_manager', false);
            $includeDirectReports = $request->input('include_direct_reports', false);

            Log::info('NRS SSO Test API Called', [
                'email' => $email,
                'include_line_manager' => $includeLineManager,
                'include_direct_reports' => $includeDirectReports,
            ]);

            // Initialize NRS SSO Service
            $nrsSSOService = new NRSSSOService();

            // Test 1: Test login/authentication
            // Log::info('Testing NRS SSO Login...');
            // $loginResult = $nrsSSOService->login();

            // if (!$loginResult['success']) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'NRS SSO Authentication failed',
            //         'error' => $loginResult['error'] ?? 'Unknown error',
            //         'login_result' => $loginResult,
            //     ], 500);
            // }

            // $accessToken = $loginResult['data']['accessToken'] ?? null;

            // if (!$accessToken) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'No access token received',
            //         'login_result' => $loginResult,
            //     ], 500);
            // }

            // Test 2: Test getUserInfo with access token
            // Log::info('Testing NRS SSO getUserInfo...');
            // $userInfoResult = $nrsSSOService->getUserInfoNEW(
            //     // $accessToken,
            //     $email,
            //     $includeLineManager,
            //     $includeDirectReports
            // );

            // Test 3: Test autoFetchUserInfo (automatic flow)
            Log::info('Testing NRS SSO autoFetchUserInfo ew...');
            $autoFetchResult = $nrsSSOService->autoFetchUserInfoNew(
                $email,
                $includeLineManager,
                $includeDirectReports
            );

            // Return comprehensive test results
            return response()->json([
                'success' => true,
                'message' => 'NRS SSO Test completed',
                'test_results' => [
                    // 'authentication' => [
                    //     'success' => $loginResult['success'],
                    //     'has_access_token' => !empty($accessToken),
                    //     'access_token_preview' => $accessToken ? substr($accessToken, 0, 20) . '...' : null,
                    //     'data' => [
                    //         'status' => $loginResult['data']['status'] ?? null,
                    //         'message' => $loginResult['data']['message'] ?? null,
                    //     ],
                    // ],
                    // 'getUserInfo_with_token' => [
                    //     'success' => $userInfoResult['success'],
                    //     'has_data' => !empty($userInfoResult['data']),
                    //     'data' => $userInfoResult['data'] ?? null,
                    //     'error' => $userInfoResult['error'] ?? null,
                    //     'status_code' => $userInfoResult['status_code'] ?? null,
                    // ],
                    'autoFetchUserInfo' => [
                        'success' => $autoFetchResult['success'],
                        'has_data' => !empty($autoFetchResult['data']),
                        'data' => $autoFetchResult['data'] ?? null,
                        'error' => $autoFetchResult['error'] ?? null,
                    ],
                ],
                'request_params' => [
                    'email' => $email,
                    'include_line_manager' => $includeLineManager,
                    'include_direct_reports' => $includeDirectReports,
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('NRS SSO Test API Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Test failed with exception',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }
}
