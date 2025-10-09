<?php

use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Auth\OIDCAuthController;
use App\Http\Controllers\Auth\ZohoController;
use App\Http\Controllers\CaptchaServiceController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PayController;
use App\Http\Controllers\PaymentControllers;
use App\Http\Controllers\Staff\SfCourseController;
use App\Http\Controllers\WebNotificationController;
use Classiebit\Addchat\Facades\Addchat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Rap2hpoutre\LaravelLogViewer\LogViewerController;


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
Route::get('fcmbupdate', [SfCourseController::class,'markCourseCompleteFCMB']);
Route::get('/', [ContentController::class, 'index']);
Route::get('/home',  [ContentController::class, 'index']);
Route::get('/partner',  [ContentController::class, 'partner']);
Route::get('/pricing',  [ContentController::class, 'pricing']);
Route::get('/about',  [ContentController::class, 'about']);

Route::get('sprout/test', [SfCourseController::class,'Sprout']);
Route::get('course/setcomplete/{id}', [SfCourseController::class,'companyCompleteCourse']);

Route::get('/terms',  [ContentController::class, 'terms']);
Route::any('/contact',  [ContentController::class, 'contact']);
Route::any('/content',  [ContentController::class, 'content']);
Route::get('/companies',  [ContentController::class, 'companies']);
Route::post('/callbackrequest',  [ContentController::class, 'callbackrequest']);
Route::get('/corporate',  [ContentController::class, 'corporate']);
Route::get('/blog',  [ContentController::class, 'blog']);
Route::get('/blog/{slug}',  [ContentController::class, 'blogdetail']);

Route::get('getscore/{slug}/{id}', [SfCourseController::class,'getCourseScore']);


//blog chat
Route::any('postcomment',  [ChatController::class, 'postcomment']);
Route::any('fetchcomment',  [ChatController::class, 'fetchcomment']);
Route::any('fetchcomments',  [ChatController::class, 'fetchcomment']);
Route::any('likecomment/{any}', [ChatController::class, 'likecomment']);
Route::any('deletecomment/{any}', [ChatController::class, 'deletecomment']);


//Auth::routes();
//
//// Password Reset Routes...
//Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm']);
//Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail']);
//Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');



Auth::routes();
// Password Reset Routes...
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm']);
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');

Route::post('resetpassword', [ResetPasswordController::class, 'reset']);
Route::post('password/reset', [ResetPasswordController::class, 'reset']);
Route::any('signup', [RegisterController::class, 'signup']);

Route::get('/login/zoho', [ZohoController::class, 'redirectToZoho'])->name('login.zoho');
Route::get('/login/zoho/callback', [ZohoController::class, 'handleZohoCallback'])->name('login.zoho.callback');




Route::get('logout', [LoginController::class, 'logout']);
Route::post('/captcha-validation', [CaptchaServiceController::class, 'capthcaFormValidate']);
Route::get('/reload-captcha', [CaptchaServiceController::class, 'reloadCaptcha']);
Route::get('email/verify/{id}', [VerificationController::class, 'verify']);
Route::post('onboarding/save', [VerificationController::class, 'verifySave']);


Route::any('community/individual', [CommunityController::class,'individual']);
Route::any('community/post/delete/{id}', [CommunityController::class,'deletePost']);
Route::post('savecommunity', [CommunityController::class,'savecommunity']);
Route::post('savepost', [CommunityController::class,'savepost']);
Route::post('likepost', [CommunityController::class,'likepost']);
Route::post('savepostmedia', [CommunityController::class,'savepostmedia']);
Route::post('savereply', [CommunityController::class,'savereply']);
Route::post('saverereply', [CommunityController::class,'saverereply']);
Route::post('sendmessage', [CommunityController::class,'sendmessage']);
Route::post('replymessage', [CommunityController::class,'replymessage']);
Route::post('getmessages', [CommunityController::class,'getmessages']);
Route::post('deleteuser', [CommunityController::class,'deleteuser'])->middleware('check_subscription');
Route::post('deletechat', [CommunityController::class,'deletechat'])->middleware('check_subscription');

//payment
Route::get('payment/addcard',  [PayController::class, 'addCard']);
Route::get('payment/callback',  [PayController::class, 'callback']);
Route::get('hr/info',  [ContentController::class, 'info']);
Route::get('generatepdf/{id}', [SfCourseController::class,'generatePdfCertificate']);
Route::get('generateforuser/{id}', [SfCourseController::class,'generateCertificateForUser']);
Route::get('certview/{id}', [SfCourseController::class,'certview']);
Route::get('tmscertview/{id}', [SfCourseController::class,'tmscertview']);
// Route::get('certview/{id}', [SfCourseController::class,'certview']);
Route::get('certhrview/{id}', [SfCourseController::class,'certhrview']);


Route::get('/push-notificaiton', [WebNotificationController::class, 'index'])->name('push-notificaiton');
Route::post('/store-token', [WebNotificationController::class, 'storeToken'])->name('store.token');
Route::post('/send-web-notification', [WebNotificationController::class, 'sendWebNotification'])->name('send.web-notification');

Route::get('dev/view', [LogViewerController::class, 'index']);



Route::middleware(['auth'])->group(function () {
    Route::get('dashboard',  [HomeController::class, 'dashboard']);
});


Addchat::routes();

//Route::get('graphcallback', 'Admin\WebinarController@graphcallback');

Route::get('invoice/view/{id}', [TransactionController::class,'invoiceView']);


Route::get('/phpinfo', function () {
    phpinfo(); 
});

Route::get('/davton/oidc/redirect', [OIDCAuthController::class, 'handleOIDCredirect']);

Route::group(['prefix' => 'auth/oidc', 'as' => 'oidc.'], function () {
    // Show login page
    Route::get('/login', [OIDCAuthController::class, 'showLogin'])->name('login');
    
    // Handle OIDC callback
    Route::get('/callback', [OIDCAuthController::class, 'handleOIDCredirect'])->name('callback');
    
    // Handle logout
    Route::post('/logout', [OIDCAuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [OIDCAuthController::class, 'logout'])->name('logout.get');
    
    // Token refresh endpoint (for AJAX calls)
    Route::post('/refresh-token', [OIDCAuthController::class, 'refreshToken'])->name('refresh.token');
});