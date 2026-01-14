<?php

use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Hr\HrAccessController;
use App\Http\Controllers\Hr\HrCertificateController;
use App\Http\Controllers\Hr\HrCourseController;
use App\Http\Controllers\Hr\HrDashboardController;
use App\Http\Controllers\Hr\HrDivisionController;
use App\Http\Controllers\Hr\HrLearningGroupController;
use App\Http\Controllers\Hr\HrPushController;
use App\Http\Controllers\Hr\HrReportController;
use App\Http\Controllers\Hr\HrSettingController;
use App\Http\Controllers\Hr\HrStaffController;
use App\Http\Controllers\Hr\HrSubsidiaryController;
use App\Http\Controllers\Hr\HrTrainerController;
use App\Http\Controllers\Hr\HrTrainingCalenderController;
use App\Http\Controllers\Hr\HrWebinarController;
use App\Http\Controllers\PaymentControllers;
use App\Http\Controllers\TrackBatchableJobController;
use Illuminate\Support\Facades\Route;

Route::get('/',  [LoginController::class, 'login']);
Route::any('hr/community',  [CommunityController::class, 'index']);
Route::any('hr/json/getstaff/{id}',  [HrStaffController::class, 'getJsonStaff']);

//HR ROUTES
Route::middleware(['hr_route', 'company_role', 'timespent_tracker'])
    ->name('hr.')
    ->group(function () {
        Route::get('home',  [HrDashboardController::class, 'index'])->name('Home');
        Route::get('hr',  [HrDashboardController::class, 'index'])->name('HRDashboard');
        Route::get('hr/dashboard',  [HrDashboardController::class, 'index'])->name('Dashboard');
        Route::any('hr/learninggroup',  [HrLearningGroupController::class, 'index'])->name('Learninggroup');

        Route::get('hr/searchStaff', [HrStaffController::class, 'getStaff'])->name("staff.search");
        Route::any('hr/staff',  [HrStaffController::class, 'index'])->name('Staffs');
        Route::post('hr/staff/add', [HrStaffController::class, 'add'])->name('AddStaff')->middleware('check_subscription');
        Route::post('hr/staff/edit', [HrStaffController::class, 'editStaff'])->name('EditStaff');
        Route::post('hr/staff/delete', [HrStaffController::class, 'deleteStaffs'])->name('DeleteStaff');
        Route::get('hr/staff/disable/{id}', [HrStaffController::class, 'disableStaff'])->name('DisableStaff');
        Route::get('hr/staff/enable/{id}', [HrStaffController::class, 'enableStaff'])->name('EnableStaff');

        Route::post('hr/learninggroup/edit', [HrStaffController::class, 'editGroup'])->name('EditGroup');
        Route::get('hr/group/delete/{id}', [HrStaffController::class, 'deleteGroup'])->name('DeleteGroup');


        Route::get('hr/group/disable/{id}', [HrStaffController::class, 'disableGroup'])->name('DisableGroup');
        Route::get('hr/group/enable/{id}', [HrStaffController::class, 'enableGroup'])->name('EnableGroup');

        Route::post('hr/staff/uploadbatch', [HrStaffController::class, 'upload'])->name('UploadBatch');
        Route::post('hr/group/uploadbatch', [HrStaffController::class, 'uploadLearningGroupBatch'])->name('UploadlearningGroupBatch');
        Route::any('hr/group/report/{id}', [HrReportController::class, 'groupReport'])->name('GroupReport');
        Route::any('hr/group/staff/{id}',  [HrStaffController::class, 'groupStaff'])->name('GroupStaffs');

        Route::any('hr/staff/sort',  [HrStaffController::class, 'StaffSort']);

        //DEPARTMENT
        Route::get('hr/department',  [HrStaffController::class, 'department'])->name('ListDepartment');
        Route::post('hr/department/save',  [HrStaffController::class, 'saveDepartment'])->name('AddDepartment')->middleware('check_subscription');
        Route::post('hr/department/edit',  [HrStaffController::class, 'editDepartment'])->name('EditDepartment')->middleware('check_subscription');
        Route::any('hr/department/staff/{id}',  [HrStaffController::class, 'departmentStaff'])->name('DepartmentStaffs');
        Route::any('hr/department/removestaff/{id}',  [HrStaffController::class, 'removeDepartmentStaff'])->name('DepartmentRemoveStaff');
        Route::any('hr/department/delete/{id}',  [HrStaffController::class, 'deleteDepartment'])->name('DeleteDepartment');

        //SUBSIDIARY
        Route::get('hr/subsidiary',  [HrSubsidiaryController::class, 'subsidiary'])->name('ListSubsidiary');
        Route::post('hr/subsidiary/save',  [HrSubsidiaryController::class, 'saveSubsidiary'])->name('SaveSubsidiary');
        Route::post('hr/subsidiary/edit',  [HrSubsidiaryController::class, 'editSubsidiary'])->name('EditSubsidiary')->middleware('check_subscription');
        Route::any('hr/subsidiary/staff/{id}',  [HrSubsidiaryController::class, 'subsidiaryStaff'])->name('SubsidiaryStaff');
        Route::any('hr/subsidiary/removestaff/{id}',  [HrSubsidiaryController::class, 'removeSubsidiaryStaff'])->name('RemoveSubsidiaryStaff');
        Route::any('hr/subsidiary/delete/{id}',  [HrSubsidiaryController::class, 'deleteSubsidiary'])->name('DeleteSubsidiary');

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
        Route::post('hr/upload-training-calender-staff',  [HrTrainingCalenderController::class, 'uploadFileForMaxStaffAssignment']);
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
        Route::post('hr/staff/course/assignviaemail/{id}',  [HrCourseController::class, 'assignMaxStaffToCourseViaEmailAsync'])->name("hr.course.assign_staff_via_email");

        Route::post('hr/{action}/course_users',  [HrCourseController::class, 'assignAndReassignMult'])->name("hr.maxre-unassignment");


        //PUSH MESSAGES
        Route::get('hr/pushmsg',  [HrPushController::class, 'index']);
        Route::post('hr/pushmsg/send',  [HrPushController::class, 'sendPush']);


        Route::any('hr/learningpath',  [HrCourseController::class, 'learningpath'])->name('Learning Path');
        Route::any('hr/courses',  [HrCourseController::class, 'index'])->name('Courses');
        Route::get('hr/course/add',  [HrCourseController::class, 'add'])->name('Add Course');
        Route::any('hr/course/assignments/{id}',  [HrCourseController::class, 'assignments'])->name('Course Assignments');
        Route::any('hr/course/assignment/staffs/{ref}',  [HrCourseController::class, 'assignmentStaff'])->name('Course Assigned Staffs');
        Route::any('hr/course/setduration/{id}',  [HrCourseController::class, 'setDuration'])->name('Set Course Duration');
        Route::any('hr/learningpath/setduration/{id}',  [HrCourseController::class, 'LpsetDuration'])->name('Set Learning Path Duration');
        Route::any('hr/course/seteditduration/{id}',  [HrCourseController::class, 'setEditDuration'])->name('Edit Course Duration');
        Route::get('hr/course/requests',  [HrCourseController::class, 'courseRequests'])->name('Course Requests');
        //    Route::post('hr/course/setduration',  [HrCourseController::class, 'setDuration']);
        Route::get('hr/course/addscorm',  [HrCourseController::class, 'addscormView'])->name('Add Scorm View');
        Route::post('hr/course/addscorm',  [HrCourseController::class, 'addscorm'])->name('Add Scorm');
        Route::post('hr/course/save',  [HrCourseController::class, 'saveCourse'])->name('Save Course');
        Route::any('hr/course/edit/{id}',  [HrCourseController::class, 'edit'])->name('Edit Course');
        Route::any('hr/course/changescormfile/{id}',  [HrCourseController::class, 'changeScormFile'])->name('Change Scorm File');
        Route::any('hr/course/detail/{id}',  [HrCourseController::class, 'detail'])->name('Course Detail');
        Route::any('course/preview/{id}',  [HrCourseController::class, 'preview'])->name('Course Preview');
        Route::any('hr/course/preview/{id}',  [HrCourseController::class, 'preview'])->name('Hr Course Preview');
        Route::any('hr/scormcourse/preview/{id}',  [HrCourseController::class, 'scormPreview'])->name('Scorm Course Preview');
        Route::get('hr/course/playscorm/{cid}/{slug}', [HrCourseController::class, 'takeScormCoursePreview'])->name('Play Scorm');
        Route::any('hr/course/processpayment/{id}',  [HrCourseController::class, 'processPurchase'])->name('Process Payment');
        Route::any('hr/course/buy/cards/{id}',  [HrSettingController::class, 'courseCards'])->name('Course Cards');


        //payment route
        Route::any('hr/course/addcard/{id}',  [PaymentControllers::class, 'hrCourseAddCard']);
        Route::any('hr/course/buy/{cid}/{coid}',  [PaymentControllers::class, 'hrCourseChargeCard']);
        Route::get('hr/payment/addcard',  [PaymentControllers::class, 'hrAddCard']);
        Route::get('hr/payment/chargecard/{id}',  [PaymentControllers::class, 'hrSubscriptionChargeCard']);



        Route::any('hr/course/report/{id}',  [HrReportController::class, 'courseReport'])->name('Course Report');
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
        Route::any('hr/learningpath/addlevel',  [HrCourseController::class, 'addLearningPathLevels']);
        Route::any('hr/learningpath/editlevelslug',  [HrCourseController::class, 'editLearningPathLevelSlug']);
        Route::any('hr/learningpath/courses/{id}',  [HrCourseController::class, 'learningPathCourses']);

        //REPORTS
        Route::any('hr/reports',  [HrReportController::class, 'index'])->name('Reports');
        Route::any('hr/report',  [HrReportController::class, 'index']);
        //COMMUNITY

        Route::any('hr/community/groups',  [CommunityController::class, 'groups'])->name('CommunityGroup');
        Route::post('hr/communitygroup/edit',   [CommunityController::class, 'editGroup'])->name('EditCommunityGroup');



        //SETTINGS
        Route::get('hr/admins',  [HrSettingController::class, 'admins']);
        Route::get('hr/admin/profile',  [HrSettingController::class, 'adminProfile']);
        Route::post('hr/admin/profile',  [HrSettingController::class, 'adminProfileSave']);
        Route::get('hr/admins/add',  [HrSettingController::class, 'adminsAdd']);
        Route::post('hr/admins/add',  [HrSettingController::class, 'adminsSave']);
        Route::put('hr/admins/edit',  [HrSettingController::class, 'adminsEdit']);

        Route::get('hr/access',  [HrAccessController::class, 'index']);
        Route::get('hr/access/updateroute',  [HrAccessController::class, 'routes']);
        Route::get('hr/access/routes/{id}',  [HrAccessController::class, 'accessRoutes']);
        Route::any('hr/access/assignroute/{id}',  [HrAccessController::class, 'assignRoute']);
        Route::post('hr/access/add',  [HrAccessController::class, 'addAccess']);

        Route::get('hr/development',  [HrSettingController::class, 'development'])->name('development');
        Route::post('hr/development',  [HrSettingController::class, 'developmentSave'])->name('developmentSave');
        Route::get('hr/billing',  [HrSettingController::class, 'billing'])->name('billing');
        Route::post('hr/billing/getplan',  [HrSettingController::class, 'getPlanBilling'])->name('getPlanBilling');
        Route::get('hr/billing/cards',  [HrSettingController::class, 'cards'])->name('cards');
        Route::any('hr/emailnotification', [HrSettingController::class, 'emailnotification'])->name('emailnotification');
        Route::any('hr/setting',  [HrSettingController::class, 'setting'])->name('setting');
        Route::any('hr/company/adsetting',  [HrSettingController::class, 'adSetting'])->name('adSetting');
        Route::any('hr/company/open-library',  [HrSettingController::class, 'openLibrary'])->name('openLibrary');
        Route::get('hr/company/profile',  [HrSettingController::class, 'companyProfileView'])->name('companyProfileView');
        Route::post('hr/company/profile',  [HrSettingController::class, 'companyProfileSave'])->name('companyProfileSave')->middleware('check_subscription');
        Route::get('hr/changepassword',  [HrSettingController::class, 'changePasswordView'])->name('changePasswordView');
        Route::post('hr/changepassword',  [HrSettingController::class, 'changePasswordSave'])->name('changePasswordSave')->middleware('check_subscription');
        Route::get('hr/dashboard/customize',  [HrSettingController::class, 'customizeDashboardView'])->name('customizeDashboardView');
        Route::post('hr/dashboard/customize',  [HrSettingController::class, 'customizeDashboardSave'])->name('customizeDashboardSave');
        Route::get('hr/workflow',  [HrCourseController::class, 'hrWorkflow'])->name('hrWorkflow');
        //    Route::post('hr/dashboard/customize',  [HrSettingController::class, 'customizeDashboardSave'])->middleware('check_subscription');
        Route::post('hr/uploadopen-library',  [HrSettingController::class, 'uploadOpenLibrary'])->name('uploadOpenLibrary');
        Route::post('hr/editopen-library',  [HrSettingController::class, 'editOpenLibrary'])->name('editOpenLibrary');
        Route::get('hr/deleteopen-library/{any}', [HrSettingController::class, 'DeleteOpenLibrary'])->name('DeleteOpenLibrary');
        //WEBINAR
        Route::get('hr/webinar', [HrWebinarController::class, 'index'])->name('Webinars');
        Route::get('hr/webinar/invitees/{any}', [HrWebinarController::class, 'invitees'])->name('WebinarInvites');
        Route::get('hr/webinar/registrants/{any}', [HrWebinarController::class, 'registrants'])->name('WebinarRegistrants');

        Route::get('hr/webinar/attendees/{any}', [HrWebinarController::class, 'attendees'])->name('WebinarAttendees');
        Route::get('hr/webinar/delete/{any}', [HrWebinarController::class, 'DeleteWebinar'])->name('DeleteWebinar');

        Route::any('hr/webinar/export/{any}',  [HrWebinarController::class, 'WebinarExport'])->name('ExportWebinar');

        Route::any('hr/getconsent',  [HrWebinarController::class, 'getconsent'])->name('GetConsent');
        Route::post('hr/webinar/add',  [HrWebinarController::class, 'add'])->name('AddWebinar');
        Route::post('hr/webinar/edit',  [HrWebinarController::class, 'edit'])->name('EditWebinar');

        Route::post('hr/webinar/invitees/{any}', [HrWebinarController::class, 'AddInvitees'])->name('AddWebinarInvite');

        
        Route::prefix('hr/trainers')->group(function () {
            Route::get('/', [HrTrainerController::class, 'index'])->name('trainers.index');
            Route::get('/add', [HrTrainerController::class, 'add'])->name('trainers.add');
            Route::post('/', [HrTrainerController::class, 'store'])->name('trainers.store');
            Route::get('/{trainer}', [HrTrainerController::class, 'show'])->name('trainers.show');
            Route::put('/{trainer}', [HrTrainerController::class, 'update'])->name('trainers.update');
            Route::delete('/{trainer}', [HrTrainerController::class, 'destroy'])->name('trainers.destroy');
        });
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

Route::get("hr/batch/{batch_id}", TrackBatchableJobController::class)->name("hr.trackprogress");
