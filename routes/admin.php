<?php

use App\Http\Controllers\Admin\AdminAccessController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\CommunityController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\LearningGroupController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\WebinarController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Hr\HrCourseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



//Route::middleware(['auth'])->group(function () {
Route::middleware(['auth','role'])->group(function () {
    Route::get('/', [HomeController::class,'index']);
    Route::get('dashboard',  [HomeController::class,'index']);
    Route::get('home',  [HomeController::class,'index']);

    //CMS
    Route::any('clients',  [ContentController::class,'clients']);
    Route::any('client/add', [ContentController::class,'addClient']);
    Route::any('client/edit/{id}', [ContentController::class,'editClient']);
    Route::any('whydavton', [ContentController::class,'whydavton']);
    Route::any('whydavton/add', [ContentController::class,'addWhyDavton']);
    Route::any('whydavton/edit/{id}', [ContentController::class,'editWhyDavton']);
    Route::any('testimony', [ContentController::class,'testimony']);
    Route::any('testimony/add', [ContentController::class,'addTestimony']);
    Route::any('testimony/edit/{id}', [ContentController::class,'editTestimony']);
    Route::any('cmsteam', [ContentController::class,'team']);
    Route::any('team/add', [ContentController::class,'addTeam']);
    Route::any('team/edit/{id}', [ContentController::class,'editTeam']);
    Route::any('blog', [ContentController::class,'blog']);
    Route::any('blog/add', [ContentController::class,'addBlog']);
    Route::any('blog/edit/{id}', [ContentController::class,'editBlog']);
    Route::any('blog/feature/{id}', [ContentController::class,'featureBlog']);

    Route::any('blogvideos/{id}', [ContentController::class,'blogVideos']);
    Route::any('blogvideo/add/{id}', [ContentController::class,'addBlogVideo']);


    //COMPANIES
    Route::any('company',  [CompanyController::class,'index']);

    Route::post('company/edit',  [CompanyController::class,'edit']);

    Route::any('company/leaderboard/{id}', [CompanyController::class,'leaderboard']);
    Route::any('company/setpayment/{id}', [CompanyController::class,'setManualPayment']);
    Route::any('company/staff/{id}', [CompanyController::class,'staff']);
    Route::any('company/addstaff/{id}', [CompanyController::class,'addStaff']);
    Route::any('company/uploadstaff/{id}', [CompanyController::class, 'uploadStaffs']);
    Route::any('company/department/{id}', [CompanyController::class,'department']);
    Route::post('editdepartment', [CompanyController::class,'editDepartment']);
    Route::any('company/courses/{id}', [CompanyController::class,'courses']);
    Route::any('company/disable/{id}', [CompanyController::class,'disableCompany']);
    Route::any('company/enable/{id}', [CompanyController::class,'enableCompany']);

    Route::any('department', [CompanyController::class,'allDepartments']);
    Route::any('department/staffs/{id}', [CompanyController::class,'departmentStaffs']);



    //STAFF
    Route::any('staffs', [StaffController::class,'index']);

    Route::any('staff/disable/{id}', [StaffController::class,'disableStaff']);
    Route::any('staff/enable/{id}', [StaffController::class,'enableStaff']);
    Route::post('staff/edit', [StaffController::class,'editStaff']);


    Route::post('assignstafftocourse',  [CompanyController::class, 'assignStaffCourseRaw']);
    Route::post('assignstafftogroup',  [CompanyController::class, 'assignStaffGroupRaw']);



    //learning group
    Route::post('learninggroup/add', [LearningGroupController::class,'addLearningGroup']);
    Route::post('learninggroup/edit', [LearningGroupController::class,'editLearningGroup']);
    Route::get('group/disable/{id}', [LearningGroupController::class, 'disableGroup']);
    Route::get('group/enable/{id}', [LearningGroupController::class, 'enableGroup']);

    Route::any('group/staff/{id}',  [LearningGroupController::class, 'groupStaff']);
    Route::post('assigncoursegroup',  [LearningGroupController::class, 'assignCourseToGroupRaw']);



    //COURSES
    Route::any('courses', [CourseController::class,'index']);
    Route::any('course/add', [CourseController::class,'add']);
    Route::get('course/addscorm', [CourseController::class,'addScormView']);
    Route::post('course/addscorm', [CourseController::class,'addScorm']);
    Route::any('course/changescormfile/{id}',  [CourseController::class, 'changeScormFile']);
    Route::any('course/library', [CourseController::class,'library']);
    Route::get('course/addcontent/{id}', [CourseController::class,'addcontent']);
    Route::get('course/modules/{id}', [CourseController::class,'modules']);
    Route::post('course/addmodule/{id}', [CourseController::class,'addModule']);
    Route::post('course/editmodule', [CourseController::class,'editModule']);
    Route::any('course/modules/topics/{id}', [CourseController::class,'topics']);
    Route::any('topic/resources/{id}', [CourseController::class,'resources']);
    Route::any('topic/setprimary/{id}',  [CourseController::class, 'setPrimary']);
    Route::post('course/savetopic/{id}', [CourseController::class, 'saveTopic']);
    Route::post('course/topic/edit', [CourseController::class, 'editTopic']);
    Route::post('course/savecontent/{id}', [CourseController::class, 'saveContent']);
    Route::any('course/detail/{id}', [CourseController::class,'detail']);
    Route::any('course/preview/{id}',  [CourseController::class, 'preview']);
    Route::any('scormcourse/preview/{slug}',  [CourseController::class, 'scormPreview']);

    Route::any('course/topics/{id}', [CourseController::class,'topics']);
    Route::any('course/quiz/{id}', [QuizController::class,'index']);

    Route::any('course/staff/{id}', [CourseController::class,'courseStaff']);
    Route::any('course/edit/{id}', [CourseController::class,'edit']);
    Route::any('course/delete/{id}', [CourseController::class,'delete']);
    Route::any('company/delete/{id}', [\App\Http\Controllers\DeleteController::class,'company']);
    Route::post('company/delete-multi', [\App\Http\Controllers\DeleteController::class,'companydel']);
    Route::post('course/addcategory',  [CourseController::class, 'addCategory']);
    Route::post('course/editcategory',  [CourseController::class, 'editCategory']);

    //LEARNING PATH
    Route::post('learningpath/add',   [CourseController::class, 'addLearningPath']);
    Route::post('learningpath/edit',   [CourseController::class, 'editLearningPath']);
    Route::get('learningpath/staff/{id}',   [CourseController::class, 'learningPathStaff']);
    Route::post('learningpath/assignstaff/{id}',   [CourseController::class, 'assignStaffToLearningPath']);
    Route::any('learningpath/setup/{id}', [CourseController::class, 'setupLearningPath']);
    Route::any('learningpath/levels/{id}',  [CourseController::class, 'learningPathLevels']);
    Route::any('learningpath/courses/{id}',  [CourseController::class, 'learningPathCourses']);




    //CERTFICATES
    Route::any('certificate', [CertificateController::class,'index']);


    //REPORTS
    Route::any('reports', [ReportController::class,'index']);
    Route::any('course/report/{id}', [ReportController::class,'course']);
    Route::any('company/reports/{id}', [ReportController::class,'company']);
    Route::any('staff/report/{id}', [ReportController::class,'staff']);
    Route::any('group/report/{id}', [ReportController::class, 'group'] );

    //SURVEY REPORT
    Route::any('survey-response', [ReportController::class,'SurveyResponse']);
    //EXPORTS
    Route::any('export/company',  [ExportController::class,'company']);
    Route::any('export/leaderboard/{id}',  [ExportController::class,'leaderboard']);
    Route::any('export/companycourse/{id}',  [ExportController::class,'companyCourse']);
    Route::any('export/company/department/{id}',  [ExportController::class,'companyDepartment']);
    Route::any('export/staff',  [ExportController::class,'staff']);
    Route::any('export/departmentstaff/{id}',  [ExportController::class,'departmentStaff']);
    Route::any('export/courses',  [ExportController::class,'courses']);
    Route::any('export/survey_response',  [ExportController::class,'survey_response']);
    Route::any('export/certificate',  [ExportController::class,'certificates']);
    Route::any('export/community',  [ExportController::class,'community']);
    Route::any('export/webinar',  [ExportController::class,'webinar']);
    Route::any('export/webinarattendees/{id}',  [ExportController::class,'WebinarExport']);


    //QUIZZES
    Route::any('quiz', [QuizController::class,'index']);
    Route::any('quiz/add/{id}', [QuizController::class,'add']);
    Route::any('quiz/edit/{id}', [QuizController::class,'edit']);
    Route::any('quiz/questions/{id}',  [QuizController::class, 'questions']);
    Route::any('question/edit/{id}',  [QuizController::class, 'editQuestion']);
    Route::get('addquiz/{id}',  [QuizController::class, 'addQuiz']);
    Route::post('addquiz/{id}',  [QuizController::class, 'saveQuiz']);

    Route::get('addquiz/batch/{id}',  [QuizController::class, 'addBatchQuiz']);
    Route::post('addquiz/batch/{id}',  [QuizController::class, 'uploadBatchQuiz']);


    Route::post('category/course/add', [CategoryController::class,'addCourse']);

    //WEBINAR
    Route::get('webinar', [WebinarController::class,'index']);
    Route::get('webinar/registrants/{any}', [WebinarController::class,'registrants']);
    Route::get('webinar/getregistrants/{any}', [WebinarController::class,'getRegistrants']);

    Route::get('webinar/attendees/{any}', [WebinarController::class,'attendees']);
    Route::get('webinar/getattendees/{any}', [WebinarController::class,'getAttendees']);

    Route::any('getconsent',  [WebinarController::class,'getconsent']);
    Route::post('webinar/add',  [WebinarController::class,'add']);
    Route::post('webinar/edit',  [WebinarController::class,'edit']);


    //SETTINGS
    Route::get('admins',  [SettingController::class, 'admins']);
    Route::get('admin/profile',  [SettingController::class, 'adminProfile']);
    Route::post('admin/profile',  [SettingController::class, 'adminProfileSave']);
    Route::get('admins/add',  [SettingController::class, 'adminsAdd']);
    Route::post('admins/add',  [SettingController::class, 'adminsSave']);

    //access control
    Route::any('access', [AdminAccessController::class,'index']);
    Route::any('access/add',  [AdminAccessController::class,'addAccess']);
    Route::any('access/edit/{id}',  [AdminAccessController::class,'editAccess']);
    Route::any('access/assignroute/{id}',  [AdminAccessController::class,'assignRoute']);
    Route::any('access/routes/{id}',  [AdminAccessController::class,'accessRoutes']);
    Route::any('role/access/{id}', [AdminAccessController::class,'roleAccess']);



    Route::any('community',                 [CommunityController::class,'index']);
    Route::any('community/images/{id}',     [CommunityController::class,'images']);
    Route::any('community/replies/{id}',    [CommunityController::class,'replies']);
    Route::any('community/setzip/{id}',     [CommunityController::class,'setzip']);
    Route::any('forum/addgroup',            [CommunityController::class,'addgroup']);
    Route::any('forum/addtopic',            [CommunityController::class,'addtopic']);
    Route::any('forum/editgroup/{any}',     [CommunityController::class,'editgroup']);
    Route::any('forum/edittopic/{any}',     [CommunityController::class,'edittopic']);

//        Route::any('permissions', 'AccessController@permission');
    Route::any('routes', [AdminAccessController::class,'routes']);
//    Route::any('permission/assign/{id}', 'AccessController@assign');
//    Route::any('permission/edit/{id}', 'AccessController@editpermission');
//    Route::any('roles', 'AccessController@role');
//    Route::any('addrole', 'AccessController@addrole');
//    Route::any('role/assignperm/{id}', 'AccessController@assignperm');

//    Route::any('permission/roles/{id}', 'AccessController@rolepermission');
//    Route::any('auditlog', 'AccessController@auditlog');
//    Route::any('auditlog/{model}', 'AccessController@auditlogItems');
//    Route::any('auditlog/details/{id}', 'AccessController@auditlogDetails');



//

    Route::get('audits', [AdminAccessController::class,'auditlog']);


//    Route::any('delete/{model}/{id}', 'DeleteController@index')->name('delete');

    //BILLING,SUBSCRIPTION AND TRANSACTIONS
    Route::get('transaction', [TransactionController::class,'index']);
    Route::get('invoice', [TransactionController::class,'invoice']);

});

//Route::post('password/reset', [ResetPasswordController::class, 'reset']);

Route::get('webinarscope',   [WebinarController::class,'index']);
Route::get('gettoken',   [WebinarController::class,'gettoken']);
Route::get('webinar/callback',   [WebinarController::class,'callback']);
Route::get('graphcallback',  [WebinarController::class,'graphcallback']);
Route::get('gethrs', [WebinarController::class,'gethrs']);

//Route::get('invoice/view/{id}', [TransactionController::class,'invoiceView']);
//Route::get('downloadpdf', [TransactionController::class,'downloadPdf']);
