<?php

use App\Exports\AttendanceDailyExport;
use App\Exports\AttendanceMonthlyExport;
use App\Exports\AttendanceYearlyExport;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\crm\CRMController;
use App\Http\Controllers\crm\SettingController;
use App\Http\Controllers\user_management\UserManagementController;
use App\Exports\ExpenseExport;
use App\Http\Controllers\biometric\BioMetricWebController;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DepartmentExport;
use App\Http\Controllers\biometric\PayRollController;
use App\Http\Controllers\biometric\OutsideAttendanceController;
use App\Models\Attendance;
use App\Models\PayRoll;
use App\Helpers\Notify;
use App\Exports\UserExport;
use App\Exports\EmployeeExport;
use App\Exports\PayRollItemsExport;
use App\Exports\SupportingStaffPayslipExport;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\HikvisionController;
use App\Http\Controllers\HikvisionTestController;
use App\Http\Controllers\biometric\EmployeeBulkUploadController;
use App\Http\Controllers\biometric\CommonAttendanceController;
use App\Http\Controllers\biometric\SalarySettingController;
use App\Http\Controllers\DeleteController;
use Illuminate\Http\Request;

// Main Page Route
Route::middleware(['auth'])->group(function () {
//dashbord        
Route::get('/dashboard', [Analytics::class, 'index'])->name('dashboard-analytics');

//option
Route::get('/option-list', [CRMController::class, 'optionList'])->name('option-list');
Route::post('/option-creation', [CRMController::class, 'optionCreation'])->name('option-create');
Route::get('/option-view/{id}', [CRMController::class, 'optionModalView'])->name('option-view');
Route::post('/option-updation', [CRMController::class, 'optionUpation'])->name('option-update');

//role
Route::get('/role-list', [CRMController::class, 'roleList'])->name('role-list');
Route::post('/role-creation', [CRMController::class, 'roleCreation'])->name('role-create');
Route::post('/role-updation', [CRMController::class, 'roleUpdation'])->name('role-update');
Route::post('/role-status-update', [CRMController::class, 'roleStatusUpdate'])->name('role-status-update');

//status
Route::get('/status-list', [CRMController::class, 'statusList'])->name('status-list');
Route::post('/status-update', [CRMController::class, 'statusUpdation'])->name('status-update');
Route::post('/status-creation', [CRMController::class, 'statusCreate'])->name('status-create');
Route::get('/status-category-list', [CRMController::class, 'statusCategoryList'])->name('status-category-list');
Route::post('/status-category-create', [CRMController::class, 'statusCategoryCreation'])->name('status-category-create');
Route::post('/status-category-update', [CRMController::class, 'statusCategoryUpdation'])->name('status-category-update');

//Menu
Route::get('/menu-list', [CRMController::class, 'menuList'])->name('menu-list');
Route::get('/menu-sublist', [CRMController::class, 'subMenuList'])->name('menu-sublist');
Route::post('/menu-creation', [CRMController::class, 'menuCreation'])->name('menu-create');
Route::post('/sub-menu-creation', [CRMController::class, 'subMenuCreation'])->name('sub-menu-create');
Route::post('menu-update', [CRMController::class, 'menuUpdate'])->name('menu-update');
Route::post('sub-menu-update', [CRMController::class, 'subMenuUpdate'])->name('sub-menu-update');
Route::post('menu-update-order', [CRMController::class, 'menuOrderUpdate'])->name('menu-update-order');
Route::post('sub-menu-update-order', [CRMController::class, 'subMenuOrderUpdate'])->name('sub-menu-update-order');
Route::post('/menu-status-update', [CRMController::class, 'menuStatusUpdate'])->name('menu-status-update');

//BioMetric Config
//Device
Route::get('/config-device', [CRMController::class, 'deviceList'])->name('config-device');
Route::post('device-create', [CRMController::class, 'deviceCreate'])->name('device-create');
Route::post('/device-update', [CRMController::class, 'deviceUpdate'])->name('device-update');
Route::post('/device-status-update', [CRMController::class, 'deviceStatusUpdate'])->name('device-status-update');

//Email Configuration
Route::get('/emailconfiguration', [CRMController::class, 'emailConfigurationList'])->name('emailconfiguration');
Route::post('email-create', [CRMController::class, 'emailCreate'])->name('email-create');
Route::post('email-update', [CRMController::class, 'emailUpdate'])->name('email-update');
Route::post('/email-status-update', [CRMController::class, 'emailStatusUpdate'])->name('email-status-update');

//group
Route::get('/config-group', [CRMController::class, 'groupList'])->name('config-group');
Route::post('group-create', [CRMController::class, 'groupCreate'])->name('group-create');
Route::post('/group-update', [CRMController::class, 'groupUpdate'])->name('group-update');
Route::post('/group-status-update', [CRMController::class, 'groupStatusUpdate'])->name('group-status-update');

//shift
Route::get('/config-shift', [CRMController::class, 'shiftList'])->name('config-shift');
Route::post('shift-create', [CRMController::class, 'shiftCreate'])->name('shift-create');
Route::post('/shift-update', [CRMController::class, 'shiftUpdate'])->name('shift-update');
Route::post('/shift-status-update', [CRMController::class, 'shiftStatusUpdate'])->name('shift-status-update');

//department
Route::get('/config-department', [CRMController::class, 'departmentList'])->name('config-department');
Route::post('/department-creation', [CRMController::class, 'departmentCreation'])->name('department-create');
Route::post('/department-updation', [CRMController::class, 'departmentUpdation'])->name('department-update');
Route::post('/department-status-update', [CRMController::class, 'departmentStatusUpdate'])->name('department-status-update');


//leaveManagement
Route::get('/leave-management', [CRMController::class, 'leaveList'])->name('leave-management');
Route::post('/leave-create', [CRMController::class, 'leaveCreate'])->name('leave-create');
Route::post('/leave-update', [CRMController::class, 'leaveUpdate'])->name('leave-update');
Route::get('/leave-events/{id}', [CRMController::class, 'getLeaveEvents'])->name('leave-events');
Route::post('/leave-delete', [CRMController::class, 'leaveDelete'])->name('leave-delete');


//biometric-web
//punch
Route::get('/punchList', [BioMetricWebController::class, 'punchList'])->name('punchList');
Route::get('/device/test/{id}',[BioMetricWebController::class,'checkConnection'])->name('device/test');
Route::get('/device/employee-sync/{id}', [BioMetricWebController::class, 'employeeSync'])->name('device/employee-sync');
//employee
Route::get('/employee', [BioMetricWebController::class, 'employeeList'])->name('employee');
Route::post('/employee-status-update', [BioMetricWebController::class, 'employeeStatusUpdate'])->name('employee-status-update');
Route::post('/employee-details-update', [BioMetricWebController::class, 'employeeDetailsUpdate'])->name('employee-details-update');
Route::post('/employee-pay-update', [BioMetricWebController::class, 'employeePayUpdate'])->name('employee-pay-update');
Route::post('/employee-bank-update', [BioMetricWebController::class, 'employeeBankUpdate'])->name('employee-bank-update');
Route::post('/employee-ot-update', [BioMetricWebController::class, 'employeeOtUpdate'])->name('employee-ot-update');
Route::post('/employee-login-update', [BioMetricWebController::class, 'employeeLoginUpdate'])->name('employee-login-update');

//attendance
Route::get('/attendance', [BioMetricWebController::class, 'attendanceList'])->name('attendance');
Route::post('/attendance-status-update', [BioMetricWebController::class, 'attendanceStatusUpdate'])->name('attendance-status-update');
Route::post('/attendance-update', [BioMetricWebController::class, 'attendanceUpdate'])->name('attendance-update');
Route::post('/attendance-note-update', [BioMetricWebController::class, 'attendanceNoteUpdate'])->name('attendance-note-update');

//leave request
Route::get('/request-leave', [BioMetricWebController::class, 'leaveRequestListAdmin'])->name('request-leave');
Route::post('/request-leave-create-employee', [BioMetricWebController::class, 'leaveRequestEmployeeCreate'])->name('request-leave-create-employee');
Route::post('/request-leave-update-employee', [BioMetricWebController::class, 'leaveRequestEmployeeUpdate'])->name('request-leave-update-employee');
Route::post('/request-leave-status-update', [BioMetricWebController::class, 'leaveRequestStatusUpdate'])->name('request-leave-status-update');
Route::get(
    '/get-employee-leave-balance/{employee}',
    [BioMetricWebController::class, 'getEmployeeLeaveBalance']
)->name('get-employee-leave-balance');

//over time request
Route::get('/request-overtime', [BioMetricWebController::class, 'otRequestList'])->name('request-overtime');
Route::post('/request-ot-create', [BioMetricWebController::class, 'otRequestCreate'])->name('request-ot-create');
Route::post('/request-ot-update', [BioMetricWebController::class, 'otRequestUpdate'])->name('request-ot-update');
Route::post('/request-ot-status-update', [BioMetricWebController::class, 'otStatusUpdate'])->name('request-ot-status-update');
Route::get('/employee-ot-balance',[BioMetricWebController::class, 'getEmployeeOTBalance'])->name('employee-ot-balance');

//payroll
Route::get('/pay-roll', [PayRollController::class, 'payRollList'])->name('pay-roll');
Route::post('/pay-roll-create', [PayRollController::class, 'payRollCreation'])->name('pay-roll-create');
Route::post('/pay-roll-note-update', [PayRollController::class, 'payRollNoteUpdate'])->name('pay-roll-note-update');
Route::get('/payroll-items/{id}', [PayrollController::class, 'payrollItemList'])->name('payroll-items');
Route::post('/pay-roll-item-update', [PayRollController::class, 'payRollItemUpdate'])->name('pay-roll-item-update');
Route::post('/pay-roll-item-note-update', [PayRollController::class, 'payRollItemNoteUpdate'])->name('pay-roll-item-note-update');
Route::post('/pay-roll-regenerate', [PayRollController::class, 'regenerate'])->name('pay-roll-regenerate');
Route::get('/salary-info', [PayRollController::class, 'salaryInfoList'])->name('salary-info');

//userManagement
Route::get('/manage-employee', [UserManagementController::class, 'userList'])->name('user-list');
Route::post('/employee-creation', [UserManagementController::class, 'userCreation'])->name('user-create');
Route::post('/employee-updation', [UserManagementController::class, 'userUpdation'])->name('user-update');
Route::post('/user-status-update', [UserManagementController::class, 'userStatusUpdate'])->name('user-status-update');
Route::post('/user-change-password', [UserManagementController::class, 'changePassword'])->name('user-change-password');
Route::post('/user-privilege-update', [UserManagementController::class, 'userPrivilegeUpdate'])->name('user-privilege-update');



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


Route::get('/export-daily-attendance', function () {
    $filters = request()->only(['device_id','shift_id','group_id','role_id','department_id','status_id','user_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new AttendanceDailyExport($filters), 'Attendance_Daily_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-daily-attendance');

Route::get('/export-monthly-attendance', function () {
    $filters = request()->only(['device_id','shift_id','group_id','role_id','department_id','status_id','user_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new AttendanceMonthlyExport($filters), 'Attendance_Monthly_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-monthly-attendance');

Route::get('/export-yearly-attendance', function () {
    $filters = request()->only(['device_id','shift_id','group_id','role_id','department_id','status_id','user_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new AttendanceYearlyExport($filters), 'Attendance_Yearly_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-yearly-attendance');



Route::get('/export-department-list', function () {
    $filters = request()->only(['filter_date_range','search']); 
    return Excel::download(new DepartmentExport($filters), 'department_List.xlsx');
})->name('export-department-list');



//deletion
Route::post('/delete', [DeleteController::class, 'dataDeletion'])->name('data-delete');


//dashboard
Route::post('/dashboard-data', [Analytics::class, 'dashboardData'])->name('dashboard-data');
Route::post('/service-data', [Analytics::class, 'service'])->name('service-data');
Route::post('/card-data', [Analytics::class, 'cardData'])->name('card-data');


//Settings
Route::get('/app-settings', [SettingController::class, 'appSettings'])->name('app-settings');
Route::post('/basicInfo-update', [SettingController::class, 'basicInfo'])->name('basicInfo-update');
Route::post('/settings-profile-update', [SettingController::class, 'updateProfile'])->name('settings-profile-update');
Route::post('/theme-update', [SettingController::class, 'themeUpdate'])->name('theme-update');
Route::post('/live', [SettingController::class, 'live'])->name('live');
Route::post('/apiInfo-update', [SettingController::class, 'apiInfo'])->name('apiInfo-update');

//api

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

Route::post('/admin/upload-help', function (Request $request) {
    $request->validate([
        'help_pdf' => 'required|mimes:pdf|max:5120',
    ]);

    $destination = public_path('help/Application_Help_Illustrated_Final.pdf');
    if (file_exists($destination)) {
        unlink($destination);
    }

    $request->file('help_pdf')->move(public_path('help'), 'Application_Help_Illustrated_Final.pdf');

    return back()->with('success', 'Help document uploaded successfully!');
})->name('help.upload');

Route::get('/help', function () {
    $file = public_path('help/Application_Help_Illustrated_Final.pdf');
    if (file_exists($file)) {
        return response()->file($file);
    }
    return abort(404, 'Help document not found.');
});



});

Route::get('logout', [LoginBasic::class, 'logout'])->name('logout');
Route::get('/agree-page', [Analytics::class, 'agreePage'])->name('agree-page');
Route::get('/disagree-page', [Analytics::class, 'disagreePage'])->name('disagree-page');

Route::get('/session-check', function () {
    return response()->json(['active' => auth()->check()]);
})->name('session-check');

//Notify
// routes/web.php
Route::get('/notification-count', function () {
    return response()->json(['count' => Notify::getCount()]);
})->name('notification-count');

Route::get('/notifications/popup', function () {
    return response()->json(Notify::getPopUp());
})->name('notifications.popup');

// routes/web.php
Route::get('/system-messages', function (Request $request) {
    $page = $request->query('page', 1);
    $perPage = $request->query('per_page', 50);

    $data = Notify::getSystemMsg($page, $perPage);

    return response()->json($data);
})->name('system.messages');

Route::get('/inbox-messages', function (Request $request) {
    $page = $request->query('page', 1);
    $perPage = $request->query('per_page', 50);

    $data = Notify::getInboxMsg($page, $perPage);

    return response()->json($data);
})->name('inbox.messages');

Route::get('/sent-messages', function (Request $request) {
    $page = $request->query('page', 1);
    $perPage = $request->query('per_page', 50);

    $data = Notify::getSentMsg($page, $perPage);

    return response()->json($data);
})->name('sent.messages');

Route::post('/notify/read', function (Request $request) {
    $request->validate([
        'id' => 'required|integer',
        'tab' => 'required|string'
    ]);

    $success = Notify::read($request->id, $request->tab);

    return response()->json(['success' => $success]);
})->name('notify.read');

Route::post('/mark-all-read', function (Request $request) {
    $request->validate([
        'tab' => 'required|string'
    ]);

    $success = Notify::markRead($request->tab);

    return response()->json(['success' => $success]);
})->name('mark-all-read');

Route::post('/clear-all', function (Request $request) {
    $request->validate([
        'tab' => 'required|string'
    ]);

    $success = Notify::clearAll($request->tab);

    return response()->json(['success' => $success]);
})->name('clear-all');

Route::post('/send-group', function (Request $request) {
    $request->validate([
        'user_ids' => 'required|string',
        'status' => 'required|integer',
        'subject' => 'required|string',
        'message' => 'required|string',
    ]);

    $success = Notify::group( explode(',', $request->input('user_ids')), $request->subject, $request->message, $request->status);

    return response()->json(['success' => $success]);
})->name('send-group');



Route::post('/notify/systemDelete', function (Request $request) {
    $request->validate([
        'id' => 'required|integer',
        'tab' => 'required|string'
    ]);

    $success = Notify::delete($request->id, $request->tab);

    return response()->json(['success' => $success]);
})->name('notify-system-delete');

//profile 
Route::get('/my-profile', [UserManagementController::class, 'myProfile'])->name('my-profile');
Route::get('/profile-settings', [UserManagementController::class, 'profileSettings'])->name('profile-settings');
Route::post('/profile-settings-update', [UserManagementController::class, 'profileSettingsUpdate'])->name('profile-settings-update');

// pages
Route::get('/pages/account-settings-account', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
Route::get('/pages/account-settings-notifications', [AccountSettingsNotifications::class, 'index'])->name('pages-account-settings-notifications');
Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])->name('pages-account-settings-connections');



Route::get('/outsideAttendance', [OutsideAttendanceController::class, 'outsideAttendanceList'])->name('outsideAttendance');
Route::post('/store', [OutsideAttendanceController::class, 'store'])->name('store');
 
 Route::post('/verify', [
            OutsideAttendanceController::class,
            'verify'
        ])->name('verify');
 Route::post('/status-update', [
            OutsideAttendanceController::class,
            'statusUpdate'
        ])->name('status-update');
       
        Route::get('/export-user', function () {
    $filters = request()->only(['user_role','status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new UserExport($filters), 'User_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-user');
Route::get('/export-employee', function () {
    $filters = request()->only(['user_role','device_id','shift_id','group_id','department_id','status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new EmployeeExport($filters), 'Employee_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-employee');


// Single unified route entry points targeting the tokenized layout parameters
Route::get('/attendance/outside/{token}', [OutsideAttendanceController::class, 'outpunch'])->name('outside-attendance.show');
Route::post('/attendance/outside/{token}', [OutsideAttendanceController::class, 'submitPunch'])->name('outside-attendance.store');


Route::get('/employees/bulk-upload/sample', [EmployeeBulkUploadController::class, 'downloadSample']) ->name('employees.bulk-upload.sample');

Route::post('/employees/bulk-upload', [EmployeeBulkUploadController::class, 'upload']) ->name('employees.bulk-upload.submit');
Route::get('/common-attendance', [CommonAttendanceController::class, 'index'])->name('commonAttendance.index');
  Route::post('/common-attendance/start', [CommonAttendanceController::class, 'start'])->name('commonAttendance.start');
    Route::get('/common-attendance/punch/{id}', [CommonAttendanceController::class, 'punchScreen'])->name('commonAttendance.punch');
    Route::post('/common-attendance/punch/{id}', [CommonAttendanceController::class, 'submitPunch'])->name('commonAttendance.submit');  



Route::get('/salary-setup', [SalarySettingController::class, 'index'])
    ->name('salary-setup');

Route::post('/salary-setup/update', [SalarySettingController::class, 'update'])
    ->name('salary-setup-update');

   Route::get('/export-payroll/{prId}', function ($prId) {
    $filters = request()->only([
        'device_id',
        'shift_id',
        'group_id',
        'role_id',
        'department_id',
        'status_id',
        'user_id',
        'search',
    ]);
    $filters['pr_id'] = $prId;
 
    return Excel::download(
        new PayRollItemsExport($filters),
        'Payslip_Report_' . date('d-M-Y') . '.xlsx'
    );
})->name('export-payroll-excel');
Route::get('/export-staff-payment/{prId}', function ($prId) {
    $payRoll = \App\Models\PayRoll::findOrFail($prId);
    return (new \App\Exports\SupportingStaffPayslipExport())->export($payRoll, 'CLC Staff Salary Payment');
})->name('export-staff-payment');