<?php

use Illuminate\Support\Facades\Route;

//HR ROUTES
Route::middleware(['staff_route'])->group(function () {
    Route::get('/staff', 'Staff\StaffDashboardController@index');
    Route::get('/staff/dashboard', 'Staff\StaffDashboardController@index');


});
?>
