<?php

// Facades
use Illuminate\Support\Facades\{Auth,Route};

// Shared Restful Controllers
use App\Http\Controllers\All\{
    ProfileController,
    TmpImageUploadController
};

// Admin Restful Controllers
use App\Http\Controllers\Admin\{
    DashboardController,
    ActivityLogController,
    CategoryController,
    LocationController,
    PatientController,
    PlantationController,
    SettingsController,
    SpecieController,
    UserController
};

// Auth Restful Controller
use App\Http\Controllers\Auth\{
    AuthController
};
use App\Http\Controllers\Main\PagesController;
// User Restful Controllers
use App\Http\Controllers\User\{
    DashboardController as UserDashboardController,
    PlantationController as UserPlantationController,
    PlantController as UserPlantController
};


// Guest
Route::group(['as' => 'main.'],function() {

     Route::controller(PagesController::class)->group(function () {
        Route::get('/', 'home')->name('pages.home');
        Route::post('/contact-us', 'contact_us')->name('pages.contact_us.post');
        Route::get('/about', 'about')->name('pages.about');
        Route::get('/faq', 'faq')->name('pages.faq');
    });

});


// Admin 
Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin', 'as' => 'admin.'],function() {
    Route::get('dashboard', DashboardController::class)->name('dashboard.index');
    Route::resource('users', UserController::class);

    /** Start Plantation Management */
        Route::resource('categories', CategoryController::class);
        Route::resource('species', SpecieController::class)->parameters(['species' => 'specie']);
        Route::resource('locations', LocationController::class);
        Route::resource('plantations', PlantationController::class);
    /** End Plantation Management */


    // Route::resource('patients', PatientController::class);
    //Route::get('role', RoleController::class)->name('role.index');
    Route::get('activity_logs', ActivityLogController::class)->name('activity_logs.index');

    Route::resource('settings', SettingsController::class);

});


// User
Route::group(['middleware' => ['auth'], 'prefix' => 'user', 'as' => 'user.'],function() {
    Route::resource('plantations', UserPlantationController::class)->only('index', 'show');
});

Route::group(['middleware' => ['auth'], 'prefix' => 'user', 'as' => 'user.'],function() {
    Route::resource('plants', UserPlantController::class)->only('index', 'show');
});


// Auth
Route::group(['middleware' => ['auth']],function() {
    Route::delete('tmp_upload/revert', [TmpImageUploadController::class, 'revert']);     // TMP FILE UPLOAD
    Route::resource('tmp_upload', TmpImageUploadController::class);
    Route::resource('profile', ProfileController::class)->parameter('profile', 'user');;
});


// Custom Authentication
Route::group(['as' => 'auth.'], function () {

    // Auth Routes
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'attemptLogin')->name('attempt_login');
        Route::get('/register', 'register')->name('register');
        Route::post('/register', 'attemptRegister')->name('attempt_register');
        Route::post('/logout', 'logout')->name('logout');

        // email verification

        Route::get('/email/verify/{token}', 'emailVerification')->name('email_verification');
    });
});


Auth::routes(['login' => false, 'register' => false, 'logout' => false]);