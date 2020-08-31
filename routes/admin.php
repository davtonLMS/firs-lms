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
//    Route::get('admin/users', 'UserController@index');
//    Route::get('users', 'UserController@index');
//    Route::get('admins', 'UserController@admins');
//    Route::get('user/download', 'DownloadController@users');
//    Route::get('user', 'UserController@index');
//    Route::get('user/feature/{any}', 'UserController@feature');
//
//    Route::any('user/add', 'UserController@add');
//    Route::any('user/upload', 'UserController@upload');
//    Route::any('user/addbankstatement/{id}', 'UserController@addBankStatement');
//    Route::any('downloadbankstatement/{id}', 'UserController@downloadbankstatement');
//    Route::any('user/edit/{any}', 'UserController@edit');
//    Route::any('user/details/{any}', 'UserController@details');
//    Route::any('user/status/{any}', 'UserController@status');
//    Route::any('user/bvnvalidate/{id}', 'UserController@bvnvalidate');
//    Route::any('profile', 'UserController@profile');
//
//    CHAT
//    Route::any('chats', 'ChatController@index');
//    Route::any('chat/user/{id}', 'ChatController@user');
//    Route::any('chat/send/{id}', 'ChatController@send');
//
//
//
//    LOANS
//    Route::any('loan', 'LoansController@index');
//    Route::any('loan/process/{id}', 'LoansController@process');
//    Route::any('loan/details/{id}', 'LoansController@details');
//    Route::any('loan/downloadstatement/{id}', 'LoansController@downloadstatement');
//    Route::any('loan/getcredit/report/{id}', 'LoansController@getCreditReport');
//    Route::any('loan/recover/{id}', 'LoansController@recover');
//    Route::any('loan/disburse/{id}', 'LoansController@disburse');
//    Route::any('loan/users', 'UserController@loanCustomers');
//    Route::any('loan/user/{id}', 'LoansController@user');
//    Route::any('investment/users', 'UserController@investmentCustomers');
//    Route::any('interests', 'InterestController@index');
//    Route::any('interest/activate/{id}', 'InterestController@activate');
//    Route::any('interest/setforuser/{id}', 'InterestController@setforuser');
//    Route::any('interest/activateforuser/{id}', 'InterestController@activateforuser');
//    Route::any('interest/user/{id}', 'InterestController@user');
//    Route::any('interest/add', 'InterestController@add');
//
//    Route::any('amounts', 'InterestController@amounts');
//    Route::any('amount/activate/{id}', 'InterestController@activateamount');
//    Route::any('amount/setforuser/{id}', 'InterestController@setamountforuser');
//    Route::any('amount/activateforuser/{id}', 'InterestController@activateamountforuser');
//    Route::any('amount/user/{id}', 'InterestController@useramount');
//    Route::any('amount/add', 'InterestController@addamount');
//
//    Route::any('charge/pendingloans','ChargeController@chargeDueLoans');
//    Route::any('charge/partlypaidloans','ChargeController@chargePartlyPaidLoans');
//
//    Route::any('loan/decline/{id}', 'LoansController@decline');
//    Route::any('deleteloan/{id}','LoansController@deleteloan');
//    Route::any('loan/{status}', 'LoansController@status');
//    Route::any('loan/status/dueloans', 'LoansController@dueloans');
//    Route::any('loan/status/declined', 'LoansController@declinedloans');
//    Route::any('loan/status/pending', 'LoansController@pending');
//    Route::any('loan/status/paidloans', 'LoansController@paidloans');
//    Route::any('loan/status/approved', 'LoansController@approvedloan');
//    Route::any('loanfilter', 'LoansController@filter');
//
//
//    investment
//    Route::any('investment', 'InvestmentController@index');
//    Route::any('investment/packages', 'InvestmentController@packages');
//    Route::any('investment/addpackage', 'InvestmentController@addpackage');
//    Route::any('package/investments/{id}', 'InvestmentController@investmentPackages');
//    Route::any('investment/editpackage/{id}', 'InvestmentController@editpackage');
//    Route::any('investment/transfer/{id}', 'InvestmentController@transfer');
//    Route::any('investmentfilter', 'InvestmentController@filter');
//
//    Route::any('disburse/verifyotp/{reference}', 'LoansController@verifyotp');
//
//
//    banks
//    Route::any('banks', 'BankController@index');
//    Route::any('banks/edit/{id}', 'BankController@edit');
//
//
//    manage mails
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
