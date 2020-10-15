<?php

use App\Http\Controllers\Api\DataController;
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


//Route::middleware('auth:api')->get('/user', function (Request $request) {
//    return $request->user();
//});
