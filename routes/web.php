<?php

use Classiebit\Addchat\Facades\Addchat;
use Illuminate\Support\Facades\Auth;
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

Route::get('/', 'ContentController@index');
Route::get('/home', 'ContentController@index');
Route::get('/partner', 'ContentController@partner');
Route::get('/pricing', 'ContentController@pricing');
Route::get('/about', 'ContentController@about');
Route::get('/team', 'ContentController@team');
Route::get('/become', 'ContentController@become');
Route::get('/terms', 'ContentController@terms');
Route::get('/contact', 'ContentController@contact');
Route::get('/content', 'ContentController@content');
Route::get('/companies', 'ContentController@companies');
Route::get('/corporate', 'ContentController@corporate');
Route::get('/blog', 'ContentController@blog');
Route::get('/blog/{slug}', 'ContentController@blogdetail');



//blog chat
Route::any('postcomment', 'ChatController@postcomment');
Route::any('fetchcomment', 'ChatController@fetchcomment');
Route::any('fetchcomments', 'ChatController@fetchcomment');
Route::any('likecomment/{any}', 'ChatController@likecomment');


Auth::routes();
Route::get('logout', 'Auth\LoginController@logout');
Route::post('resetpassword', 'Auth\ResetPasswordController@reset')->name('resetpassword');
Route::post('password/reset', 'Auth\ResetPasswordController@reset');
Route::any('signup', 'Auth\RegisterController@signup');
Route::any('email/verify/{id}', 'Auth\VerificationController@verify')->name('verification.verify');
Route::get('logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index');

//Route::get('logout', 'Auth\LoginController@logout');
//Route::any('masterlogin', 'Auth\LoginController@masterlogin');
//Route::post('resetpassword', 'Auth\ResetPasswordController@reset')->name('resetpassword');
//Route::post('password/reset', 'Auth\ResetPasswordController@reset');
//Route::any('signup', 'Auth\RegisterController@signup')->name('signup');//ac
//Route::any('onboardlite', 'Auth\RegisterController@onboardlite')->name('onboardlite');
//Route::any('signup/{type}', 'Auth\RegisterController@showRegistrationForm')->name('showsignup');
//Route::any('email/verify/{id}', 'Auth\VerificationController@verify')->name('verification.verify');
//Route::get('refreshcaptcha', 'Auth\RegisterController@refreshCaptcha');



//
//$subdomain = explode('.', request()->getHost());
////echo count($subdomain);exit;
//if(count($subdomain)==3){
//    echo count($subdomain);exit;
//}


Route::any('community/individual', 'CommunityController@individual');
Route::post('savecommunity', 'CommunityController@savecommunity');
Route::post('savepost', 'CommunityController@savepost');
Route::post('likepost', 'CommunityController@likepost');
Route::post('savepostmedia', 'CommunityController@savepostmedia');
Route::post('savereply', 'CommunityController@savereply');
Route::post('saverereply', 'CommunityController@saverereply');
Route::post('sendmessage', 'CommunityController@sendmessage');
Route::post('replymessage', 'CommunityController@replymessage');
Route::post('getmessages', 'CommunityController@getmessages');
Route::post('deleteuser', 'CommunityController@deleteuser');
Route::post('deletechat', 'CommunityController@deletechat');

Addchat::routes();

//Route::get('graphcallback', 'Admin\WebinarController@graphcallback');

