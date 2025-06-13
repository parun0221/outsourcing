<?php

use App\Http\Controllers\WeeklyReportController;
use App\Http\Controllers\DashboardUserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('index');
});




// Route::post('/register', [\App\Http\Controllers\RegisterController::class,'store']);

use App\Http\Controllers\USerController;
use Illuminate\Support\Facades\App;
use Mews\Captcha\Facades\Captcha;

use App\Http\Controllers\WilayahController;

Route::get('/provinces', [WilayahController::class, 'getProvinces']);
Route::get('/regencies/{provinceId}', [WilayahController::class, 'getRegencies']);


Route::get('/login', [UserController::class,'lohgin'])->name('lohgin')->middleware('guest');
Route::post('/login', [UserController::class, 'login'])->name('login');

Route::get('/register', [UserController::class,'register']);
Route::post('/register', [UserController::class,'registrasi']);

// Verifikasi Email
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/logout'); // ganti sesuai kebutuhan
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Link verifikasi telah dikirim!');
    })->middleware('throttle:6,1')->name('verification.send');
});


Route::get('/refresh-captcha', function () {
    return response()->json(['captcha' => Captcha::img()]);
});
Route::get('/logout', [UserController::class,'logout']);
Route::post('/user/newpassword', [UserController::class, 'newpassword'])->name('user.newpassword');


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
    Route::post('/user/reset/{id}', [UserController::class, 'resetPassword'])->name('dashboard-customer-reset');
    Route::post('/user/block/{id}', [UserController::class, 'block']);
    Route::delete('/user/{id}', [UserController::class, 'destroy']);
    // Route::resource('/dashboard-user', DashboardUserController::class);
    Route::resource('/admin-customer', \App\Http\Controllers\CustomerController::class);
    Route::resource('/admin-employee', \App\Http\Controllers\EmployeeController::class);

    Route::get('/profile', [UserController::class, 'profileshow'])->name('profile');
    Route::put('/profile/update/{id}', [UserController::class, 'profileupdate'])->name('profile.update');
    Route::put('/profile/updateinfo/{id}', [UserController::class, 'updateinfo'])->name('profile.updateInfo');
    Route::put('/profile/{id}/update-preference', [UserController::class, 'updatePreference'])->name('profile.updatePreference');
    Route::put('/profile/updateCustomer/{id}', [UserController::class, 'profilecustomerupdate'])->name('customer.update');

    Route::resource('/admin-skill', \App\Http\Controllers\SkillController::class);

    Route::resource('admin-position', \App\Http\Controllers\PositionController::class);

    Route::post('/admin/skills/store', [\App\Http\Controllers\SkillController::class, 'store'])->name('admin.skills.store');

    Route::get('/customer-request', [\App\Http\Controllers\CustomerRequestController::class, 'index'])->name('customer-employee.index');
    Route::post('/customer-makerequest', [\App\Http\Controllers\CustomerRequestController::class, 'store'])->name('customer-makerequest');
    Route::get('/customer-recomendation/{requestId}', [\App\Http\Controllers\CustomerRequestController::class, 'recomendation'])->name('recomendation.show');
    Route::get('/filter', [\App\Http\Controllers\CustomerRequestController::class, 'filter'])->name('filter');

    Route::get('/customer-employee/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'show'])->name('customer-employee.show');

    Route::get('/customer-employee-admin/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'showAdmin'])->name('customer-employee-admin.show');

    Route::post('/favorite/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'addFavorite'])->name('favorite.add');
    Route::delete('/favorite/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'removeFavorite'])->name('favorite.remove');
    
    Route::get('/favorite-employee', [\App\Http\Controllers\CustomerEmployeeController::class, 'showFavorites'])->name('favorite-employee.show');
    Route::get('/favorites/filter', [\App\Http\Controllers\CustomerEmployeeController::class, 'filterFavorites'])->name('favorites.filter');
    Route::get('/show-employee', [\App\Http\Controllers\CustomerEmployeeController::class, 'showEmployee'])->name('employee.show');
    Route::post('/recruit-employee', [\App\Http\Controllers\CustomerEmployeeController::class, 'recruitTalent'])->name('employee.recruit');


    Route::get('/config-employee/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'configEmployee'])->name('employee.config');
    Route::get('/config-employee/absensi/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'configAbsensi'])->name('config.absensi');
    Route::get('/config-employee/report/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'configReport'])->name('config.report');
    Route::get('/config-employee/evaluation/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'configEvaluation'])->name('config.evaluation');
    Route::get('/config-employee/leave/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'configLeave'])->name('config.leave');
    Route::get('/evaluation-open/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'openEvaluation'])->name('evaluation.open');
    Route::get('/evaluation-get/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'getEvaluation'])->name('evaluation.get');
    Route::put('/evaluation-put/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'updateEvaluation'])->name('evaluation.update');

    Route::get('/evaluation-print/{id}', [\App\Http\Controllers\CustomerEmployeeController::class, 'printWord'])->name('evaluation.print');


    Route::get('/employee/complete-profile', [\App\Http\Controllers\EmployeeController::class, 'completeProfile'])->name('employee.complete-profile');
    Route::post('/employee/save-profile', [\App\Http\Controllers\EmployeeController::class, 'saveCompleteProfile'])->name('talent.complete-profile');
    Route::post('/employee/save-info', [\App\Http\Controllers\EmployeeController::class, 'saveInfo'])->name('employee.cv.store');
    Route::post('/employee/complete-skill', [\App\Http\Controllers\EmployeeController::class, 'saveSkill'])->name('employee.skill.store');
    Route::post('/employee/complete-preference', [\App\Http\Controllers\EmployeeController::class, 'savePreference'])->name('employee-preference.store');

    Route::get('/attendance', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/create-today', [\App\Http\Controllers\AttendanceController::class, 'createToday'])->name('attendance.createToday');
    Route::post('/attendance/check-in/{id}', [\App\Http\Controllers\AttendanceController::class, 'checkIn'])->name('attendance.checkIn');
    Route::post('/attendance/check-out/{id}', [\App\Http\Controllers\AttendanceController::class, 'checkOut'])->name('attendance.checkOut');

    Route::post('/attendance-leave', [\App\Http\Controllers\AttendanceController::class, 'leaverequest'])->name('attendance.leave-request');
    Route::post('/leave-requests/{id}/verify', [\App\Http\Controllers\AttendanceController::class, 'verify']);


    

    Route::resource('weekly-reports', WeeklyReportController::class);
    Route::post('/weekly/{id}/verifikasi', [WeeklyReportController::class, 'verifikasi']);

});