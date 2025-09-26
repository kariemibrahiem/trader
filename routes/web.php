<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\dashboard\Analytics;
use App\Http\Controllers\Admin\layouts\WithoutMenu;
use App\Http\Controllers\Admin\layouts\WithoutNavbar;
use App\Http\Controllers\Admin\layouts\Fluid;
use App\Http\Controllers\Admin\layouts\Container;
use App\Http\Controllers\Admin\layouts\Blank;
use App\Http\Controllers\Admin\pages\AccountSettingsAccount;
use App\Http\Controllers\Admin\pages\AccountSettingsNotifications;
use App\Http\Controllers\Admin\pages\AccountSettingsConnections;
use App\Http\Controllers\Admin\pages\MiscError;
use App\Http\Controllers\Admin\pages\MiscUnderMaintenance;
use App\Http\Controllers\Admin\authentications\LoginBasic;
use App\Http\Controllers\Admin\authentications\RegisterBasic;
use App\Http\Controllers\Admin\authentications\ForgotPasswordBasic;
use App\Http\Controllers\Admin\cards\CardBasic;
use App\Http\Controllers\Admin\user_interface\Accordion;
use App\Http\Controllers\Admin\user_interface\Alerts;
use App\Http\Controllers\Admin\user_interface\Badges;
use App\Http\Controllers\Admin\user_interface\Buttons;
use App\Http\Controllers\Admin\user_interface\Carousel;
use App\Http\Controllers\Admin\user_interface\Collapse;
use App\Http\Controllers\Admin\user_interface\Dropdowns;
use App\Http\Controllers\Admin\user_interface\Footer;
use App\Http\Controllers\Admin\user_interface\ListGroups;
use App\Http\Controllers\Admin\user_interface\Modals;
use App\Http\Controllers\Admin\user_interface\Navbar;
use App\Http\Controllers\Admin\user_interface\Offcanvas;
use App\Http\Controllers\Admin\user_interface\PaginationBreadcrumbs;
use App\Http\Controllers\Admin\user_interface\Progress;
use App\Http\Controllers\Admin\user_interface\Spinners;
use App\Http\Controllers\Admin\user_interface\TabsPills;
use App\Http\Controllers\Admin\user_interface\Toasts;
use App\Http\Controllers\Admin\user_interface\TooltipsPopovers;
use App\Http\Controllers\Admin\user_interface\Typography;
use App\Http\Controllers\Admin\extended_ui\PerfectScrollbar;
use App\Http\Controllers\Admin\extended_ui\TextDivider;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\Admin\icons\Boxicons;
use App\Http\Controllers\Admin\form_elements\BasicInput;
use App\Http\Controllers\Admin\form_elements\InputGroups;
use App\Http\Controllers\Admin\form_layouts\VerticalForm;
use App\Http\Controllers\Admin\form_layouts\HorizontalForm;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\Admin\tables\Basic as TablesBasic;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Main Page Route
Route::group(['prefix' => LaravelLocalization::setLocale()], function(){

Route::group(["middleware" => "auth:admin"], function() {
    Route::get('/', [Analytics::class, 'index'])->name('dashboard-analytics');
    Route::get('change_language/{id}', [SettingController::class, 'changeLanguage'])->name('change_language');
    Route::post('/user/updateColumnSelected', [UserController::class, 'updateColumnSelected'])->name('users.updateColumnSelected');
    Route::resource("users", UserController::class);


    Route::get('/admins/profile', [\App\Http\Controllers\Admin\AdminController::class, 'profile'])->name('admins.profile');
    Route::resource('admins', \App\Http\Controllers\Admin\AdminController::class);
    Route::post('/admins/updateColumnSelected', [\App\Http\Controllers\Admin\AdminController::class, 'updateColumnSelected'])->name('admins.updateColumnSelected');
    Route::post('/admins/destroySelected', [\App\Http\Controllers\Admin\AdminController::class, 'destroySelected'])->name('admins.destroySelected');


    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/updateColumnSelected', [\App\Http\Controllers\Admin\UserController::class, 'updateColumnSelected'])
        ->name('users.updateColumnSelected');
    Route::post('/users/destroySelected', [\App\Http\Controllers\Admin\UserController::class, 'destroySelected'])
        ->name('users.destroySelected');

    Route::resource('teachers', \App\Http\Controllers\Admin\TeacherController::class);
    Route::post('/teachers/updateColumnSelected', [\App\Http\Controllers\Admin\TeacherController::class, 'updateColumnSelected'])
        ->name('teachers.updateColumnSelected');
    Route::post('/teachers/destroySelected', [\App\Http\Controllers\Admin\TeacherController::class, 'destroySelected'])
        ->name('teachers.destroySelected');

    Route::resource('familys', \App\Http\Controllers\Admin\FamilyController::class);
    Route::post('/familys/updateColumnSelected', [\App\Http\Controllers\Admin\FamilyController::class, 'updateColumnSelected'])
        ->name('familys.updateColumnSelected');
    Route::post('/familys/destroySelected', [\App\Http\Controllers\Admin\FamilyController::class, 'destroySelected'])
        ->name('familys.destroySelected');

    Route::resource('countrys', \App\Http\Controllers\Admin\CountryController::class);
    Route::post('/countrys/updateColumnSelected', [\App\Http\Controllers\Admin\CountryController::class, 'updateColumnSelected'])
        ->name('countrys.updateColumnSelected');
    Route::post('/countrys/destroySelected', [\App\Http\Controllers\Admin\CountryController::class, 'destroySelected'])
        ->name('countrys.destroySelected');

    Route::resource('education_systems', \App\Http\Controllers\Admin\EducationSystemController::class);
    Route::post('/education_systems/updateColumnSelected', [\App\Http\Controllers\Admin\EducationSystemController::class, 'updateColumnSelected'])
        ->name('education_systems.updateColumnSelected');
    Route::post('/education_systems/destroySelected', [\App\Http\Controllers\Admin\EducationSystemController::class, 'destroySelected'])
        ->name('education_systems.destroySelected');

    Route::resource('education_levels', \App\Http\Controllers\Admin\EducationLevelController::class);
    Route::post('/education_levels/updateColumnSelected', [\App\Http\Controllers\Admin\EducationLevelController::class, 'updateColumnSelected'])
        ->name('education_levels.updateColumnSelected');
    Route::post('/education_levels/destroySelected', [\App\Http\Controllers\Admin\EducationLevelController::class, 'destroySelected'])
        ->name('education_levels.destroySelected');

    Route::resource('subjects', \App\Http\Controllers\Admin\SubjectController::class);
    Route::post('/subjects/updateColumnSelected', [\App\Http\Controllers\Admin\SubjectController::class, 'updateColumnSelected'])
        ->name('subjects.updateColumnSelected');
    Route::post('/subjects/destroySelected', [\App\Http\Controllers\Admin\SubjectController::class, 'destroySelected'])
        ->name('subjects.destroySelected');

    Route::resource('categorys', \App\Http\Controllers\Admin\CategoryController::class);
    Route::post('/categorys/updateColumnSelected', [\App\Http\Controllers\Admin\CategoryController::class, 'updateColumnSelected'])
        ->name('categorys.updateColumnSelected');
    Route::post('/categorys/destroySelected', [\App\Http\Controllers\Admin\CategoryController::class, 'destroySelected'])
        ->name('categorys.destroySelected');

    Route::resource('sub_categorys', \App\Http\Controllers\Admin\SubCategoryController::class);
    Route::post('/sub_categorys/updateColumnSelected', [\App\Http\Controllers\Admin\SubCategoryController::class, 'updateColumnSelected'])
        ->name('sub_categorys.updateColumnSelected');
    Route::post('/sub_categorys/destroySelected', [\App\Http\Controllers\Admin\SubCategoryController::class, 'destroySelected'])
        ->name('sub_categorys.destroySelected');

    Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);
    Route::post('/courses/updateColumnSelected', [\App\Http\Controllers\Admin\CourseController::class, 'updateColumnSelected'])
        ->name('courses.updateColumnSelected');
    Route::post('/courses/destroySelected', [\App\Http\Controllers\Admin\CourseController::class, 'destroySelected'])
        ->name('courses.destroySelected');

    Route::resource('lessons', \App\Http\Controllers\Admin\LessonController::class);
    Route::post('/lessons/updateColumnSelected', [\App\Http\Controllers\Admin\LessonController::class, 'updateColumnSelected'])
        ->name('lessons.updateColumnSelected');
    Route::post('/lessons/destroySelected', [\App\Http\Controllers\Admin\LessonController::class, 'destroySelected'])
        ->name('lessons.destroySelected');

    Route::resource('quizs', \App\Http\Controllers\Admin\QuizController::class);
    Route::post('/quizs/updateColumnSelected', [\App\Http\Controllers\Admin\QuizController::class, 'updateColumnSelected'])
        ->name('quizs.updateColumnSelected');
    Route::post('/quizs/destroySelected', [\App\Http\Controllers\Admin\QuizController::class, 'destroySelected'])
        ->name('quizs.destroySelected');

    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
    Route::post('/orders/updateColumnSelected', [\App\Http\Controllers\Admin\OrderController::class, 'updateColumnSelected'])
        ->name('orders.updateColumnSelected');
    Route::post('/orders/destroySelected', [\App\Http\Controllers\Admin\OrderController::class, 'destroySelected'])
        ->name('orders.destroySelected');


        // web.php
    Route::get('/admin/transactions/report', [TransactionController::class, 'report'])->name('transactions.report');
    Route::resource('transactions', \App\Http\Controllers\Admin\TransactionController::class);
    Route::post('/transactions/updateColumnSelected', [\App\Http\Controllers\Admin\TransactionController::class, 'updateColumnSelected'])
        ->name('transactions.updateColumnSelected');
    Route::post('/transactions/destroySelected', [\App\Http\Controllers\Admin\TransactionController::class, 'destroySelected'])
        ->name('transactions.destroySelected');

    Route::post('/questions/updateColumnSelected', [\App\Http\Controllers\Admin\QuestionController::class, 'updateColumnSelected'])
        ->name('questions.updateColumnSelected');
    Route::post('/questions/destroySelected', [\App\Http\Controllers\Admin\QuestionController::class, 'destroySelected'])
        ->name('questions.destroySelected');
    Route::resource('questions', \App\Http\Controllers\Admin\QuestionController::class);

    Route::resource('contents', \App\Http\Controllers\Admin\ContentController::class);
    Route::post('/contents/updateColumnSelected', [\App\Http\Controllers\Admin\ContentController::class, 'updateColumnSelected'])
        ->name('contents.updateColumnSelected');
    Route::post('/contents/destroySelected', [\App\Http\Controllers\Admin\ContentController::class, 'destroySelected'])
        ->name('contents.destroySelected');

        
    Route::get('/admin/students/{student}/courses', [StudentController::class, 'getCourses']);
    Route::get('/admin/students/{student}/lessons', [StudentController::class, 'getLesson']);
    Route::resource('students', \App\Http\Controllers\Admin\StudentController::class);
    Route::post('/students/updateColumnSelected', [\App\Http\Controllers\Admin\StudentController::class, 'updateColumnSelected'])
        ->name('students.updateColumnSelected');
    Route::post('/students/destroySelected', [\App\Http\Controllers\Admin\StudentController::class, 'destroySelected'])
        ->name('students.destroySelected');



    Route::resource('course_discounts', \App\Http\Controllers\Admin\CourseDiscountController::class);
    Route::post('/course_discounts/updateColumnSelected', [\App\Http\Controllers\Admin\CourseDiscountController::class, 'updateColumnSelected'])
        ->name('course_discounts.updateColumnSelected');
    Route::post('/course_discounts/destroySelected', [\App\Http\Controllers\Admin\CourseDiscountController::class, 'destroySelected'])
        ->name('course_discounts.destroySelected');




    // routes/web.php
    Route::post('notifications/get-model-instances', [\App\Http\Controllers\Admin\NotificationController::class, 'getModelInstances'])
        ->name('notifications.getModelInstances');
    Route::resource('notifications', \App\Http\Controllers\Admin\NotificationController::class);
    Route::post('/notifications/updateColumnSelected', [\App\Http\Controllers\Admin\NotificationController::class, 'updateColumnSelected'])
        ->name('notifications.updateColumnSelected');
    Route::post('/notifications/destroySelected', [\App\Http\Controllers\Admin\NotificationController::class, 'destroySelected'])
        ->name('notifications.destroySelected');




        

    Route::get('chatss/index', [\App\Http\Controllers\Admin\ChatsController::class , "index"])->name("chatss.index");
    Route::get('chat/show/{id}', [\App\Http\Controllers\Admin\ChatsController::class , "Show"])->name("chat.show");
    
});
Route::post("reset-password", [ForgotPasswordController::class, 'resetPassword'])->name("reset-password");


Route::get("check-otp", [ForgotPasswordController::class, 'showCheckOtp'])->name("show-check-otp");


Route::post("verify-otp", [ForgotPasswordController::class, 'CheckOtp'])->name("verify-otp");

// layout
Route::get('/layouts/without-menu', [WithoutMenu::class, 'index'])->name('layouts-without-menu');
Route::get('/layouts/without-navbar', [WithoutNavbar::class, 'index'])->name('layouts-without-navbar');
Route::get('/layouts/fluid', [Fluid::class, 'index'])->name('layouts-fluid');
Route::get('/layouts/container', [Container::class, 'index'])->name('layouts-container');
Route::get('/layouts/blank', [Blank::class, 'index'])->name('layouts-blank');

// pages
Route::get('/pages/account-settings-account', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
Route::get('/pages/account-settings-notifications', [AccountSettingsNotifications::class, 'index'])->name('pages-account-settings-notifications');
Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])->name('pages-account-settings-connections');
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');
Route::get('/pages/misc-under-maintenance', [MiscUnderMaintenance::class, 'index'])->name('pages-misc-under-maintenance');

// authentication
Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get("admin.logout" , [LoginBasic::class , "logout"])->name("admin.logout");
Route::post('/auth/login', [LoginBasic::class, 'login'])->name('login');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])->name('auth-reset-password-basic');

// cards
Route::get('/cards/basic', [CardBasic::class, 'index'])->name('cards-basic');

// User Interface
Route::get('/ui/accordion', [Accordion::class, 'index'])->name('ui-accordion');
Route::get('/ui/alerts', [Alerts::class, 'index'])->name('ui-alerts');
Route::get('/ui/badges', [Badges::class, 'index'])->name('ui-badges');
Route::get('/ui/buttons', [Buttons::class, 'index'])->name('ui-buttons');
Route::get('/ui/carousel', [Carousel::class, 'index'])->name('ui-carousel');
Route::get('/ui/collapse', [Collapse::class, 'index'])->name('ui-collapse');
Route::get('/ui/dropdowns', [Dropdowns::class, 'index'])->name('ui-dropdowns');
Route::get('/ui/footer', [Footer::class, 'index'])->name('ui-footer');
Route::get('/ui/list-groups', [ListGroups::class, 'index'])->name('ui-list-groups');
Route::get('/ui/modals', [Modals::class, 'index'])->name('ui-modals');
Route::get('/ui/navbar', [Navbar::class, 'index'])->name('ui-navbar');
Route::get('/ui/offcanvas', [Offcanvas::class, 'index'])->name('ui-offcanvas');
Route::get('/ui/pagination-breadcrumbs', [PaginationBreadcrumbs::class, 'index'])->name('ui-pagination-breadcrumbs');
Route::get('/ui/progress', [Progress::class, 'index'])->name('ui-progress');
Route::get('/ui/spinners', [Spinners::class, 'index'])->name('ui-spinners');
Route::get('/ui/tabs-pills', [TabsPills::class, 'index'])->name('ui-tabs-pills');
Route::get('/ui/toasts', [Toasts::class, 'index'])->name('ui-toasts');
Route::get('/ui/tooltips-popovers', [TooltipsPopovers::class, 'index'])->name('ui-tooltips-popovers');
Route::get('/ui/typography', [Typography::class, 'index'])->name('ui-typography');

// extended ui
Route::get('/extended/ui-perfect-scrollbar', [PerfectScrollbar::class, 'index'])->name('extended-ui-perfect-scrollbar');
Route::get('/extended/ui-text-divider', [TextDivider::class, 'index'])->name('extended-ui-text-divider');

// icons
Route::get('/icons/boxicons', [Boxicons::class, 'index'])->name('icons-boxicons');

// form elements
Route::get('/forms/basic-inputs', [BasicInput::class, 'index'])->name('forms-basic-inputs');
Route::get('/forms/input-groups', [InputGroups::class, 'index'])->name('forms-input-groups');

// form layouts
Route::get('/form/layouts-vertical', [VerticalForm::class, 'index'])->name('form-layouts-vertical');
Route::get('/form/layouts-horizontal', [HorizontalForm::class, 'index'])->name('form-layouts-horizontal');

// tables
Route::get('/tables/basic', [TablesBasic::class, 'index'])->name('tables-basic');


});
Route::fallback(function () {
    return view('content.404');
});
