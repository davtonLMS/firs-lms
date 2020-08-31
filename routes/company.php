<?php

use Illuminate\Support\Facades\Route;

//HR ROUTES
Route::get('/hr', 'Hr\HRDashboardController@index');
Route::get('/hr/dashboard', 'Hr\HrDashboardController@index');
Route::any('/hr/staff', 'Hr\HrStaffController@index');
Route::any('/hr/group/report/{id}', 'Hr\HrReportController@groupReport');
Route::any('/hr/group/staff/{id}', 'Hr\HrStaffController@groupStaff');

Route::any('/hr/department', 'Hr\HrStaffController@department');
Route::any('/hr/department/staff/{id}', 'Hr\HrStaffController@departmentStaff');
Route::any('/hr/certificate', 'Hr\HrStaffController@certificate');
Route::any('/hr/assign/coursegroup/{id}', 'Hr\HrStaffController@assignCourseToGroup');

Route::any('/hr/courses', 'Hr\HrCourseController@index');
Route::any('/hr/course/add', 'Hr\HrCourseController@add');
Route::post('/hr/course/addcategory', 'Hr\HrCourseController@addCategory');
Route::any('/hr/report', 'Hr\HrCourseController@report');
Route::any('/hr/webinar', 'Hr\HrWebinarController@index');
Route::any('/hr/billing', 'Hr\HrSettingController@billing');
Route::any('/hr/setting', 'Hr\HrSettingController@setting');

Route::any('/hr/staff/report/{id}', 'Hr\HrReportController@staff');
Route::any('/hr/staff/course/{id}', 'Hr\HrCourseController@staff');
Route::any('/delete/{model}/{id}', 'DeleteController@index');
?>
