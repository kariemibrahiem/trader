<?php

use App\Http\Controllers\Api\CoursesController;
use App\Http\Controllers\Api\MainController;
use App\Http\Controllers\Api\Student\AuthController as StudentAuthController;
use App\Http\Controllers\Api\Teacher\AuthController as TeacherAuthController;
use App\Http\Controllers\Api\Family\AuthController as FamilyAuthController;
use App\Http\Controllers\Api\Teacher\Lessons\ContentsController;
use App\Http\Controllers\Api\Teacher\Lessons\LecturesController;
use App\Http\Controllers\Api\Teacher\Lessons\LessonController;
use App\Http\Controllers\Api\Student\MainController as StudentMainController;
use App\Http\Controllers\Api\Teacher\MainController as TeacherMainController;
use App\Http\Controllers\Api\Family\MainController as FamilyMainController;
use App\Http\Controllers\Api\Teacher\Courses\CoursesController as TeacherCoursesController;
use App\Http\Controllers\Api\Teacher\Courses\ContentsController as TeacherContentsCoursesController;
use App\Http\Controllers\Api\Teacher\Courses\LectureController as TeacherLecturesCoursesController;
use App\Http\Controllers\Api\Teacher\Quizzes\QuestionsController;
use App\Http\Controllers\Api\Teacher\Quizzes\QuizzesController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LessonController as LessonsMainController;

Route::group(["prefix" => "main"], function () {
    Route::get('/countries', [MainController::class, 'countries']);
    Route::get('{country_id}/education-systems', [MainController::class, 'educationsystems']);
    Route::get('{education_system_id}/education-levels', [MainController::class, 'educationlevels']);
    Route::get('{education_level_id}/subjects', [MainController::class, 'subjects']);
    Route::get("/teachers/{teacher_id}/details", [MainController::class, "teacherDetails"]);
    Route::get("/students/{student_id}/details", [MainController::class, "studentDetails"]);
    Route::get("/parents/{parent_id}/details", [MainController::class, "familyDetails"]);
    Route::get("/{teacher_id}/lessons", [MainController::class, "teacherLessons"]);
    Route::get("/search", [MainController::class, "search"])->middleware("auth:sanctum");
});

Route::group(["prefix" => "general"], function () {
    Route::get("/categories", [MainController::class, "categories"]);
    Route::get("/{category_id}/sub-categories", [MainController::class, "subCategories"]);
    Route::get("/{sub_category_id}/courses/", [MainController::class, "courses"]);
});

Route::get("/courses/all", [CoursesController::class, "allCourses"]);

Route::group(["prefix" => "/courses/{course_id}/"], function () {
    Route::get("/details", [CoursesController::class, "courseDetails"]);
    Route::get("/contents", [CoursesController::class, "contents"]);
    Route::get("/{content_id}/lectures", [CoursesController::class, "lectures"])->middleware("auth:sanctum");
});

Route::get("/lessons/all", [LessonsMainController::class, "allLessons"]);

Route::group(["prefix" => "/lessons/{lesson_id}/"], function () {
    Route::get("/details", [LessonsMainController::class, "lessonDetails"]);
    Route::get("/contents", [LessonsMainController::class, "contents"]);
    Route::get("/{content_id}/lectures", [LessonsMainController::class, "lectures"])->middleware("auth:sanctum");
});

Route::post("/verification-email/send", [MainController::class, "sendVerificationCode"])->middleware(["auth:teacher,student,family", "throttleApi:1,1"]);
Route::post("/check-auth", [MainController::class, "checkAuth"]);

Broadcast::routes(["middleware" => "auth:sanctum"]);

Route::group(["prefix" => "student"], function () {

    Route::post('/register', [StudentAuthController::class, 'register']);
    Route::post('/login', [StudentAuthController::class, 'login']);
    Route::post("/forget-password", [StudentAuthController::class, "forgetPassword"])->middleware("throttleApi:1,1");
    Route::post("/reset-password", [StudentAuthController::class, "resetPassword"]);

    Route::middleware('auth:student')->group(function () {
        Route::post("student-token" , [StudentAuthController::class , "userToken"])->name("storestudentToken");
        Route::post("/verification-email/verify", [StudentAuthController::class, "verifyCode"]);
        Route::post('/logout', [StudentAuthController::class, 'logout']);
        Route::group(["middleware" => "hasVerified"], function () {
            Route::post('/update-password', [StudentAuthController::class, 'updatePassword']);
            Route::get('/me', [StudentAuthController::class, "profile"]);
            Route::post("/me", [StudentAuthController::class, "updateProfile"]);
            Route::group(["prefix" => "rating"], function () {
                Route::post("/{teacher_id}/rate", [StudentMainController::class, "rateTeacher"]);
                Route::get("/given-all", [StudentMainController::class, "allGivenRatings"]);
                Route::get("/received-all", [StudentMainController::class, "allReceivedRatings"]);
            });
            Route::group(["prefix" => "payment"], function () {
                Route::post("/intiate", [StudentMainController::class, "intiatePayment"])->middleware("throttleApi:1,1");
                Route::get("/callback", [StudentMainController::class, "callbackPayment"]);
            });
            Route::group(["prefix" => "enrolling"], function () {
                Route::get("/lessons", [StudentMainController::class, "enrollingLessons"]);
                Route::get("/courses", [StudentMainController::class, "enrollingCourses"]);
                Route::post("/lessons/{lesson_id}/enroll", [StudentMainController::class, "enrollLesson"]);
                Route::post("/courses/{course_id}/enroll", [StudentMainController::class, "enrollCourse"]);
            });
        });
    });
});


Route::group(["prefix" => "parent"], function () {

    Route::post('/register', [FamilyAuthController::class, 'register']);
    Route::post('/login', [FamilyAuthController::class, 'login']);
    Route::post("/forget-password", [FamilyAuthController::class, "forgetPassword"])->middleware("throttleApi:1,1");
    Route::post("/reset-password", [FamilyAuthController::class, "resetPassword"]);
    

    Route::middleware('auth:family')->group(function () {
        Route::post("parent-token" , [FamilyAuthController::class , "userToken"])->name("storeparentToken");
        Route::post("/verification-email/verify", [FamilyAuthController::class, "verifyCode"]);
        Route::post('/logout', [FamilyAuthController::class, 'logout']);
        Route::group(["middleware" => "hasVerified"], function () {
            Route::post('/update-password', [FamilyAuthController::class, 'updatePassword']);
            Route::get('/me', [FamilyAuthController::class, "profile"]);
            Route::post("/me", [FamilyAuthController::class, "updateProfile"]);
            Route::group(["prefix" => "ratings"], function () {
                Route::get("/all", [FamilyMainController::class, "allRatings"]);
                Route::post("/{teacher_id}/rate", [FamilyMainController::class, "rateTeacher"]);
                Route::get("/my-students/ratings", [FamilyMainController::class, "studentsRatings"]);
            });
        });
    });
});

Route::group(["prefix" => "teacher"], function () {

    Route::post('/register', [TeacherAuthController::class, 'register']);
    Route::post('/login', [TeacherAuthController::class, 'login']);
    Route::post("/forget-password", [TeacherAuthController::class, "forgetPassword"])->middleware("throttleApi:1,1");
    Route::post("/reset-password", [TeacherAuthController::class, "resetPassword"]);

    Route::middleware('auth:teacher')->group(function () {
        Route::post("teacher-token" , [TeacherAuthController::class , "userToken"])->name("storeTeacherToken");
        Route::post("/verification-email/verify", [TeacherAuthController::class, "verifyCode"]);
        Route::post('/logout', [TeacherAuthController::class, 'logout']);
        Route::group(["middleware" => "hasVerified"], function () {

            Route::post('/update-password', [TeacherAuthController::class, 'updatePassword']);
            Route::get('/me', [TeacherAuthController::class, "profile"]);
            Route::post("/me", [TeacherAuthController::class, "updateProfile"]);

            Route::group(["prefix" => "ratings"], function () {
                Route::post("/{student_id}/rate", [TeacherMainController::class, "rateStudent"]);
                Route::get("/given-all", [TeacherMainController::class, "allGivenRatings"]);
                Route::get("/received-all", [TeacherMainController::class, "allReceivedRatings"]);
            });

            Route::group(["prefix" => "wallet"], function () {
                Route::get("/", [TeacherMainController::class, "myWallet"]);
                Route::get("/payouts", [TeacherMainController::class, "payouts"]);
                Route::post("/payout", [TeacherMainController::class, "createPayout"]);
            });

            Route::group(["prefix" => "lessons", "as" => "api.lessons."], function () {
                Route::apiResource("/", LessonController::class)->parameters(["" => "lesson_id"])->names([]);
                Route::apiResource("/{lesson_id}/contents", ContentsController::class)->names([]);
                Route::apiResource("{lesson_id}/contents/{content_id}/lectures", LecturesController::class)->names([]);
                Route::post("/{lesson_id}/contents/{content_id}/lectures/{id}/video-upload", [LecturesController::class, "uploadVideo"])->middleware("throttleApi:2,1");
            });

            Route::group(["prefix" => "courses", "as" => "api.courses."], function () {
                Route::apiResource("/", TeacherCoursesController::class)->parameter("", "course_id")->names([]);
                Route::apiResource("/{course_id}/contents", TeacherContentsCoursesController::class)->names([]);
                Route::apiResource("/{course_id}/contents/{content_id}/lectures", TeacherLecturesCoursesController::class)->names([]);
                Route::post("/{course_id}/contents/{content_id}/lectures/{id}/video-upload", [TeacherLecturesCoursesController::class, "uploadVideo"])->middleware("throttleApi:2,1");
            });

            Route::group(["prefix" => "quizzes", "as" => "api.quizzes."], function () {
                Route::apiResource("/", QuizzesController::class)->parameter("", "quiz");
                Route::apiResource("/{quiz_id}/questions", QuestionsController::class);
            });

        });
    });
});

require_once __DIR__ . '/chat.php';


// Route::prefix('parentss')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\ParentsApiController::class, 'getData'])->name('parentss.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\ParentsApiController::class, 'getById'])->name('parentss.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\ParentsApiController::class, 'store'])->name('parentss.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\ParentsApiController::class, 'update'])->name('parentss.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\ParentsApiController::class, 'destroy'])->name('parentss.destroy');
// });


// Route::prefix('familys')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\FamilyApiController::class, 'getData'])->name('familys.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\FamilyApiController::class, 'getById'])->name('familys.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\FamilyApiController::class, 'store'])->name('familys.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\FamilyApiController::class, 'update'])->name('familys.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\FamilyApiController::class, 'destroy'])->name('familys.destroy');
// });


// Route::prefix('countrys')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\CountryApiController::class, 'getData'])->name('countrys.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\CountryApiController::class, 'getById'])->name('countrys.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\CountryApiController::class, 'store'])->name('countrys.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\CountryApiController::class, 'update'])->name('countrys.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\CountryApiController::class, 'destroy'])->name('countrys.destroy');
// });


// Route::prefix('education_systems')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\EducationSystemApiController::class, 'getData'])->name('education_systems.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\EducationSystemApiController::class, 'getById'])->name('education_systems.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\EducationSystemApiController::class, 'store'])->name('education_systems.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\EducationSystemApiController::class, 'update'])->name('education_systems.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\EducationSystemApiController::class, 'destroy'])->name('education_systems.destroy');
// });


// Route::prefix('education_levels')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\EducationLevelApiController::class, 'getData'])->name('education_levels.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\EducationLevelApiController::class, 'getById'])->name('education_levels.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\EducationLevelApiController::class, 'store'])->name('education_levels.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\EducationLevelApiController::class, 'update'])->name('education_levels.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\EducationLevelApiController::class, 'destroy'])->name('education_levels.destroy');
// });


// Route::prefix('categorys')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\CategoryApiController::class, 'getData'])->name('categorys.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\CategoryApiController::class, 'getById'])->name('categorys.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\CategoryApiController::class, 'store'])->name('categorys.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\CategoryApiController::class, 'update'])->name('categorys.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\CategoryApiController::class, 'destroy'])->name('categorys.destroy');
// });


// Route::prefix('sub_categorys')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\SubCategoryApiController::class, 'getData'])->name('sub_categorys.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\SubCategoryApiController::class, 'getById'])->name('sub_categorys.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\SubCategoryApiController::class, 'store'])->name('sub_categorys.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\SubCategoryApiController::class, 'update'])->name('sub_categorys.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\SubCategoryApiController::class, 'destroy'])->name('sub_categorys.destroy');
// });


// Route::prefix('quizs')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\QuizApiController::class, 'getData'])->name('quizs.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\QuizApiController::class, 'getById'])->name('quizs.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\QuizApiController::class, 'store'])->name('quizs.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\QuizApiController::class, 'update'])->name('quizs.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\QuizApiController::class, 'destroy'])->name('quizs.destroy');
// });


// Route::prefix('orders')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\OrderApiController::class, 'getData'])->name('orders.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\OrderApiController::class, 'getById'])->name('orders.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\OrderApiController::class, 'store'])->name('orders.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\OrderApiController::class, 'update'])->name('orders.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\OrderApiController::class, 'destroy'])->name('orders.destroy');
// });


// Route::prefix('transactions')->group(function () {
//     Route::get('get-data', [\App\Http\Controllers\Api\V1\TransactionApiController::class, 'getData'])->name('transactions.index');
//     Route::get('/{id}', [\App\Http\Controllers\Api\V1\TransactionApiController::class, 'getById'])->name('transactions.show');
//     Route::post('/', [\App\Http\Controllers\Api\V1\TransactionApiController::class, 'store'])->name('transactions.store');
//     Route::put('/{id}', [\App\Http\Controllers\Api\V1\TransactionApiController::class, 'update'])->name('transactions.update');
//     Route::delete('/{id}', [\App\Http\Controllers\Api\V1\TransactionApiController::class, 'destroy'])->name('transactions.destroy');
// });
