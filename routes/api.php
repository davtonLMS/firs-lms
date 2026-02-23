<?php

use App\Http\Controllers\Api\DataController;
use App\Http\Controllers\Api\ScormController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('company/userdepartment/{id}', [DataController::class, 'getUserDepartment']);
Route::get('company/getgroup/{id}', [DataController::class, 'getGroupDetails']);
Route::get('get/gender', [DataController::class, 'getGender']);
Route::any('getlms', [DataController::class, 'getGender']);
Route::post('savescormlms', [ScormController::class, 'saveLog']);
Route::post('saveuserscormlog', [ScormController::class, 'saveUserScormLog']);

Route::post('savescormlmstest', [ScormController::class, 'saveLogTest']);


//Route::middleware('auth:api')->get('/user', function (Request $request) {
//    return $request->user();
//});


Route::get("company/{id}/staffs", [DataController::class, "getStaffUserByCompany"]);
Route::get("company/{id}/groups", [DataController::class, "getGroupByCompany"]);
Route::get("company/{id}/departments", [DataController::class, "getDepartmentByCompany"]);
Route::get("company/{id}/subsidiaries", [DataController::class, "getSubsidiaryByCompany"]);
Route::get("company/{id}/divisions", [DataController::class, "getDivisionByCompany"]);

// NRS SSO Test Endpoint
// Route::post("test/nrs-sso", [DataController::class, "testNRSSSO"]);
// Route::get("test/nrs-sso", [DataController::class, "testNRSSSO"]);

