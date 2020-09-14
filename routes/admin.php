<?php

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
    Route::get('/', 'HomeController@index');
    Route::get('dashboard', 'HomeController@index');
    Route::get('home', 'HomeController@index');

    //CMS
    Route::any('clients', 'ContentController@clients');
    Route::any('client/add', 'ContentController@addClient');
    Route::any('whydavton', 'ContentController@whydavton');
    Route::any('whydavton/add', 'ContentController@addWhyDavton');
    Route::any('testimony', 'ContentController@testimony');
    Route::any('testimony/add', 'ContentController@addTestimony');
    Route::any('testimony/edit/{id}', 'ContentController@editTestimony');
    Route::any('team', 'ContentController@team');
    Route::any('team/add', 'ContentController@addTeam');
    Route::any('team/edit/{id}', 'ContentController@editTeam');
    Route::any('blog', 'ContentController@blog');
    Route::any('blog/add', 'ContentController@addBlog');
    Route::any('blog/edit/{id}', 'ContentController@editBlog');
    Route::any('blog/feature/{id}', 'ContentController@featureBlog');

    Route::any('blogvideos/{id}', 'ContentController@blogVideos');
    Route::any('blogvideo/add/{id}', 'ContentController@addBlogVideo');


    //COMPANIES
    Route::any('company', 'CompanyController@index');
    Route::any('company/reports/{id}', 'CompanyController@reports');
    Route::any('company/leaderboard/{id}', 'CompanyController@leaderboard');
    Route::any('company/staff/{id}', 'CompanyController@staff');
    Route::any('company/department/{id}', 'CompanyController@department');
    Route::any('company/courses/{id}', 'CompanyController@courses');

    Route::any('department', 'CompanyController@allDepartments');



    //STAFF
    Route::any('staffs', 'StaffController@index');

    //COURSES
    Route::any('courses', 'CourseController@index');
    Route::any('course/add', 'CourseController@add');
    Route::any('course/library', 'CourseController@library');
    Route::any('course/addcontent/{id}', 'CourseController@addcontent');
    Route::any('course/detail/{id}', 'CourseController@detail');
    Route::any('course/report/{id}', 'CourseController@report');
    Route::any('course/topics/{id}', 'CourseController@topics');
    Route::any('course/quiz/{id}', 'QuizController@index');
    Route::any('course/staff/{id}', 'CourseController@addcontent');
    Route::any('course/edit/{id}', 'CourseController@edit');
    Route::any('course/delete/{id}', 'CourseController@addcontent');



    //CERTFICATES
    Route::any('certificate', 'CertificateController@index');
    Route::any('reports', 'ReportController@index');

    //QUIZZES
    Route::any('quiz', 'QuizController@index');
    Route::any('quiz/add/{id}', 'QuizController@add');


    Route::post('category/course/add', 'CategoryController@addCourse');

    //WEBINAR
    Route::any('webinar', 'WebinarController@index');
    Route::any('getconsent', 'WebinarController@getconsent');
    Route::post('webinar/add', 'WebinarController@add');

    //Manage mails
    Route::any('mails', 'MailController@index');
//    Route::any('banks/edit/{id}', 'MailController@edit');
//
//
//    download records
//    Route::any('export/loans/all', 'DownloadController@allloans');
//    Route::any('export/loans/due', 'DownloadController@dueloans');
//    Route::any('export/loans/approved', 'DownloadController@approvedloans');
//    Route::any('export/loans/paid', 'DownloadController@paidloans');
//    Route::any('export/loans/pending', 'DownloadController@pendingloans');
//    Route::any('export/loans/declined', 'DownloadController@declinedloans');
//    Route::any('export/users', 'DownloadController@users');
//
//
//
//    TRANSACTIONS
//    Route::any('transaction/loan/{id}', 'TransactionController@loan');
//    Route::any('transaction/recovered', 'TransactionController@recovered');
//    Route::any('transaction', 'TransactionController@index');
//
//
//    SETTINGS
//    Route::any('setting', 'SettingController@index')->name('adminsetting');
//    Route::any('emailcontent', 'SettingController@emailcontent');
//    Route::any('emailcontent/add', 'SettingController@addemailcontent');
//    Route::any('emailcontent/edit/{any}', 'SettingController@editemailcontent');
//    Route::any('accounts', 'SettingController@account');
//    Route::any('addaccount', 'SettingController@addaccount');
//    Route::any('editaccount/{any}', 'SettingController@editaccount');
//
//
//    access control
//    Route::any('access', 'AccessController@index');
//    Route::any('access/add', 'AccessController@addAccess');
//    Route::any('access/edit/{id}', 'AccessController@editAccess');
//    Route::any('access/assignroute/{id}', 'AccessController@assignRoute');
//    Route::any('access/routes/{id}', 'AccessController@accessRoutes');
//    Route::any('role/access/{id}', 'AccessController@roleAccess');
//        Route::any('permissions', 'AccessController@permission');
//    Route::any('routes', 'AccessController@routes');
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


//    Route::any('delete/{model}/{id}', 'DeleteController@index')->name('delete');
});


//Route::get('logout', 'Auth\LoginController@logout');
//Route::get('login', 'Auth\LoginController@showLoginForm');
//Route::post('login', 'Auth\LoginController@login');
//Route::post('resetpassword', 'Auth\ResetPasswordController@reset');
//Route::post('password/reset', 'Auth\ResetPasswordController@reset');
//Route::any('signup', 'Auth\RegisterController@signup');
//Route::any('email/verify/{id}', 'Auth\VerificationController@verify');

Route::get('webinarscope', 'WebinarController@index');
Route::get('gettoken', 'WebinarController@gettoken');
Route::get('graphcallback', 'WebinarController@graphcallback');
