<?php

use App\Http\Controllers\Api\DataController;
use App\Http\Controllers\Api\ScormController;
use App\Http\Controllers\Hr\HrTrainingCalenderController;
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

Route::get('company/userdepartment/{id}', [DataController::class,'getUserDepartment']);
Route::get('company/getgroup/{id}', [DataController::class,'getGroupDetails']);
Route::get('get/gender', [DataController::class,'getGender']);
Route::any('getlms', [DataController::class,'getGender']);
Route::post('savescormlms', [ScormController::class,'saveLog']);
Route::post('saveuserscormlog', [ScormController::class,'saveUserScormLog']);
Route::post('hr/delete-training-calender',  [HrTrainingCalenderController::class, 'deleteTC']);

Route::post('savescormlmstest', [ScormController::class,'saveLogTest']);


//Route::middleware('auth:api')->get('/user', function (Request $request) {
//    return $request->user();
//});


