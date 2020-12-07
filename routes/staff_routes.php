<?php

use App\Http\Controllers\Staff\SfCourseController;
use App\Http\Controllers\Staff\SfDashboardController;
use App\Http\Controllers\Staff\SfWebinarController;
use Illuminate\Support\Facades\Route;

//HR ROUTES
Route::middleware(['staff_route'])->group(function () {
    Route::get('/sf', [SfDashboardController::class,'index']);
    Route::get('/sf/dashboard', [SfDashboardController::class,'index']);
    Route::get('/sf/course', [SfCourseController::class,'index']);
    Route::get('/sf/course/play/{slug}', [SfCourseController::class,'takeCourse']);
    Route::get('/sf/course/library', [SfCourseController::class,'library']);
    Route::get('/sf/course/request/{id}', [SfCourseController::class,'requestCourse']);

    Route::get('/sf/webinar', [SfWebinarController::class,'index']);

    Route::get('/sf/setting', [SfDashboardController::class,'setting']);
    Route::get('/sf/profile', [SfDashboardController::class,'profile']);


});
?>
