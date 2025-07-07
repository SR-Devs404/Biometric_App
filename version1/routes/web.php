<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\crm\CRMController;
use App\Http\Controllers\crm\LegerController;
use App\Http\Controllers\crm\SettingController;
use App\Http\Controllers\user_management\UserManagementController;
use App\Exports\ExpenseExport;
use Maatwebsite\Excel\Facades\Excel;

// Main Page Route
Route::middleware(['auth'])->group(function () {    
Route::get('/dashboard', [Analytics::class, 'index'])->name('dashboard-analytics');
Route::get('/menu-list', [CRMController::class, 'menuList'])->name('menu-list');
Route::post('/menu-creation', [CRMController::class, 'menuCreation'])->name('menu-create');
Route::get('/option-list', [CRMController::class, 'optionList'])->name('option-list');
Route::post('/option-creation', [CRMController::class, 'optionCreation'])->name('option-create');
Route::get('/option-view/{id}', [CRMController::class, 'optionModalView'])->name('option-view');
Route::post('/option-updation', [CRMController::class, 'optionUpation'])->name('option-update');
Route::get('/role-list', [CRMController::class, 'roleList'])->name('role-list');
Route::post('/role-creation', [CRMController::class, 'roleCreation'])->name('role-create');
Route::post('/role-updation', [CRMController::class, 'roleUpdation'])->name('role-update');
Route::post('/role-status-update', [CRMController::class, 'roleStatusUpdate'])->name('role-status-update');
Route::get('/menu-sublist', [CRMController::class, 'subMenuList'])->name('menu-sublist');
Route::post('/sub-menu-creation', [CRMController::class, 'subMenuCreation'])->name('sub-menu-create');
Route::get('/status-list', [CRMController::class, 'statusList'])->name('status-list');
Route::post('/status-update', [CRMController::class, 'statusUpdation'])->name('status-update');
Route::post('/status-creation', [CRMController::class, 'statusCreate'])->name('status-create');
Route::get('/status-category-list', [CRMController::class, 'statusCategoryList'])->name('status-category-list');
Route::post('/status-category-create', [CRMController::class, 'statusCategoryCreation'])->name('status-category-create');
Route::post('/status-category-update', [CRMController::class, 'statusCategoryUpdation'])->name('status-category-update');
//userManagement
Route::get('/manage-employee', [UserManagementController::class, 'userList'])->name('user-list');
Route::post('/employee-creation', [UserManagementController::class, 'userCreation'])->name('user-create');
Route::post('/employee-updation', [UserManagementController::class, 'userUpdation'])->name('user-update');
//HeaderManagement


//clientManagement
Route::get('/manage-client', [UserManagementController::class, 'clientList'])->name('client-list');
Route::get('/client-add', [UserManagementController::class, 'clientAdd'])->name('client-add');
Route::post('/client-creation', [UserManagementController::class, 'clientCreation'])->name('client-create');
Route::post('/client-updation', [UserManagementController::class, 'clientUpdation'])->name('client-update');
Route::post('/bank-add', [UserManagementController::class, 'addBank'])->name('bank-add');
Route::post('/bank-update', [UserManagementController::class, 'updateBank'])->name('bank-update');

//account
Route::get('/account-setings/{id}', [UserManagementController::class, 'accountSettings'])->name('account-settings');
Route::post('/account-update', [UserManagementController::class, 'accountUpdate'])->name('account-update');
Route::post('/profile-update', [UserManagementController::class, 'updateProfile'])->name('profile-update');
Route::get('/bank-details/{id}', [UserManagementController::class, 'bankDetails'])->name('bank-details');
Route::post('/theme', [UserManagementController::class, 'theme'])->name('theme');


Route::get('/export-expense', function () {
    $filters = request()->only(['header','employee','status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new ExpenseExport($filters), 'SR_Expense_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-expense');

//deletion
Route::post('/delete', [UserManagementController::class, 'dataDeletion'])->name('data-delete');


//dashboard
Route::post('/dashboard-data', [Analytics::class, 'dashboardData'])->name('dashboard-data');
Route::post('/service-data', [Analytics::class, 'service'])->name('service-data');
Route::post('/card-data', [Analytics::class, 'cardData'])->name('card-data');

//Leger
Route::get('/expense-list', [LegerController::class, 'expenseList'])->name('expense-list');
Route::post('/expense-creation', [LegerController::class, 'expenseCreation'])->name('expense-create');
Route::post('/expense-updation', [LegerController::class, 'expenseUpdation'])->name('expense-update');
Route::get('/expense-add/{menuID}', [LegerController::class, 'expenseAdd'])->name('expense-add');
Route::post('/expense-bulk', [LegerController::class, 'expenseBulkadd'])->name('expense-create-bulk');
Route::post('/expense-status-update', [LegerController::class, 'expenseStatusUpdation'])->name('expense-status-update');


//Settings
Route::get('/app-settings', [SettingController::class, 'appSettings'])->name('app-settings');
Route::post('/basicInfo-update', [SettingController::class, 'basicInfo'])->name('basicInfo-update');
Route::post('/settings-profile-update', [SettingController::class, 'updateProfile'])->name('settings-profile-update');
Route::post('/prefix-suffix-update', [SettingController::class, 'prefixSuffix'])->name('prefix-suffix-update');
Route::post('/theme-update', [SettingController::class, 'themeUpdate'])->name('theme-update');
Route::post('/live', [SettingController::class, 'live'])->name('live');

});

// authentication
Route::middleware(['guest'])->group(function () {
Route::get('/', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/magic-login', [LoginBasic::class, 'magicLogin'])->name('magic.login');
Route::get('/link-expired', [Analytics::class, 'linkExpired'])->name('link-expired');
Route::post('/auth/login', [LoginBasic::class, 'login'])->name('login');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
Route::post('/auth/register', [RegisterBasic::class, 'register'])->name('register');
Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])->name('auth-reset-password-basic');
Route::post('/auth/send-otp', [ForgotPasswordBasic::class, 'sendOTP'])->name('sendOTP');
Route::get('/auth-otp/{userID}/{otp}', [ForgotPasswordBasic::class, 'authOTP'])->name('auth-otp');
Route::post('/auth/resend-otp', [ForgotPasswordBasic::class, 'resendOTP'])->name('resendOTP');
Route::get('/tab-close', [ForgotPasswordBasic::class, 'tabClose'])->name('tab-close');
Route::post('/verify-otp', [ForgotPasswordBasic::class, 'verifyOTP'])->name('verify-otp');
Route::get('/new-password/{userID}', [ForgotPasswordBasic::class, 'newPassword'])->name('new-password');
Route::post('/change-password', [ForgotPasswordBasic::class, 'changePassword'])->name('change-password');

});

Route::get('logout', [LoginBasic::class, 'logout'])->name('logout');
Route::get('/agree-page', [Analytics::class, 'agreePage'])->name('agree-page');
Route::get('/disagree-page', [Analytics::class, 'disagreePage'])->name('disagree-page');

Route::get('/session-check', function () {
    return response()->json(['active' => auth()->check()]);
})->name('session-check');

