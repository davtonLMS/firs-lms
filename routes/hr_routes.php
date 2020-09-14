<?php

use Illuminate\Support\Facades\Route;

//HR ROUTES
Route::middleware(['hr_route'])->group(function () {
    Route::get('/home', 'Hr\HrDashboardController@index');
    Route::get('/hr', 'Hr\HrDashboardController@index');
    Route::get('/hr/dashboard', 'Hr\HrDashboardController@index');
    Route::any('/hr/staff', 'Hr\HrStaffController@index');
    Route::post('/hr/staff/add', 'Hr\HrStaffController@add');
    Route::get('/hr/staff/disable/{id}', 'Hr\HrStaffController@disableStaff');
    Route::get('/hr/staff/enable/{id}', 'Hr\HrStaffController@enableStaff');

    Route::get('/hr/group/disable/{id}', 'Hr\HrStaffController@disableGroup');
    Route::get('/hr/group/enable/{id}', 'Hr\HrStaffController@enableGroup');

    Route::post('/hr/staff/uploadbatch', 'Hr\HrStaffController@upload');
    Route::any('/hr/group/report/{id}', 'Hr\HrReportController@groupReport');
    Route::any('/hr/group/staff/{id}', 'Hr\HrStaffController@groupStaff');

    //DEPARTMENT
    Route::any('/hr/department', 'Hr\HrStaffController@department');
    Route::any('/hr/department/staff/{id}', 'Hr\HrStaffController@departmentStaff');
    Route::any('/hr/department/removestaff/{id}', 'Hr\HrStaffController@removeDepartmentStaff');
    Route::any('/hr/department/delete/{id}', 'Hr\HrStaffController@deleteDepartment');

    Route::any('/hr/certificate', 'Hr\HrCertificateController@index');
    Route::any('/hr/assign/coursegroup/{id}', 'Hr\HrStaffController@assignCourseToGroup');
    Route::post('/hr/assigncoursegroup', 'Hr\HrStaffController@assignCourseToGroupRaw');

    Route::any('/hr/courses', 'Hr\HrCourseController@index');
    Route::any('/hr/course/add', 'Hr\HrCourseController@add');
    Route::any('/hr/course/edit/{id}', 'Hr\HrCourseController@edit');
    Route::any('/hr/course/detail/{id}', 'Hr\HrCourseController@detail');
    Route::any('/hr/course/preview/{id}', 'Hr\HrCourseController@preview');
    Route::any('/hr/course/report/{id}', 'Hr\HrCourseController@report');
    Route::any('/hr/course/quizzes/{id}', 'Hr\HrCourseController@quizzes');
    Route::any('/hr/course/addquiz/{id}', 'Hr\HrCourseController@addquiz');
    Route::post('/hr/course/addcategory', 'Hr\HrCourseController@addCategory');
    Route::any('/hr/course/modules/{id}', 'Hr\HrCourseController@modules');
    Route::any('/hr/course/modules/topics/{id}', 'Hr\HrCourseController@topics');
    Route::any('/hr/course/staff/{id}', 'Hr\HrCourseController@staff');

    Route::any('/hr/topic/resources/{id}', 'Hr\HrCourseController@resources');
    Route::any('/hr/report', 'Hr\HrCourseController@report');
    Route::any('/hr/webinar', 'Hr\HrWebinarController@index');
    Route::any('/hr/billing', 'Hr\HrSettingController@billing');
    Route::any('/hr/setting', 'Hr\HrSettingController@setting');

    Route::any('/hr/staff/report/{id}', 'Hr\HrReportController@staff');
    Route::any('/hr/staff/course/{id}', 'Hr\HrCourseController@staffCourses');
    Route::post('/hr/staff/course/assign/{id}', 'Hr\HrCourseController@assignStaffCourse');

    Route::post('/hr/assignstafftocourse', 'Hr\HrCourseController@assignStaffCourseRaw');
    Route::post('/hr/assignstafftogroup', 'Hr\HrStaffController@assignStaffGroupRaw');

    //assign course to all staff
    Route::get('/hr/course/allstaffassign/{id}', 'Hr\HrCourseController@assignCourseToAllStaff');
    Route::post('/hr/learningpath/add', 'Hr\HrCourseController@addLearningPath');
    Route::any('/hr/learningpath/setup/{id}', 'Hr\HrCourseController@setupLearningPath');
    Route::any('/hr/learningpath/levels/{id}', 'Hr\HrCourseController@learningPathLevels');
    Route::any('/hr/learningpath/courses/{id}', 'Hr\HrCourseController@learningPathCourses');

//      REPORTS
    Route::any('/hr/reports', 'Hr\HrReportController@index');

    //COMMUNITY
    Route::any('/hr/community', 'CommunityController@index');
});
?>
