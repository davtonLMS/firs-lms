<?php

use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Hr\HrCertificateController;
use App\Http\Controllers\Hr\HrCourseController;
use App\Http\Controllers\Hr\HrDashboardController;
use App\Http\Controllers\Hr\HrReportController;
use App\Http\Controllers\Hr\HrSettingController;
use App\Http\Controllers\Hr\HrStaffController;
use App\Http\Controllers\Hr\HrWebinarController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

//HR ROUTES
Route::middleware(['hr_route'])->group(function () {
    Route::get('/home',  [HrDashboardController::class, 'index']);
    Route::get('/hr',  [HrDashboardController::class, 'index']);
    Route::get('/hr/dashboard',  [HrDashboardController::class, 'index']);
    Route::any('/hr/staff',  [HrStaffController::class, 'index']);
    Route::post('/hr/staff/add', [HrStaffController::class, 'add'])->middleware('check_subscription');
    Route::get('/hr/staff/disable/{id}', [HrStaffController::class, 'disableStaff']);
    Route::get('/hr/staff/enable/{id}', [HrStaffController::class, 'enableStaff']);

    Route::get('/hr/group/disable/{id}', [HrStaffController::class, 'disableGroup']);
    Route::get('/hr/group/enable/{id}', [HrStaffController::class, 'enableGroup']);

    Route::post('/hr/staff/uploadbatch', [HrStaffController::class, 'upload'])->middleware('check_subscription');
    Route::any('/hr/group/report/{id}', [HrReportController::class, 'groupReport'] );
    Route::any('/hr/group/staff/{id}',  [HrStaffController::class, 'groupStaff']);

    //DEPARTMENT
    Route::get('/hr/department',  [HrStaffController::class, 'department']);
    Route::post('/hr/department/save',  [HrStaffController::class, 'saveDepartment'])->middleware('check_subscription');
    Route::any('/hr/department/staff/{id}',  [HrStaffController::class, 'departmentStaff']);
    Route::any('/hr/department/removestaff/{id}',  [HrStaffController::class, 'removeDepartmentStaff']);
    Route::any('/hr/department/delete/{id}',  [HrStaffController::class, 'deleteDepartment']);

    Route::any('/hr/certificate',  [HrCertificateController::class, 'index']);
    Route::any('/hr/assign/coursegroup/{id}',  [HrStaffController::class, 'assignCourseToGroup'])->middleware('check_subscription');
    Route::post('/hr/assigncoursegroup',  [HrStaffController::class, 'assignCourseToGroupRaw'])->middleware('check_subscription');

    Route::any('/hr/courses',  [HrCourseController::class, 'index']);
    Route::get('/hr/course/add',  [HrCourseController::class, 'add']);
    Route::post('/hr/course/save',  [HrCourseController::class, 'saveCourse']);
    Route::any('/hr/course/edit/{id}',  [HrCourseController::class, 'edit']);
    Route::any('/hr/course/detail/{id}',  [HrCourseController::class, 'detail']);
    Route::any('/hr/course/preview/{id}',  [HrCourseController::class, 'preview']);
    Route::any('/hr/course/report/{id}',  [HrCourseController::class, 'report']);
    Route::any('/hr/course/quizzes/{id}',  [HrCourseController::class, 'quizzes']);
    Route::any('/hr/course/addquiz/{id}',  [HrCourseController::class, 'addquiz']);
    Route::post('/hr/course/addcategory',  [HrCourseController::class, 'addCategory']);
    Route::any('/hr/course/modules/{id}',  [HrCourseController::class, 'modules']);
    Route::any('/hr/course/modules/topics/{id}',  [HrCourseController::class, 'topics']);
    Route::any('/hr/course/staff/{id}',  [HrCourseController::class, 'staff']);
    Route::any('/hr/librarycourse',  [HrCourseController::class, 'libraryCourses']);

    Route::any('/hr/topic/resources/{id}',  [HrCourseController::class, 'resources']);
    Route::any('/hr/report',  [HrCourseController::class, 'report']);
    Route::get('/hr/webinar',  [HrWebinarController::class, 'index']);
    Route::post('/hr/webinar/save',  [HrWebinarController::class, 'save'])->middleware('check_subscription');


    Route::any('/hr/staff/report/{id}',  [HrReportController::class, 'staff']);
    Route::any('/hr/staff/course/{id}',  [HrCourseController::class, 'staffCourses']);
    Route::post('/hr/staff/course/assign/{id}',  [HrCourseController::class, 'assignStaffCourse']);

    Route::post('/hr/assignstafftocourse',  [HrCourseController::class, 'assignStaffCourseRaw']);
    Route::post('/hr/assignstafftogroup',  [HrStaffController::class, 'assignStaffGroupRaw']);

    //assign course to all staff
    Route::get('/hr/course/allstaffassign/{id}',  [HrCourseController::class, 'assignCourseToAllStaff']);
    Route::post('/hr/learningpath/add',   [HrCourseController::class, 'addLearningPath']);
    Route::any('/hr/learningpath/setup/{id}', [HrCourseController::class, 'setupLearningPath']);
    Route::any('/hr/learningpath/levels/{id}',  [HrCourseController::class, 'learningPathLevels']);
    Route::any('/hr/learningpath/courses/{id}',  [HrCourseController::class, 'learningPathCourses']);

//      REPORTS
    Route::any('/hr/reports',  [HrReportController::class, 'index']);

    //COMMUNITY
    Route::any('/hr/community',  [CommunityController::class, 'index']);


    //SETTINGS
    Route::get('/hr/billing',  [HrSettingController::class, 'billing']);
    Route::post('/hr/billing/getplan',  [HrSettingController::class, 'getPlanBilling']);
    Route::get('/hr/billing/cards',  [HrSettingController::class, 'cards']);
    Route::get('/hr/payment/addcard',  [PaymentController::class, 'hrAddCard']);
    Route::any('/hr/setting',  [HrSettingController::class, 'setting']);
    Route::get('/hr/company/profile',  [HrSettingController::class, 'companyProfileView']);
    Route::post('/hr/company/profile',  [HrSettingController::class, 'companyProfileSave'])->middleware('check_subscription');
    Route::get('/hr/changepassword',  [HrSettingController::class, 'changePasswordView']);
    Route::post('/hr/changepassword',  [HrSettingController::class, 'changePasswordSave'])->middleware('check_subscription');
    Route::get('/hr/dashboard/customize',  [HrSettingController::class, 'customizeDashboardView']);
    Route::post('/hr/dashboard/customize',  [HrSettingController::class, 'customizeDashboardSave'])->middleware('check_subscription');
});


//payment route
Route::get('/hr/payment/callback',  [PaymentController::class, 'hrCallBack']);
Route::get('/hr/payment/cardcallback',  [PaymentController::class, 'hrCardCallBack']);

?>
