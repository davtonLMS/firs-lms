<?php

use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Hr\HrAccessController;
use App\Http\Controllers\Hr\HrCertificateController;
use App\Http\Controllers\Hr\HrCourseController;
use App\Http\Controllers\Hr\HrDashboardController;
use App\Http\Controllers\Hr\HrDivisionController;
use App\Http\Controllers\Hr\HrPushController;
use App\Http\Controllers\Hr\HrReportController;
use App\Http\Controllers\Hr\HrSettingController;
use App\Http\Controllers\Hr\HrStaffController;
use App\Http\Controllers\Hr\HrSubsidiaryController;
use App\Http\Controllers\Hr\HrTrainingCalenderController;
use App\Http\Controllers\Hr\HrWebinarController;
use App\Http\Controllers\PaymentControllers;
use Illuminate\Support\Facades\Route;

Route::get('/',  [LoginController::class, 'login']);
Route::any('hr/community',  [CommunityController::class, 'index']);
Route::any('hr/json/getstaff/{id}',  [HrStaffController::class, 'getJsonStaff']);

//HR ROUTES
Route::middleware(['hr_route', 'company_role', 'timespent_tracker'])->group(function () {
    Route::get('home',  [HrDashboardController::class, 'index']);
    Route::get('hr',  [HrDashboardController::class, 'index']);
    Route::get('hr/dashboard',  [HrDashboardController::class, 'index']);
    Route::any('hr/staff',  [HrStaffController::class, 'index']);
    Route::post('hr/staff/add', [HrStaffController::class, 'add'])->middleware('check_subscription');
    Route::post('hr/staff/edit', [HrStaffController::class, 'editStaff']);
    Route::post('hr/staff/delete', [HrStaffController::class, 'deleteStaffs']);
    Route::get('hr/staff/disable/{id}', [HrStaffController::class, 'disableStaff']);
    Route::get('hr/staff/enable/{id}', [HrStaffController::class, 'enableStaff']);

    Route::post('hr/learninggroup/edit', [HrStaffController::class, 'editGroup']);
    Route::get('hr/group/delete/{id}', [HrStaffController::class, 'deleteGroup']);
    Route::get('hr/group/disable/{id}', [HrStaffController::class, 'disableGroup']);
    Route::get('hr/group/enable/{id}', [HrStaffController::class, 'enableGroup']);

    Route::post('hr/staff/uploadbatch', [HrStaffController::class, 'upload']);
    Route::post('hr/group/uploadbatch', [HrStaffController::class, 'uploadLearningGroupBatch']);
    Route::any('hr/group/report/{id}', [HrReportController::class, 'groupReport']);
    Route::any('hr/group/staff/{id}',  [HrStaffController::class, 'groupStaff']);

    Route::any('hr/staff/sort',  [HrStaffController::class, 'StaffSort']);

    //DEPARTMENT
    Route::get('hr/department',  [HrStaffController::class, 'department']);
    Route::post('hr/department/save',  [HrStaffController::class, 'saveDepartment'])->middleware('check_subscription');
    Route::post('hr/department/edit',  [HrStaffController::class, 'editDepartment'])->middleware('check_subscription');
    Route::any('hr/department/staff/{id}',  [HrStaffController::class, 'departmentStaff']);
    Route::any('hr/department/removestaff/{id}',  [HrStaffController::class, 'removeDepartmentStaff']);
    Route::any('hr/department/delete/{id}',  [HrStaffController::class, 'deleteDepartment']);

    //SUBSIDIARY
    Route::get('hr/subsidiary',  [HrSubsidiaryController::class, 'subsidiary']);
    Route::post('hr/subsidiary/save',  [HrSubsidiaryController::class, 'saveSubsidiary']);
    Route::post('hr/subsidiary/edit',  [HrSubsidiaryController::class, 'editSubsidiary'])->middleware('check_subscription');
    Route::any('hr/subsidiary/staff/{id}',  [HrSubsidiaryController::class, 'subsidiaryStaff']);
    Route::any('hr/subsidiary/removestaff/{id}',  [HrSubsidiaryController::class, 'removeSubsidiaryStaff']);
    Route::any('hr/subsidiary/delete/{id}',  [HrSubsidiaryController::class, 'deleteSubsidiary']);

    //Division
    Route::get('hr/division',  [HrDivisionController::class, 'division']);
    Route::post('hr/division/save',  [HrDivisionController::class, 'saveDivision']);
    Route::post('hr/division/edit',  [HrDivisionController::class, 'editDivision'])->middleware('check_subscription');
    Route::any('hr/division/staff/{id}',  [HrDivisionController::class, 'divisionStaff']);
    Route::any('hr/division/removestaff/{id}',  [HrDivisionController::class, 'removeDivisionStaff']);
    Route::any('hr/division/delete/{id}',  [HrDivisionController::class, 'deleteDivision']);

    Route::any('hr/certificate',  [HrCertificateController::class, 'index']);

    //Training calender
    Route::any('hr/training-calender',  [HrTrainingCalenderController::class, 'index']);
    Route::get('hr/training-calender/modify/{id}',  [HrTrainingCalenderController::class, 'modifyview']);
    Route::get('hr/training-calender/training/staffs/{tcid}/{id}',  [HrTrainingCalenderController::class, 'addStaffview']);
    Route::get('hr/training-calender/training/attendance/{tcid}/{id}',  [HrTrainingCalenderController::class, 'viewattendance']);
    Route::get('hr/training-calender/markedattendance/{id}',  [HrTrainingCalenderController::class, 'viewmarkedattendance']);
    Route::get('hr/training-calender/pendingapproval/{tcid}/{id}',  [HrTrainingCalenderController::class, 'pendingapproval']);
    Route::get('hr/training-calender/approved/{tcid}/{id}',  [HrTrainingCalenderController::class, 'attendanceapproved']);
    Route::post('hr/approve-attendance',  [HrTrainingCalenderController::class, 'approveAttendance']);
    Route::post('hr/mark-attendance-tmc',  [HrTrainingCalenderController::class, 'Markattendance']);
    Route::post('hr/upload-training-calender',  [HrTrainingCalenderController::class, 'uploadCalender']);
    Route::post('hr/edit-training-calender',  [HrTrainingCalenderController::class, 'EditCalender']);
    Route::post('hr/add-training-calender',  [HrTrainingCalenderController::class, 'addCalender']);
    Route::post('hr/edit-training',  [HrTrainingCalenderController::class, 'EditTraining']);
    Route::post('hr/add-staff-calender',  [HrTrainingCalenderController::class, 'addStaff']);
    Route::post('hr/delete-staff-calender',  [HrTrainingCalenderController::class, 'deleteStaff']);
    Route::post('hr/delete-training-calender',  [HrTrainingCalenderController::class, 'deleteTC']);
    Route::post('hr/edit-training-calender',  [HrTrainingCalenderController::class, 'EditCalender']);


    //assign courses
    Route::any('hr/assign/coursegroup/{id}',  [HrStaffController::class, 'assignCourseToGroup'])->middleware('check_subscription');
    Route::post('hr/assigncoursegroup',  [HrStaffController::class, 'assignCourseToGroupRaw'])->middleware('check_subscription');
    Route::post('hr/assigncourse/department',  [HrStaffController::class, 'assignCourseToDepartment'])->middleware('check_subscription');
    Route::post('hr/assigncourse/division',  [HrStaffController::class, 'assignCourseToDivision'])->middleware('check_subscription');
    Route::post('hr/assigncourse/subsidiary',  [HrStaffController::class, 'assignCourseToSubsidiary'])->middleware('check_subscription');
    Route::any('hr/reassign/course_user/{id}',  [HrCourseController::class, 'reAssignStaffCourse']);
    Route::get('hr/unassign/course_user/{id}',  [HrCourseController::class, 'unAssignStaffCourse']);
    Route::post('hr/staff/course/assign/{id}',  [HrCourseController::class, 'assignStaffCourse']);

    Route::post('hr/{action}/course_users',  [HrCourseController::class, 'assignAndReassignMult'])->name("hr.maxre-unassignment");


    //PUSH MESSAGES
    Route::get('hr/pushmsg',  [HrPushController::class, 'index']);
    Route::post('hr/pushmsg/send',  [HrPushController::class, 'sendPush']);


    Route::any('hr/courses',  [HrCourseController::class, 'index']);
    Route::get('hr/course/add',  [HrCourseController::class, 'add']);
    Route::any('hr/course/assignments/{id}',  [HrCourseController::class, 'assignments']);
    Route::any('hr/course/assignment/staffs/{ref}',  [HrCourseController::class, 'assignmentStaff']);
    Route::any('hr/course/setduration/{id}',  [HrCourseController::class, 'setDuration']);
    Route::any('hr/learningpath/setduration/{id}',  [HrCourseController::class, 'LpsetDuration']);
    Route::any('hr/course/seteditduration/{id}',  [HrCourseController::class, 'setEditDuration']);
    Route::get('hr/course/requests',  [HrCourseController::class, 'courseRequests']);
    //    Route::post('hr/course/setduration',  [HrCourseController::class, 'setDuration']);
    Route::get('hr/course/addscorm',  [HrCourseController::class, 'addscormView']);
    Route::post('hr/course/addscorm',  [HrCourseController::class, 'addscorm']);
    Route::post('hr/course/save',  [HrCourseController::class, 'saveCourse']);
    Route::any('hr/course/edit/{id}',  [HrCourseController::class, 'edit']);
    Route::any('hr/course/changescormfile/{id}',  [HrCourseController::class, 'changeScormFile']);
    Route::any('hr/course/detail/{id}',  [HrCourseController::class, 'detail']);
    Route::any('course/preview/{id}',  [HrCourseController::class, 'preview']);
    Route::any('hr/course/preview/{id}',  [HrCourseController::class, 'preview']);
    Route::any('hr/scormcourse/preview/{id}',  [HrCourseController::class, 'scormPreview']);
    Route::get('hr/course/playscorm/{cid}/{slug}', [HrCourseController::class, 'takeScormCoursePreview']);
    Route::any('hr/course/processpayment/{id}',  [HrCourseController::class, 'processPurchase']);
    Route::any('hr/course/buy/cards/{id}',  [HrSettingController::class, 'courseCards']);


    //payment route
    Route::any('hr/course/addcard/{id}',  [PaymentControllers::class, 'hrCourseAddCard']);
    Route::any('hr/course/buy/{cid}/{coid}',  [PaymentControllers::class, 'hrCourseChargeCard']);
    Route::get('hr/payment/addcard',  [PaymentControllers::class, 'hrAddCard']);
    Route::get('hr/payment/chargecard/{id}',  [PaymentControllers::class, 'hrSubscriptionChargeCard']);



    Route::any('hr/course/report/{id}',  [HrReportController::class, 'courseReport']);
    Route::any('hr/course/quizzes/{id}',  [HrCourseController::class, 'quizzes']);
    Route::get('hr/course/addquiz/{id}',  [HrCourseController::class, 'addquiz']);
    Route::any('hr/quiz/edit/{id}',  [HrCourseController::class, 'editQuiz']);
    Route::post('hr/course/addquiz/{id}',  [HrCourseController::class, 'saveQuiz']);

    Route::get('hr/course/addquiz/batch/{id}',  [HrCourseController::class, 'addBatchQuiz']);
    Route::post('hr/course/addquiz/batch/{id}',  [HrCourseController::class, 'uploadBatchQuiz']);

    Route::post('hr/course/addcategory',  [HrCourseController::class, 'addCategory']);
    Route::post('hr/coursecategory/edit',  [HrCourseController::class, 'editCategory']);
    Route::get('hr/course/modules/{id}',  [HrCourseController::class, 'modules']);
    Route::post('hr/course/addmodule/{id}',  [HrCourseController::class, 'addModule']);
    Route::post('hr/course/editmodule',  [HrCourseController::class, 'editModule']);
    Route::any('hr/course/modules/topics/{id}',  [HrCourseController::class, 'topics']);
    Route::any('hr/topic/edit',  [HrCourseController::class, 'editTopic']);
    Route::any('hr/course/staff/{id}',  [HrCourseController::class, 'staff']);
    Route::any('hr/librarycourse',  [HrCourseController::class, 'libraryCourses']);

    Route::any('hr/topic/resources/{id}',  [HrCourseController::class, 'resources']);
    Route::any('hr/topic/resources/enable_download/{id}',  [HrCourseController::class, 'enableDownload']);
    Route::any('topic/setprimary/{id}',  [HrCourseController::class, 'setPrimary']);

    Route::any('hr/leaderboard', [HrReportController::class, 'leaderboard']);
    Route::any('hr/c_leaderboard', [HrReportController::class, 'leaderboard']);



    Route::any('hr/staff/report/{id}',  [HrReportController::class, 'staff']);
    Route::any('hr/staff/course/{id}',  [HrCourseController::class, 'staffCourses']);
    Route::get('hr/course/approverequest/{id}',  [HrCourseController::class, 'approveStaffCourseRequest']);
    Route::get('hr/course/declinerequest/{id}',  [HrCourseController::class, 'declineStaffCourseRequest']);
    Route::get('hr/learningpath/staff/courses/view/{slug}',  [HrCourseController::class, 'learningPathCoursesView']);

    Route::post('hr/assignstafftocourse',  [HrCourseController::class, 'assignStaffCourseRaw']);
    Route::post('hr/assignstafftogroup',  [HrStaffController::class, 'assignStaffGroupRaw']);

    //assign course to all staff
    Route::get('hr/course/allstaffassign/{id}',  [HrCourseController::class, 'assignCourseToAllStaff']);
    Route::post('hr/learningpath/add',   [HrCourseController::class, 'addLearningPath']);
    Route::post('hr/learningpath/edit',   [HrCourseController::class, 'editLearningPath']);
    Route::any('hr/learningpath/staff/{id}', [HrCourseController::class, 'learningPathStaff']);
    Route::any('hr/learningpath/assignstaff/{id}', [HrCourseController::class, 'assignStaffToLearningPath']);
    Route::any('hr/learningpath/uploadbatch/{id}', [HrCourseController::class, 'MultipleassignStaffToLearningPath']);
    Route::any('hr/learningpath/setup/{id}', [HrCourseController::class, 'setupLearningPath']);
    Route::any('hr/learningpath/levels/{id}',  [HrCourseController::class, 'learningPathLevels']);
    Route::any('hr/learningpath/courses/{id}',  [HrCourseController::class, 'learningPathCourses']);

    //REPORTS
    Route::any('hr/reports',  [HrReportController::class, 'index']);
    Route::any('hr/report',  [HrReportController::class, 'index']);
    //COMMUNITY

    Route::any('hr/community/groups',  [CommunityController::class, 'groups']);
    Route::post('hr/communitygroup/edit',   [CommunityController::class, 'editGroup']);



    //SETTINGS
    Route::get('hr/admins',  [HrSettingController::class, 'admins']);
    Route::get('hr/admin/profile',  [HrSettingController::class, 'adminProfile']);
    Route::post('hr/admin/profile',  [HrSettingController::class, 'adminProfileSave']);
    Route::get('hr/admins/add',  [HrSettingController::class, 'adminsAdd']);
    Route::post('hr/admins/add',  [HrSettingController::class, 'adminsSave']);

    Route::get('hr/access',  [HrAccessController::class, 'index']);
    Route::get('hr/access/updateroute',  [HrAccessController::class, 'routes']);
    Route::get('hr/access/routes/{id}',  [HrAccessController::class, 'accessRoutes']);
    Route::any('hr/access/assignroute/{id}',  [HrAccessController::class, 'assignRoute']);
    Route::post('hr/access/add',  [HrAccessController::class, 'addAccess']);

    Route::get('hr/development',  [HrSettingController::class, 'development']);
    Route::post('hr/development',  [HrSettingController::class, 'developmentSave']);
    Route::get('hr/billing',  [HrSettingController::class, 'billing']);
    Route::post('hr/billing/getplan',  [HrSettingController::class, 'getPlanBilling']);
    Route::get('hr/billing/cards',  [HrSettingController::class, 'cards']);
    Route::any('hr/emailnotification', [HrSettingController::class, 'emailnotification']);
    Route::any('hr/setting',  [HrSettingController::class, 'setting']);
    Route::any('hr/company/adsetting',  [HrSettingController::class, 'adSetting']);
    Route::any('hr/company/open-library',  [HrSettingController::class, 'openLibrary']);
    Route::get('hr/company/profile',  [HrSettingController::class, 'companyProfileView']);
    Route::post('hr/company/profile',  [HrSettingController::class, 'companyProfileSave'])->middleware('check_subscription');
    Route::get('hr/changepassword',  [HrSettingController::class, 'changePasswordView']);
    Route::post('hr/changepassword',  [HrSettingController::class, 'changePasswordSave'])->middleware('check_subscription');
    Route::get('hr/dashboard/customize',  [HrSettingController::class, 'customizeDashboardView']);
    Route::post('hr/dashboard/customize',  [HrSettingController::class, 'customizeDashboardSave']);
    Route::get('hr/workflow',  [HrCourseController::class, 'hrWorkflow']);
    //    Route::post('hr/dashboard/customize',  [HrSettingController::class, 'customizeDashboardSave'])->middleware('check_subscription');
    Route::post('hr/uploadopen-library',  [HrSettingController::class, 'uploadOpenLibrary']);
    Route::post('hr/editopen-library',  [HrSettingController::class, 'editOpenLibrary']);
    Route::get('hr/deleteopen-library/{any}', [HrSettingController::class, 'DeleteOpenLibrary']);
    //WEBINAR
    Route::get('hr/webinar', [HrWebinarController::class, 'index']);
    Route::get('hr/webinar/invitees/{any}', [HrWebinarController::class, 'invitees']);
    Route::get('hr/webinar/registrants/{any}', [HrWebinarController::class, 'registrants']);

    Route::get('hr/webinar/attendees/{any}', [HrWebinarController::class, 'attendees']);
    Route::get('hr/webinar/delete/{any}', [HrWebinarController::class, 'DeleteWebinar']);

    Route::any('hr/webinar/export/{any}',  [HrWebinarController::class, 'WebinarExport']);

    Route::any('hr/getconsent',  [HrWebinarController::class, 'getconsent']);
    Route::post('hr/webinar/add',  [HrWebinarController::class, 'add']);
    Route::post('hr/webinar/edit',  [HrWebinarController::class, 'edit']);

    Route::post('hr/webinar/invitees/{any}', [HrWebinarController::class, 'AddInvitees']);
});


//payment routes 2
Route::get('hr/payment/course/callback',  [PaymentControllers::class, 'hrCourseCallBack']);
Route::get('hr/payment/callback',  [PaymentControllers::class, 'hrCallBack']);
Route::get('hr/payment/cardcallback',  [PaymentControllers::class, 'hrCardCallBack']);

//

//EXPORTS
Route::any('hr/export/staff',  [ExportController::class, 'hrStaff']);
Route::any('hr/export/group',  [ExportController::class, 'hrGroup']);
Route::any('hr/export/groupstaff/{id}',  [ExportController::class, 'hrGroupStaff']);
Route::any('hr/export/department',  [ExportController::class, 'hrDepartment']);
Route::any('hr/export/subsidiary',  [ExportController::class, 'hrSubsidiary']);
Route::any('hr/export/division',  [ExportController::class, 'hrDivision']);
Route::any('hr/export/departmentstaff/{id}',  [ExportController::class, 'hrDepartmentStaff']);
Route::any('hr/export/courses',  [ExportController::class, 'hrCourses']);
Route::any('hr/export/course/staff/{id}',  [ExportController::class, 'hrCourseStaff']);
Route::any('hr/export/learningpath',  [ExportController::class, 'hrLearningPath']);
Route::any('hr/export/certificate',  [ExportController::class, 'hrCertificates']);
//Route::any('hr/export/community',  [ExportController::class,'community']);
Route::any('hr/export/webinar',  [ExportController::class, 'hrWebinar']);
Route::any('hr/export/reports/{id}',  [ExportController::class, 'hrReports']);
Route::any('hr/export/masterreport/{id}',  [ExportController::class, 'hrMasterReports']);
Route::any('hr/mail/loginreminder/{id}',  [ExportController::class, 'hrLoginReminder']);
