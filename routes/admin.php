<?php

use App\Constants\Menu;
use App\Models\Contact;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\FrontendController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\ExtensionController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\MembershipController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\AllCategoryController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\ManageUsersController;
use App\Http\Controllers\Admin\PageBuilderController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\ClinetReviewController;
use App\Http\Controllers\Admin\CompanyBoardController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ProfessionalController;
use App\Http\Controllers\Admin\PersonalSkillController;
use App\Http\Controllers\Admin\SariCommunityController;
use App\Http\Controllers\Admin\SubmitRequestController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\GeneralSettingController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Developments\DevelopmentController;
use App\Http\Controllers\Admin\Developments\DevelopmentCategoryController;
use App\Http\Controllers\Admin\DoctorCategoryController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\EducationCategoryController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\admin\EventCategoryController;
use App\Http\Controllers\admin\EventController;
use App\Http\Controllers\admin\TrainingCategoryController;
use App\Http\Controllers\admin\TrainingController;
use App\Http\Controllers\Admin\Workshops\WorkshopController;
use Barryvdh\Debugbar\DataCollector\EventCollector;

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'Login']);
Route::get('logout', [LoginController::class, 'logout'])->name('logout');

//     Admin Password Reset
Route::prefix('password')->name('password.')->group(function () {
    Route::get('reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('reset');
    Route::post('reset', [ForgotPasswordController::class, 'sendResetCodeEmail']);
    Route::get('code-verify', [ForgotPasswordController::class, 'codeVerify'])->name('code.verify');
    Route::post('verify-code', [ForgotPasswordController::class, 'verifyCode'])->name('verify.code');
});

Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset.form');
Route::post('password/reset/change', [ResetPasswordController::class, 'reset'])->name('password.change');

Route::middleware('admin')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('profile', [AdminController::class, 'profile'])->name('profile');
    Route::post('profile', [AdminController::class, 'profileUpdate'])->name('profile.update');
    Route::get('password', [AdminController::class, 'password'])->name('password');
    Route::post('password', [AdminController::class, 'passwordUpdate'])->name('password.update');

    //Notification
    Route::get('notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::get('notification/read/{id}', [AdminController::class, 'notificationRead'])->name('notification.read');
    Route::get('notifications/read-all', [AdminController::class, 'readAll'])->name('notifications.readAll');
    Route::get('profile', [AdminController::class, 'profile'])->name('profile');
    Route::post('profile', [AdminController::class, 'profileUpdate'])->name('profile.update');
    Route::get('password', [AdminController::class, 'password'])->name('password');
    Route::post('password', [AdminController::class, 'passwordUpdate'])->name('password.update');

    // Users Manager
    Route::name('users.')->prefix('users')->group(function () {
        Route::get('/', [ManageUsersController::class, 'allUsers'])->name('all');
        Route::get('active', [ManageUsersController::class, 'activeUsers'])->name('active');
        Route::get('banned', [ManageUsersController::class, 'bannedUsers'])->name('banned');
        Route::get('email-verified', [ManageUsersController::class, 'emailVerifiedUsers'])->name('email.verified');
        Route::get('email-unverified', [ManageUsersController::class, 'emailUnverifiedUsers'])->name('email.unverified');
        Route::get('mobile-unverified', [ManageUsersController::class, 'mobileUnverifiedUsers'])->name('mobile.unverified');
        Route::get('detail/{id}', [ManageUsersController::class, 'detail'])->name('detail');
        Route::post('update/{id}', [ManageUsersController::class, 'update'])->name('update');
        Route::get('send-notification/{id}', [ManageUsersController::class, 'showNotificationSingleForm'])->name('notification.single');
        Route::post('send-notification/{id}', [ManageUsersController::class, 'sendNotificationSingle'])->name('notification.single');
        Route::get('login/{id}', [ManageUsersController::class, 'login'])->name('login');
        Route::post('status/{id}', [ManageUsersController::class, 'status'])->name('status');

        Route::get('send-notification', [ManageUsersController::class, 'showNotificationAllForm'])->name('notification.all');
        Route::post('send-notification', [ManageUsersController::class, 'sendNotificationAll'])->name('notification.all.send');
        Route::get('list', [ManageUsersController::class, 'list'])->name('list');
        Route::get('notification-log/{id}', [ManageUsersController::class, 'notificationLog'])->name('notification.log');
        Route::get('user-export-excel', [ManageUsersController::class, 'exportExcel'])->name('export.excel');
    });

    // Admin Support
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [SupportTicketController::class, 'tickets'])->name('index');
        Route::get('pending', [SupportTicketController::class, 'pendingTicket'])->name('pending');
        Route::get('closed', [SupportTicketController::class, 'closedTicket'])->name('closed');
        Route::get('answered', [SupportTicketController::class, 'answeredTicket'])->name('answered');
        Route::get('view/{id}', [SupportTicketController::class, 'ticketReply'])->name('view');
        Route::post('reply/{id}', [SupportTicketController::class, 'replyTicket'])->name('reply');
        Route::post('close/{id}', [SupportTicketController::class, 'closeTicket'])->name('close');
        Route::get('download/{ticket}', [SupportTicketController::class, 'ticketDownload'])->name('download');
        Route::post('delete/{id}', [SupportTicketController::class, 'ticketDelete'])->name('delete');
    });

    // Report
    Route::prefix('report')->name('report.')->group(function () {
        Route::get('login/history', [ReportController::class, 'loginHistory'])->name('login.history');
        Route::get('login/ipHistory/{ip}', [ReportController::class, 'loginIpHistory'])->name('login.ipHistory');
        Route::get('notification/history', [ReportController::class, 'notificationHistory'])->name('notification.history');
        Route::get('email/detail/{id}', [ReportController::class, 'emailDetails'])->name('email.details');
    });
    // Report



    // Subscriber
    Route::prefix('subscriber')->name('subscriber.')->group(function () {
        Route::get('/', [SubscriberController::class, 'index'])->name('index');
        Route::get('send-email', [SubscriberController::class, 'sendEmailForm'])->name('send.email');
        Route::post('remove/{id}', [SubscriberController::class, 'remove'])->name('remove');
        Route::post('send-email', [SubscriberController::class, 'sendEmail'])->name('send.email');
    });

    // General Setting
    Route::get('general-setting', [GeneralSettingController::class, 'index'])->name('setting.index');
    Route::post('general-setting', [GeneralSettingController::class, 'update'])->name('setting.update');

    //configuration
    Route::get('setting/system-configuration', [GeneralSettingController::class, 'systemConfiguration'])->name('setting.system.configuration');
    Route::post('setting/system-configuration', [GeneralSettingController::class, 'systemConfigurationSubmit']);

    // Logo-Icon
    Route::get('setting/logo-icon', [GeneralSettingController::class, 'logoIcon'])->name('setting.logo.icon');
    Route::post('setting/logo-icon', [GeneralSettingController::class, 'logoIconUpdate'])->name('setting.logo.icon');

    //Custom CSS
    Route::get('custom-css', [GeneralSettingController::class, 'customCss'])->name('setting.custom.css');
    Route::post('custom-css', [GeneralSettingController::class, 'customCssSubmit']);

    //Cookie
    Route::get('cookie', [GeneralSettingController::class, 'cookie'])->name('setting.cookie');
    Route::post('cookie', [GeneralSettingController::class, 'cookieSubmit']);

    //maintenance_mode
    Route::get('maintenance-mode', [GeneralSettingController::class, 'maintenanceMode'])->name('maintenance.mode');
    Route::post('maintenance-mode', [GeneralSettingController::class, 'maintenanceModeSubmit']);

    // Plugin
    Route::prefix('extensions')->name('extensions.')->group(function () {
        Route::get('/', [ExtensionController::class, 'index'])->name('index');
        Route::post('update/{id}', [ExtensionController::class, 'update'])->name('update');
        Route::post('status/{id}', [ExtensionController::class, 'status'])->name('status');
    });

    // Language Manager
    Route::prefix('language')->name('language.')->group(function () {
        Route::get('/', [LanguageController::class, 'langManage'])->name('manage');
        Route::post('/', [LanguageController::class, 'langStore'])->name('manage.store');
        Route::post('delete/{id}', [LanguageController::class, 'langDelete'])->name('manage.delete');
        Route::post('update/{id}', [LanguageController::class, 'langUpdate'])->name('manage.update');
        Route::get('edit/{id}', [LanguageController::class, 'langEdit'])->name('key');
        Route::post('import', [LanguageController::class, 'langImport'])->name('import.lang');
        Route::post('store/key/{id}', [LanguageController::class, 'storeLanguageJson'])->name('store.key');
        Route::post('delete/key/{id}', [LanguageController::class, 'deleteLanguageJson'])->name('delete.key');
        Route::post('update/key/{id}', [LanguageController::class, 'updateLanguageJson'])->name('update.key');
        Route::get('get-keys', [LanguageController::class, 'getKeys'])->name('get.key');
    });

    // Frontend
    Route::name('frontend.')->prefix('frontend')->group(function () {
        Route::get('frontend-sections/{key}', [FrontendController::class, 'frontendSections'])->name('sections');
        Route::post('frontend-content/{key}', [FrontendController::class, 'frontendContent'])->name('sections.content');
        Route::get('frontend-element/{key}/{id?}', [FrontendController::class, 'frontendElement'])->name('sections.element');
        Route::post('remove/{id}', [FrontendController::class, 'remove'])->name('remove');

        // Page Builder
        Route::get('manage-pages', [PageBuilderController::class, 'managePages'])->name('manage.pages');
        Route::post('manage-pages', [PageBuilderController::class, 'managePagesSave'])->name('manage.pages.save');
        Route::post('manage-pages/update', [PageBuilderController::class, 'managePagesUpdate'])->name('manage.pages.update');
        Route::post('manage-pages/delete/{id}', [PageBuilderController::class, 'managePagesDelete'])->name('manage.pages.delete');
        Route::get('manage-section/{id}', [PageBuilderController::class, 'manageSection'])->name('manage.section');
        Route::post('manage-section/{id}', [PageBuilderController::class, 'manageSectionUpdate'])->name('manage.section.update');

    });

    Route::get('seo', [FrontendController::class, 'seoEdit'])->name('seo');

    Route::name('frontend.')->prefix('frontend')->group(function () {

        Route::get('templates', [FrontendController::class, 'templates'])->name('templates');
        Route::post('templates', [FrontendController::class, 'templatesActive'])->name('templates.active');
        Route::get('frontend-sections/{key}', [FrontendController::class, 'frontendSections'])->name('sections');
        Route::post('frontend-content/{key}', [FrontendController::class, 'frontendContent'])->name('sections.content');
        Route::get('frontend-element/{key}/{id?}', [FrontendController::class, 'frontendElement'])->name('sections.element');
        Route::post('remove/{id}', [FrontendController::class, 'remove'])->name('remove');

        // Page Builder
        Route::get('manage-pages', [PageBuilderController::class, 'managePages'])->name('manage.pages');
        Route::post('manage-pages', [PageBuilderController::class, 'managePagesSave'])->name('manage.pages.save');
        Route::post('manage-pages/update', [PageBuilderController::class, 'managePagesUpdate'])->name('manage.pages.update');
        Route::post('manage-pages/delete/{id}', [PageBuilderController::class, 'managePagesDelete'])->name('manage.pages.delete');
        Route::get('manage-section/{id}', [PageBuilderController::class, 'manageSection'])->name('manage.section');
        Route::post('manage-section/{id}', [PageBuilderController::class, 'manageSectionUpdate'])->name('manage.section.update');

    });

    //Notification Setting
    Route::name('setting.notification.')->controller('NotificationController')->prefix('notification')->group(function () {
        //Template Setting
        Route::get('global', [NotificationController::class, 'global'])->name('global');
        Route::post('global/update', [NotificationController::class, 'globalUpdate'])->name('global.update');
        Route::get('templates', [NotificationController::class, 'templates'])->name('templates');
        Route::get('template/edit/{id}', [NotificationController::class, 'templateEdit'])->name('template.edit');
        Route::post('template/update/{id}', [NotificationController::class, 'templateUpdate'])->name('template.update');

        //Email Setting
        Route::get('email/setting', [NotificationController::class, 'emailSetting'])->name('email');
        Route::post('email/setting', [NotificationController::class, 'emailSettingUpdate']);
        Route::post('email/test', [NotificationController::class, 'emailTest'])->name('email.test');

        //SMS Setting
        Route::get('sms/setting', [NotificationController::class, 'smsSetting'])->name('sms');
        Route::post('sms/setting', [NotificationController::class, 'smsSettingUpdate']);
        Route::post('sms/test', [NotificationController::class, 'smsTest'])->name('sms.test');
    });



    // country route
    Route::prefix('country')->name('country.')->group(function () {
        Route::get('/', [CountryController::class, 'index'])->name('index');
        Route::post('/store/{id?}', [CountryController::class, 'store'])->name('store');
    });


    // blog route

    Route::group(['prefix' => 'blog-category', 'as' => 'blog.category.'], function () {
        Route::get('/', [BlogCategoryController::class, 'index'])->name('index');
        Route::post('/store/{id?}', [BlogCategoryController::class, 'store'])->name('store');
        Route::post('/status/{id}', [BlogCategoryController::class, 'status'])->name('status');
    });

    Route::group(['prefix' => 'blog', 'as' => 'blog.'], function () {
        Route::get('/', [BlogController::class, 'index'])->name('index');
        Route::get('/create', [BlogController::class, 'create'])->name('create');
        Route::post('/store/{id?}', [BlogController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [BlogController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [BlogController::class, 'status'])->name('status');
    });


    // category route
    Route::group(['prefix' => 'all-category', 'as' => 'all_category.'], function () {
        Route::get('/', [AllCategoryController::class, 'index'])->name('index');
        Route::get('/create', [AllCategoryController::class, 'create'])->name('create');
        Route::post('/store/{id?}', [AllCategoryController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [AllCategoryController::class, 'edit'])->name('edit');
        Route::get('/status/{id}', [AllCategoryController::class, 'status'])->name('status');
    });


    Route::group(['prefix' => 'submit-request', 'as' => 'submitrequest.'], function () {
        Route::get('/', [SubmitRequestController::class, 'index'])->name('index');
        Route::get('/show/{id}', [SubmitRequestController::class, 'show'])->name('show');
        Route::get('/delete/{id}', [SubmitRequestController::class, 'destroy'])->name('destroy');
    });


    Route::group(['prefix' => 'service_categories', 'as' => 'service_categories.'], function () {
        Route::get('/', [ServiceCategoryController::class, 'index'])->name('index');
        Route::get('/create', [ServiceCategoryController::class, 'create'])->name('create');
        Route::post('/store', [ServiceCategoryController::class, 'store'])->name('store');
        Route::post('/update/{id}', [ServiceCategoryController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [ServiceCategoryController::class, 'edit'])->name('edit');
        Route::get('/status/{id}', [ServiceCategoryController::class, 'status'])->name('status');
        Route::get('destory/{id}', [ServiceCategoryController::class, 'destory'])->name('destroy');
    });

    Route::group(['prefix' => 'services', 'as' => 'services.'], function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/store', [ServiceController::class, 'store'])->name('store');
        Route::post('/update/{id}', [ServiceController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [ServiceController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [ServiceController::class, 'status'])->name('status');
        Route::post('destory/{id}', [ServiceController::class, 'destory'])->name('destroy');
    });
    Route::group(['prefix' => 'doctor_category', 'as' => 'doctor_category.'], function () {
        Route::get('/', [DoctorCategoryController::class, 'index'])->name('index');
        Route::get('/create', [DoctorCategoryController::class, 'create'])->name('create');
        Route::post('/store', [DoctorCategoryController::class, 'store'])->name('store');
        Route::post('/update/{id}', [DoctorCategoryController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [DoctorCategoryController::class, 'edit'])->name('edit');
        Route::get('/status/{id}', [DoctorCategoryController::class, 'status'])->name('status');
        Route::post('destory/{id}', [DoctorCategoryController::class, 'destory'])->name('destroy');
    });

    Route::group(['prefix' => 'doctor', 'as' => 'doctor.'], function () {
        Route::get('/', [DoctorController::class, 'index'])->name('index');
        Route::get('/create', [DoctorController::class, 'create'])->name('create');
        Route::post('/store', [DoctorController::class, 'store'])->name('store');
        Route::post('/update/{id}', [DoctorController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [DoctorController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [DoctorController::class, 'status'])->name('status');
        Route::post('destroy/{id}', [DoctorController::class, 'destroy'])->name('destroy');
    });
    Route::group(['prefix' => 'training_category', 'as' => 'training_category.'], function () {
        Route::get('/', [TrainingCategoryController::class, 'index'])->name('index');
        Route::get('/create', [TrainingCategoryController::class, 'create'])->name('create');
        Route::post('/store', [TrainingCategoryController::class, 'store'])->name('store');
        Route::post('/update/{id}', [TrainingCategoryController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [TrainingCategoryController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [TrainingCategoryController::class, 'status'])->name('status');
        Route::post('destory/{id}', [TrainingCategoryController::class, 'destory'])->name('destroy');
    });

    Route::group(['prefix' => 'training', 'as' => 'training.'], function () {
        Route::get('/', [TrainingController::class, 'index'])->name('index');
        Route::get('/create', [TrainingController::class, 'create'])->name('create');
        Route::post('/store', [TrainingController::class, 'store'])->name('store');
        Route::post('/update/{id}', [TrainingController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [TrainingController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [TrainingController::class, 'status'])->name('status');
        Route::post('destroy/{id}', [TrainingController::class, 'destroy'])->name('destroy');
    });
    Route::group(['prefix' => 'event_category', 'as' => 'event_category.'], function () {
        Route::get('/', [EventCategoryController::class, 'index'])->name('index');
        Route::get('/create', [EventCategoryController::class, 'create'])->name('create');
        Route::post('/store', [EventCategoryController::class, 'store'])->name('store');
        Route::post('/update/{id}', [EventCategoryController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [EventCategoryController::class, 'edit'])->name('edit');
        Route::get('/status/{id}', [EventCategoryController::class, 'status'])->name('status');
        Route::post('destory/{id}', [EventCategoryController::class, 'destory'])->name('destroy');
    });

    Route::group(['prefix' => 'event', 'as' => 'event.'], function () {
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/store', [EventController::class, 'store'])->name('store');
        Route::post('/update/{id}', [EventController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [EventController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [EventController::class, 'status'])->name('status');
        Route::post('destroy/{id}', [EventController::class, 'destroy'])->name('destroy');
    });


    Route::group(['prefix' => 'request', 'as' => 'request.'], function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/store', [ServiceController::class, 'store'])->name('store');
        Route::post('/update/{id}', [ServiceController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [ServiceController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [ServiceController::class, 'status'])->name('status');
        Route::post('destory/{id}', [ServiceController::class, 'destory'])->name('destroy');
    });


    Route::group(['prefix' => 'development-categories', 'as' => 'development-categories.'], function () {
        Route::get('/', [DevelopmentCategoryController::class, 'index'])->name('index');
        Route::get('/create', [DevelopmentCategoryController::class, 'create'])->name('create');
        Route::post('/store', [DevelopmentCategoryController::class, 'store'])->name('store');
        Route::post('/update/{id}', [DevelopmentCategoryController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [DevelopmentCategoryController::class, 'edit'])->name('edit');
        Route::get('/status/{id}', [DevelopmentCategoryController::class, 'status'])->name('status');
        Route::post('destroy/{id}', [DevelopmentCategoryController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix' => 'developments', 'as' => 'developments.'], function () {
        Route::get('/', [DevelopmentController::class, 'index'])->name('index');
        Route::get('/create', [DevelopmentController::class, 'create'])->name('create');
        Route::post('/store', [DevelopmentController::class, 'store'])->name('store');
        Route::post('/update/{id}', [DevelopmentController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [DevelopmentController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [DevelopmentController::class, 'status'])->name('status');
        Route::post('destroy/{id}', [DevelopmentController::class, 'destroy'])->name('destroy');
    });


    Route::group(['prefix' => 'workshops', 'as' => 'workshops.'], function () {
        Route::get('/', [WorkshopController::class, 'index'])->name('index');
        Route::get('/create', [WorkshopController::class, 'create'])->name('create');
        Route::post('/store', [WorkshopController::class, 'store'])->name('store');
        Route::post('/update/{id}', [WorkshopController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [WorkshopController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [WorkshopController::class, 'status'])->name('status');
        Route::post('destroy/{id}', [WorkshopController::class, 'destroy'])->name('destroy');
    });


    // education routes

    Route::group(['prefix' => 'education-categories', 'as' => 'education-categories.'], function () {
        Route::get('/', [EducationCategoryController::class, 'index'])->name('index');
        Route::get('/create', [EducationCategoryController::class, 'create'])->name('create');
        Route::post('/store', [EducationCategoryController::class, 'store'])->name('store');
        Route::post('/update/{id}', [EducationCategoryController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [EducationCategoryController::class, 'edit'])->name('edit');
        Route::get('/status/{id}', [EducationCategoryController::class, 'status'])->name('status');
        Route::post('destroy/{id}', [EducationCategoryController::class, 'destroy'])->name('destroy');
    });

    Route::group(['prefix' => 'educations', 'as' => 'educations.'], function () {
        Route::get('/', [EducationController::class, 'index'])->name('index');
        Route::get('/create', [EducationController::class, 'create'])->name('create');
        Route::post('/store', [EducationController::class, 'store'])->name('store');
        Route::post('/update/{id}', [EducationController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [EducationController::class, 'edit'])->name('edit');
        Route::post('/status/{id}', [EducationController::class, 'status'])->name('status');
        Route::post('destroy/{id}', [EducationController::class, 'destroy'])->name('destroy');
    });

});
