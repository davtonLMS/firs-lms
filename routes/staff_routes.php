<?php

use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\Hr\HrSettingController;
use App\Http\Controllers\Staff\OpenLibraryController;
use App\Http\Controllers\Staff\SfCourseController;
use App\Http\Controllers\Staff\SfDashboardController;
use App\Http\Controllers\Staff\SfReportController;
use App\Http\Controllers\Staff\SfTrainerController;
use App\Http\Controllers\Staff\SfTrainingCalenderController;
use App\Http\Controllers\Staff\SfWebinarController;
use Illuminate\Support\Facades\Route;


Route::any('postcomment', [ForumController::class,'postcomment']);
Route::any('fetchcomment', [ForumController::class,'fetchcomment']);
Route::any('fetchcomments', [ForumController::class,'fetchcomment']);
Route::any('likecomment/{any}', [ForumController::class,'likecomment']);



Route::post('sf/savequiz', [SfCourseController::class,'saveQuiz']);

//HR ROUTES
Route::middleware(['staff_route','timespent_tracker'])->group(function () {
    Route::get('sf', [SfDashboardController::class,'index']);
    Route::get('sf/dashview', [SfDashboardController::class,'dashview']);
    Route::get('sf/dashboard', [SfDashboardController::class,'index']);
    Route::get('sf/course', [SfCourseController::class,'index']);
    Route::get('sf/courses/inprogress', [SfCourseController::class,'inprogress']);
    Route::get('sf/course/survey/{cid}/{slug}', [SfCourseController::class,'takeSurvey']);
    Route::post('sf/course/survey-submit', [SfCourseController::class,'SubmitSurvey']);
    Route::get('sf/course/playscorm/{cid}/{slug}', [SfCourseController::class,'takeScormCourse']);
    Route::get('sf/course/lp/{cid}/{lpcid}', [SfCourseController::class,'takeLearingPathCourse']);
    Route::get('sf/course/play/{cid}/{slug}', [SfCourseController::class,'takeCourse']);
    Route::get('sf/course/complete/{slug}', [SfCourseController::class,'completeCourse']);
    Route::get('sf/getpdf/{id}', [SfCourseController::class, 'pdfview']);

    Route::post('sf/course/generate-complete-certificate', [SfCourseController::class,'generateCompletedCoursePdfCertAsync'])->withoutMiddleware('timespent_tracker')->name("staff.generateCert");

    Route::post('sf/course/complete', [SfCourseController::class,'completeCourseAuto'])->name('mark_course_completed');
    Route::post('sf/course/save-progress', [SfCourseController::class,'saveCourseProgress'])->name('mark_course_progress');

    //Open library
    Route::get('sf/library', [OpenLibraryController::class,'index']);
    Route::get('sf/library-show/{id}', [OpenLibraryController::class,'showLibrary']);
    Route::post('sf/library/like/{id}', [OpenLibraryController::class, 'like']);

    //traing calender
    Route::get('sf/training', [SfTrainingCalenderController::class,'trainingCalender']);
    Route::get('sf/training/upcoming', [SfTrainingCalenderController::class,'upcomingtraining']);

    Route::prefix('sf/trainers')->group(function () {
        Route::get('/', [SfTrainerController::class, 'index'])->name('trainers.index');
        Route::get('/{trainer}', [SfTrainerController::class, 'show'])->name('trainers.show');
    });

//    Route::get('sf/course/scormcomplete/{slug}', [SfCourseController::class,'completeScormCourse']);
    Route::post('course/rasavequizte/{id}', [SfCourseController::class,'rateCourse']);


    Route::get('sf/quiz/{id}/{cid}/{slug}', [SfCourseController::class,'takeQuiz']);

    Route::get('sf/course/library', [SfCourseController::class,'library']);
    Route::get('sf/course/request/{id}', [SfCourseController::class,'requestCourse']);
    Route::get('sf/course/detail/{slug}', [SfCourseController::class,'detailCourse']);
    Route::get('sf/course/enroll/{id}', [SfCourseController::class,'enrollCourse']);

    //learning path
    Route::get('sf/learningpath/courses/{slug}', [SfCourseController::class,'learningPathCourses']);


    Route::get('sf/report', [SfReportController::class,'index']);
    Route::get('sf/webinar', [SfWebinarController::class,'index']);
    Route::get('webinar/details/{slug}', [SfWebinarController::class,'details']);
    Route::get('webinar/register/{slug}', [SfWebinarController::class,'registerUser']);
    Route::get('sf/community', [CommunityController::class, 'index']);

    Route::get('sf/setting', [SfDashboardController::class,'setting']);
    Route::any('sf/emailnotification', [SfDashboardController::class,'emailnotification']);
    Route::any('sf/profile', [SfDashboardController::class,'profile']);

    Route::get('sf/changepassword',  [HrSettingController::class, 'changePasswordView']);
    Route::post('sf/changepassword',  [HrSettingController::class, 'changePasswordSave']);


});
?>
