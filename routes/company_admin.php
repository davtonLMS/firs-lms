<?php

use App\Http\Controllers\CompanyAdmin\CategoryController;
use App\Http\Controllers\CompanyAdmin\CertificateController;
use App\Http\Controllers\CompanyAdmin\CompanyController;
use App\Http\Controllers\CompanyAdmin\CourseController;
use App\Http\Controllers\CompanyAdmin\ExportController;
use App\Http\Controllers\CompanyAdmin\HomeController;
use App\Http\Controllers\CompanyAdmin\LearningGroupController;
use App\Http\Controllers\CompanyAdmin\QuizController;
use App\Http\Controllers\CompanyAdmin\ReportController;
use App\Http\Controllers\CompanyAdmin\StaffController;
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
Route::middleware(['auth','company_admin_role'])->group(function () {
    Route::get('/', [HomeController::class,'index']);
    Route::get('dashboard',  [HomeController::class,'index']);
    Route::get('home',  [HomeController::class,'index']);

    //COMPANIES
    Route::any('company',  [CompanyController::class,'index']);
    Route::any('company/leaderboard/{id}', [CompanyController::class,'leaderboard']);
    Route::any('company/staff/{id}', [CompanyController::class,'staff']);
    Route::any('company/department/{id}', [CompanyController::class,'department']);
    Route::any('company/courses/{id}', [CompanyController::class,'courses']);
    Route::any('department', [CompanyController::class,'allDepartments']);
    Route::any('department/staffs/{id}', [CompanyController::class,'departmentStaffs']);
    Route::any('staffs', [StaffController::class,'index']);
    Route::any('group/staff/{id}',  [LearningGroupController::class, 'groupStaff']);


    Route::any('courses', [CourseController::class,'index']);
    Route::any('course/library', [CourseController::class,'library']);
    Route::get('course/modules/{id}', [CourseController::class,'modules']);
    Route::any('course/modules/topics/{id}', [CourseController::class,'topics']);
    Route::any('topic/resources/{id}', [CourseController::class,'resources']);
    Route::any('course/detail/{id}', [CourseController::class,'detail']);
    Route::any('course/preview/{id}',  [CourseController::class, 'preview']);
    Route::any('scormcourse/preview/{slug}',  [CourseController::class, 'scormPreview']);
    Route::any('course/topics/{id}', [CourseController::class,'topics']);
    Route::any('course/quiz/{id}', [QuizController::class,'index']);
    Route::any('course/staff/{id}', [CourseController::class,'courseStaff']);

    Route::get('learningpath/staff/{id}',   [CourseController::class, 'learningPathStaff']);
    Route::any('learningpath/levels/{id}',  [CourseController::class, 'learningPathLevels']);
    Route::any('learningpath/courses/{id}',  [CourseController::class, 'learningPathCourses']);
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

    //QUIZZES
    Route::any('quiz', [QuizController::class,'index']);



    //COURSES

//    Route::any('course/add', [CourseController::class,'add']);
//    Route::get('course/addscorm', [CourseController::class,'addScormView']);
//    Route::post('course/addscorm', [CourseController::class,'addScorm']);
//    Route::get('course/addcontent/{id}', [CourseController::class,'addcontent']);
//    Route::post('course/addmodule/{id}', [CourseController::class,'addModule']);
//    Route::post('course/editmodule', [CourseController::class,'editModule']);
//    Route::any('topic/setprimary/{id}',  [CourseController::class, 'setPrimary']);
//    Route::post('course/savetopic/{id}', [CourseController::class, 'saveTopic']);
//    Route::post('course/topic/edit', [CourseController::class, 'editTopic']);
//    Route::post('course/savecontent/{id}', [CourseController::class, 'saveContent']);
//    Route::any('course/edit/{id}', [CourseController::class,'edit']);
//    Route::any('course/delete/{id}', [CourseController::class,'delete']);
//    Route::post('course/addcategory',  [CourseController::class, 'addCategory']);
//    Route::post('course/editcategory',  [CourseController::class, 'editCategory']);
//    Route::post('learningpath/add',   [CourseController::class, 'addLearningPath']);
//    Route::post('learningpath/edit',   [CourseController::class, 'editLearningPath']);

//    Route::post('learningpath/assignstaff/{id}',   [CourseController::class, 'assignStaffToLearningPath']);
//    Route::any('learningpath/setup/{id}', [CourseController::class, 'setupLearningPath']);

//    Route::any('quiz/add/{id}', [QuizController::class,'add']);
//    Route::any('quiz/edit/{id}', [QuizController::class,'edit']);
//    Route::any('quiz/questions/{id}',  [QuizController::class, 'questions']);
//    Route::any('question/edit/{id}',  [QuizController::class, 'editQuestion']);
//    Route::get('addquiz/{id}',  [QuizController::class, 'addQuiz']);
//    Route::post('addquiz/{id}',  [QuizController::class, 'saveQuiz']);
//    Route::get('addquiz/batch/{id}',  [QuizController::class, 'addBatchQuiz']);
//    Route::post('addquiz/batch/{id}',  [QuizController::class, 'uploadBatchQuiz']);
//    Route::post('category/course/add', [CategoryController::class,'addCourse']);



    //SETTINGS
//    Route::get('admins',  [SettingController::class, 'admins']);
//    Route::get('admin/profile',  [SettingController::class, 'adminProfile']);
//    Route::post('admin/profile',  [SettingController::class, 'adminProfileSave']);
//    Route::get('admins/add',  [SettingController::class, 'adminsAdd']);
//    Route::post('admins/add',  [SettingController::class, 'adminsSave']);

});

