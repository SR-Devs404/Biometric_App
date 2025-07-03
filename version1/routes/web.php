<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\crm\TenantController;
use App\Http\Controllers\crm\CRMController;
use App\Http\Controllers\crm\LegerController;
use App\Http\Controllers\crm\SettingController;
use App\Http\Controllers\user_management\UserManagementController;
use App\Http\Controllers\billing\EstimationController;
use App\Http\Controllers\billing\InvoiceController;
use App\Http\Controllers\srInfo\SRINFOController;
use App\Http\Controllers\srInfo\LaptopController;
use App\Http\Controllers\srInfo\TicketController;
use App\Http\Controllers\srInfo\RevenueController;
use App\Exports\EstimatesExportAkc;
use App\Exports\HeaderExport;
use App\Exports\InvoiceExportAkc;
use App\Exports\JobExportSr;
use App\Exports\OrderExportSr;
use App\Exports\PurchaseExport;
use App\Exports\StockExportSr;
use App\Exports\SalesExport;
use App\Exports\ExpenseExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\amc\AmcController;
use App\Http\Controllers\srInfo\PurchaseController;
use App\Http\Controllers\srInfo\SalesController;
use App\Models\PurchaseReturn;

// Main Page Route
Route::middleware(['auth'])->group(function () {    
Route::get('/dashboard', [Analytics::class, 'index'])->name('dashboard-analytics');
Route::get('/agreement', [Analytics::class, 'agreement'])->name('agreement');
Route::post('/agree', [Analytics::class, 'agree'])->name('agree');
Route::get('/agreement-pdf/{clientId}/{jobId}/{type}', [Analytics::class, 'receipt'])->name('agreement-pdf');
Route::post('/disagree', [Analytics::class, 'disagree'])->name('disagree');
Route::get('/tenant-registration', [TenantController::class, 'index'])->name('tenant-registration');
Route::get('/tenant-list', [TenantController::class, 'tenantList'])->name('tenant-list');
Route::post('/tenant-creation', [TenantController::class, 'createTenant'])->name('tenant-create');
Route::get('/menu-list', [CRMController::class, 'menuList'])->name('menu-list');
Route::post('/menu-creation', [CRMController::class, 'menuCreation'])->name('menu-create');
Route::get('/tech-list', [CRMController::class, 'technologyList'])->name('tech-list');
Route::post('/tech-creation', [CRMController::class, 'techCreation'])->name('tech-create');
Route::post('/tech-update', [CRMController::class, 'techUpdate'])->name('tech-update');
Route::get('/option-list', [CRMController::class, 'optionList'])->name('option-list');
Route::post('/option-creation', [CRMController::class, 'optionCreation'])->name('option-create');
Route::get('/option-view/{id}', [CRMController::class, 'optionModalView'])->name('option-view');
Route::post('/option-updation', [CRMController::class, 'optionUpation'])->name('option-update');
Route::get('/role-list', [CRMController::class, 'roleList'])->name('role-list');
Route::get('/role-techlist', [CRMController::class, 'techRoleList'])->name('role-techlist');
Route::post('/role-creation', [CRMController::class, 'roleCreation'])->name('role-create');
Route::post('/role-updation', [CRMController::class, 'roleUpdation'])->name('role-update');
Route::post('/role-status-update', [CRMController::class, 'roleStatusUpdate'])->name('role-status-update');
Route::get('/menu-sublist', [CRMController::class, 'subMenuList'])->name('menu-sublist');
Route::post('/sub-menu-creation', [CRMController::class, 'subMenuCreation'])->name('sub-menu-create');
Route::get('/staus-list', [CRMController::class, 'statusList'])->name('staus-list');
Route::post('/staus-update', [CRMController::class, 'statusUpdation'])->name('status-update');
Route::post('/staus-creation', [CRMController::class, 'statusCreate'])->name('status-create');
Route::get('/group-list', [CRMController::class, 'groupList'])->name('group-list');
Route::post('/group-creation', [CRMController::class, 'groupCreation'])->name('group-create');
Route::post('/group-updation', [CRMController::class, 'groupUpdation'])->name('group-update');
Route::get('/gst-list', [CRMController::class, 'gstList'])->name('gst-list');
Route::post('/gst-creation', [CRMController::class, 'gstCreation'])->name('gst-create');
Route::post('/gst-updation', [CRMController::class, 'gstUpdation'])->name('gst-update');
Route::get('/productCategory-list', [CRMController::class, 'productCategoryList'])->name('productCategory-list');
Route::post('/productCategory-creation', [CRMController::class, 'productCategoryCreation'])->name('productCategory-create');
Route::post('/productCategory-updation', [CRMController::class, 'productCategoryUpdation'])->name('productCategory-update');
Route::get('/status-category-list', [CRMController::class, 'statusCategoryList'])->name('status-category-list');
Route::post('/status-category-create', [CRMController::class, 'statusCategoryCreation'])->name('status-category-create');
Route::post('/status-category-update', [CRMController::class, 'statusCategoryUpdation'])->name('status-category-update');
//productMaster
Route::get('/product-list', [CRMController::class, 'productList'])->name('product-list');
Route::post('/product-creation', [CRMController::class, 'productCreation'])->name('product-create');
Route::post('/product-updation', [CRMController::class, 'productUpdation'])->name('product-update');
//userManagement
Route::get('/manage-employee', [UserManagementController::class, 'userList'])->name('user-list');
Route::post('/employee-creation', [UserManagementController::class, 'userCreation'])->name('user-create');
Route::post('/employee-updation', [UserManagementController::class, 'userUpdation'])->name('user-update');
//HeaderManagement
Route::get('/header-list', [CRMController::class, 'headerList'])->name('header-list');
Route::post('/header-creation', [CRMController::class, 'headerCreation'])->name('header-create');
Route::post('/header-updation', [CRMController::class, 'headerUpdation'])->name('header-update');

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



//estimation
Route::get('/billing-estimate', [EstimationController::class, 'estimationListAkc'])->name('estimate-list-akc');
Route::get('/estimate/{client}/{temp}/{type}', [EstimationController::class, 'estimationAkc'])->name('estimate-akc');
Route::post('/estimate-creation', [EstimationController::class, 'estimationCreationAkc'])->name('esitmate-create-akc');
Route::get('/estimate-edit/{id}/{type}', [EstimationController::class, 'estimationEditAkc'])->name('estimate-edit-akc');
Route::post('/estimate-updation', [EstimationController::class, 'estimationUpdateAKC'])->name('esitmate-update-akc');
Route::get('/view-estimate/{id}/{type}', [EstimationController::class, 'estimationViewAkc'])->name('estimate-view-akc');

//invoice
Route::get('/billing-invoice', [InvoiceController::class, 'invoiceListAkc'])->name('invoice-list-akc');
Route::get('/invoice/{client}/{type}', [InvoiceController::class, 'invoiceAkc'])->name('invoice-akc');
Route::post('/invoice-creation', [InvoiceController::class, 'invoiceCreationAkc'])->name('invoice-create-akc');
Route::get('/invoice-edit/{id}/{type}', [InvoiceController::class, 'invoiceEditAkc'])->name('invoice-edit-akc');
Route::post('/invoice-updation', [InvoiceController::class, 'invoiceUpdateAKC'])->name('invoice-update-akc');
Route::get('/view-invoice/{id}/{type}', [InvoiceController::class, 'invoiceViewAkc'])->name('invoice-view-akc');
Route::post('/invoice-update', [InvoiceController::class, 'invoiceBillUpdateAKC'])->name('invoice-bill-update-akc');
//pdf
Route::get('/est-pdf-akc/{id}/{type}', [EstimationController::class, 'akcpdf'])->name('est-pdf-akc');
Route::get('/inv-pdf-akc/{id}/{type}', [InvoiceController::class, 'akcpdf'])->name('inv-pdf-akc');

//excel
Route::get('/export-estimates-akc', function () {
    $filters = request()->only(['client_id', 'bill_type', 'status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new EstimatesExportAkc($filters), 'Akc_Estimate_List.xlsx');
})->name('export-estimates-akc');
Route::get('/export-invoice-akc', function () {
    $filters = request()->only(['client_id', 'bill_type', 'status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new InvoiceExportAkc($filters), 'Akc_Invoice_List.xlsx');
})->name('export-invoice-akc');

Route::get('/export-job-sr', function () {
    $filters = request()->only(['job_service', 'job_brand', 'status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new JobExportSr($filters), 'Sr_Job_List.xlsx');
})->name('export-job-sr');
Route::get('/export-order-sr', function () {
    $filters = request()->only(['order_dealer', 'order_product', 'status_id','filter_date_range','search','type']); // Get the filters from the request
    return Excel::download(new OrderExportSr($filters), 'Sr_Order_List.xlsx');
})->name('export-order-sr');
Route::get('/export-stock-sr', function () {
    $filters = request()->only(['category', 'stock_product', 'status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new StockExportSr($filters), 'Sr_Stock_List.xlsx');
})->name('export-stock-sr');

Route::get('/export-header', function () {
    $filters = request()->only(['filter_date_range','search']); // Get the filters from the request
    return Excel::download(new HeaderExport($filters), 'Sr_Header_List.xlsx');
})->name('export-header');
Route::get('/export-sales', function () {
    $filters = request()->only(['invoice_client','invoice_no','status_id','filter_date_range','search','type','gst_type']); // Get the filters from the request
    return Excel::download(new SalesExport($filters), 'SR_Sales_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-sales');
Route::get('/export-purchase', function () {
    $filters = request()->only(['order_dealer','purchase_invoice','status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new PurchaseExport($filters), 'SR_Purchase_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-purchase');

Route::get('/export-expense', function () {
    $filters = request()->only(['header','employee','status_id','filter_date_range','search']); // Get the filters from the request
    return Excel::download(new ExpenseExport($filters), 'SR_Expense_Report_' . date('d-M-Y') . '.xlsx');
})->name('export-expense');

//deletion
Route::post('/delete', [UserManagementController::class, 'dataDeletion'])->name('data-delete');

//srinfo
Route::get('/job-list', [SRINFOController::class, 'jobList'])->name('job-list-sr');
Route::get('/select-list', [SRINFOController::class, 'selectList'])->name('select-list-sr');
Route::post('/select-create', [SRINFOController::class, 'selectCreation'])->name('select-create-sr');
Route::post('/select-update', [SRINFOController::class, 'selectUpdations'])->name('select-update-sr');
Route::post('/job-create', [SRINFOController::class, 'jobCreation'])->name('job-create-sr');
Route::post('/job-update', [SRINFOController::class, 'jobUpdation'])->name('job-update-sr');
Route::post('/job-status-update', [SRINFOController::class, 'jobStatusUpdate'])->name('job-status-update-sr');
Route::get('/order-list', [SRINFOController::class, 'orderList'])->name('order-list-sr');
Route::post('/order-create', [SRINFOController::class, 'orderCreation'])->name('order-create-sr');
Route::post('/order-update', [SRINFOController::class, 'orderUpdation'])->name('order-update-sr');
Route::post('/order-status-update', [SRINFOController::class, 'orderStatusUpdate'])->name('order-status-update-sr');
Route::post('/order-note-update', [SRINFOController::class, 'orderNoteUpdation'])->name('order-note-update-sr');

Route::get('/estimate-list-sr', [SRINFOController::class, 'estimateList'])->name('estimate-list-sr');
Route::get('/estimate-new-sr/{clientId}/{temp}/{mobile}/{client}/{menuID}', [SRINFOController::class, 'newEstimate'])->name('estimate-new-sr');
Route::post('/estimate-create', [SRINFOController::class, 'estimateCreation'])->name('estimate-create-sr');
Route::get('/estimate-view/{id}/{menuID}', [SRINFOController::class, 'estimationView'])->name('estimate-view-sr');
Route::get('/estimate-edit-sr/{id}/{menuID}', [SRINFOController::class, 'estimateEdit'])->name('estimate-edit-sr');
Route::post('/estimate-update', [SRINFOController::class, 'estimateUpdate'])->name('estimate-update-sr');
Route::post('/estimate-status-update', [SRINFOController::class, 'estimateStatusUpdate'])->name('estimate-status-update-sr');
Route::post('/estimate-note-update', [SRINFOController::class, 'estimateNoteUpdation'])->name('estimate-note-update-sr');
Route::post('/estimate-send-sr', [SRINFOController::class, 'estimateSend'])->name('estimate-send-sr');
Route::get('/stock-list-sr', [SRINFOController::class, 'stockList'])->name('stock-list-sr');
Route::get('/stock-bulk-add-sr/{menuID}', [SRINFOController::class, 'stockBulkAdd'])->name('stock-bulk-add-sr');
Route::post('/stock-bulk-creation-sr', [SRINFOController::class, 'stockBulkCreation'])->name('stock-bulk-creation-sr');
Route::post('/stock-create', [SRINFOController::class, 'stockCreation'])->name('stock-create-sr');
Route::post('/stock-sno-update', [SRINFOController::class, 'stockSnoUpdation'])->name('stock-sno-update-sr');
Route::post('/stock-status-update', [SRINFOController::class, 'stockStatusUpdation'])->name('stock-status-update-sr');
Route::get('/estimate-pdf-sr/{id}/{includeSeal}/{includeStatus}/{includeDownload}', [SRINFOController::class, 'pdfEstimate'])->name('estimate-pdf-sr');
Route::get('/fetch-product-stock', [SRINFOController::class, 'fetchProductStock'])->name('fetch-product-stock');
Route::get('/get-product-details', [SRINFOController::class, 'getProductDetails']);

//pdf
Route::get('/pdf', [SRINFOController::class, 'pdf'])->name('pdf');

//sales
Route::get('/sales-list-sr', [SalesController::class, 'salesList'])->name('sales-list-sr');
Route::get('/sales-new-sr/{clientId}/{temp}/{mobile}/{client}/{type}/{menuID}/{redirect}', [SalesController::class, 'newSales'])->name('sales-new-sr');
Route::get('/job-sales-sr/{jobId}/{type}', [SalesController::class, 'jobSales'])->name('job-sales-sr');
Route::post('/sales-create', [SalesController::class, 'salesCreation'])->name('sales-create-sr');
Route::get('/sales-view/{id}/{menuID}', [SalesController::class, 'salesView'])->name('sales-view-sr');
Route::get('/sales-edit/{id}/{menuID}', [SalesController::class, 'salesEdit'])->name('sales-edit-sr');
Route::post('/sales-update', [SalesController::class, 'salesUpdation'])->name('sales-update-sr');
Route::get('/sales-pdf-sr/{id}/{includeSeal}/{includeStatus}/{includeDownload}', [SalesController::class, 'pdfSales'])->name('sales-pdf-sr');
Route::post('/sales-create-ngst', [SalesController::class, 'salesNGSTCreation'])->name('sales-create-ngst-sr');
Route::post('/sales-status-update', [SalesController::class, 'saleStatusUpdate'])->name('sales-status-update-sr');
Route::post('/send-bill', [SalesController::class, 'sendBill'])->name('send-bill-sr');
Route::post('/sales-note-update', [SalesController::class, 'salesNoteUpdation'])->name('sales-note-update-sr');

//salesOpen
Route::get('/sales-open', [SalesController::class, 'salesOpen'])->name('sales-open');
Route::post('/sales-open-create', [SalesController::class, 'salesOpenCreation'])->name('sales-open-create');
Route::post('/sales-open-update', [SalesController::class, 'salesOpenUpdate'])->name('sales-open-update');
Route::post('/sales-open-status-update', [SalesController::class, 'salesOpenSatausUpdate'])->name('sales-open-status-update');
Route::post('/sales-open-note-update', [SalesController::class, 'salesOpenNoteUpdation'])->name('sales-open-note-update');
Route::get('/sales-open-pdf/{id}/{includeSeal}/{includeStatus}/{includeDownload}', [SalesController::class, 'pdfSalesOpen'])->name('sales-open-pdf');


//purchase
Route::get('/purchase-list', [PurchaseController::class, 'purchaseList'])->name('purchase-list-sr');
Route::post('/purchase-create', [PurchaseController::class, 'purchaseCreation'])->name('purchase-create-sr');
Route::post('/purchase-update', [PurchaseController::class, 'purchaserUpdation'])->name('purchase-update-sr');
Route::post('/purchase-status-update', [PurchaseController::class, 'purchaseSatausUpdation'])->name('purchase-status-update-sr');
Route::post('/purchase-note-update', [PurchaseController::class, 'purchaseNoteUpdation'])->name('purchase-note-update-sr');
Route::post('/purchase-bulk-pay', [PurchaseController::class, 'purchaseBulkPay'])->name('purchase-bulk-pay-sr');

Route::get('/purchase-return', [PurchaseController::class, 'purchaseReturn'])->name('purchase-return');
Route::post('/purchase-return-create', [PurchaseController::class, 'purchaseReturnCreation'])->name('purchase-return-create');
Route::post('/purchase-return-update', [PurchaseController::class, 'purchaserReturnUpdation'])->name('purchase-return-update');
Route::post('/purchase-return-status-update', [PurchaseController::class, 'purchaseReturnSatausUpdate'])->name('purchase-return-status-update');
Route::post('/purchase-return-note-update', [PurchaseController::class, 'purchaseReturnNoteUpdation'])->name('purchase-return-note-update');
Route::get('/purchase-return-pdf/{id}/{includeSeal}/{includeStatus}/{includeDownload}', [PurchaseController::class, 'pdfPurchase'])->name('purchase-return-pdf');
Route::post('/send-purchase_return', [PurchaseController::class, 'sendBill'])->name('send-purchase_return');

Route::get('/purchase-order', [PurchaseController::class, 'purchaseOrder'])->name('purchase-order');
Route::post('/purchase-order-create', [PurchaseController::class, 'purchaseOrderCreation'])->name('purchase-order-create');
Route::post('/purchase-order-update', [PurchaseController::class, 'purchaserOrderUpdation'])->name('purchase-order-update');
Route::post('/purchase-order-status-update', [PurchaseController::class, 'purchaseOrderSatausUpdate'])->name('purchase-order-status-update');
Route::post('/purchase-order-note-update', [PurchaseController::class, 'purchaseOrderNoteUpdation'])->name('purchase-order-note-update');
Route::get('/purchase-order-pdf/{id}/{includeSeal}/{includeStatus}/{includeDownload}', [PurchaseController::class, 'pdfPurchaseOrder'])->name('purchase-order-pdf');






//Hosting
Route::get('/hosting', [SRINFOController::class, 'hosting'])->name('hosting');
Route::post('/hosting-create', [SRINFOController::class, 'hostingCreation'])->name('hosting-create');
Route::post('/hosting-update', [SRINFOController::class, 'hostingUpdation'])->name('hosting-update');
Route::post('/hosting-status-update', [SRINFOController::class, 'hostingStatusUpdation'])->name('hosting-status-update');

//Ticket Management
Route::get('/ticket-management', [TicketController::class, 'ticketManagerList'])->name('ticket-management');
Route::post('/ticket-create', [TicketController::class, 'ticketCreation'])->name('ticket-create');
Route::post('/ticket-update', [TicketController::class, 'ticketUpdation'])->name('ticket-update');
Route::post('/ticket-assign', [TicketController::class, 'ticketAssign'])->name('ticket-assign');
Route::post('/ticket-cancel', [TicketController::class, 'ticketCancel'])->name('ticket-cancel');
Route::get('/ticket-today', [TicketController::class, 'ticketTaskList'])->name('ticket-today');
Route::get('/otp/{id}/{clientID}/{type}', [TicketController::class, 'otp'])->name('ticket-otp');
Route::post('/otp-verify', [TicketController::class, 'otpVerify'])->name('otp-verify');
Route::post('/task-amount', [TicketController::class, 'taskAmount'])->name('task-amount');

//AMC 
Route::get('/amc-list', [AmcController::class, 'amcList'])->name('amc-list');


//Revenue
Route::get('/revenue', [RevenueController::class, 'revenue'])->name('revenue');
Route::post('/revenue-data', [RevenueController::class, 'revenueData'])->name('revenue-data');
Route::post('/profit-data', [RevenueController::class, 'profit'])->name('profit-data');
Route::post('/revenue-card-data', [RevenueController::class, 'revenueCardData'])->name('revenue-card-data');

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
Route::middleware(['guest'])->group(function () {
Route::get('/', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/magic-login', [LoginBasic::class, 'magicLogin'])->name('magic.login');
Route::get('/link-expired', [Analytics::class, 'linkExpired'])->name('link-expired');
Route::get('/downloadPdf/{id}/{pdfType}/{includeSeal}/{includeStatus}', [SRINFOController::class, 'downloadPdf'])->name('downloadPdf');
Route::post('/auth/login', [LoginBasic::class, 'login'])->name('login');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
Route::post('/auth/register', [RegisterBasic::class, 'register'])->name('register');
Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])->name('auth-reset-password-basic');
Route::get('/salespdfdownloadsr/{id}/{includeSeal}/{includeStatus}', [SalesController::class, 'pdfSalesDownload'])->name('sales-pdf-download-sr');
Route::get('/prpdfdownload/{id}/{includeSeal}/{includeStatus}', [PurchaseController::class, 'pdfPurchaseDownload'])->name('pr-pdf-download');
Route::get('/popdfdownload/{id}/{includeSeal}/{includeStatus}', [PurchaseController::class, 'pdfPurchaseOrderDownload'])->name('po-pdf-download');
Route::get('/estimatepdfdownloadsr/{id}/{includeSeal}/{includeStatus}', [SRINFOController::class, 'pdfEstimateDownload'])->name('estimate-pdf-download-sr');
Route::post('/auth/send-otp', [ForgotPasswordBasic::class, 'sendOTP'])->name('sendOTP');
Route::get('/auth-otp/{userID}/{otp}', [ForgotPasswordBasic::class, 'authOTP'])->name('auth-otp');
Route::post('/auth/resend-otp', [ForgotPasswordBasic::class, 'resendOTP'])->name('resendOTP');
Route::get('/tab-close', [ForgotPasswordBasic::class, 'tabClose'])->name('tab-close');
Route::post('/verify-otp', [ForgotPasswordBasic::class, 'verifyOTP'])->name('verify-otp');
Route::get('/new-password/{userID}', [ForgotPasswordBasic::class, 'newPassword'])->name('new-password');
Route::post('/change-password', [ForgotPasswordBasic::class, 'changePassword'])->name('change-password');

});

//Laptop List
Route::get('/laptopEntry-list', [LaptopController::class, 'laptopEntry'])->name('laptopEntry-list');
Route::post('/laptopList-creation', [LaptopController::class, 'laptopCreation'])->name('laptopList-create');
Route::post('/laptopEntry-creation', [LaptopController::class, 'laptopEntryCreation'])->name('laptopEntry-create');
Route::post('/laptopEntry-update', [LaptopController::class, 'laptopEntryUpdation'])->name('laptopEntry-update');
Route::post('/laptop-add', [LaptopController::class, 'laptoplistAdd'])->name('laptop-add-sr');
Route::get('/laptop-list', [LaptopController::class, 'laptopList'])->name('laptop-list');
Route::post('/laptopList-update', [LaptopController::class, 'laptopListUpdation'])->name('laptopList-update');
Route::post('/bankEntry-add', [LaptopController::class, 'bankEntryAdd'])->name('bank-add-sr');
Route::get('/laptopAccount-list', [LaptopController::class, 'laptopAccount'])->name('laptopAccount-list');


Route::get('logout', [LoginBasic::class, 'logout'])->name('logout');
Route::get('/agree-page', [Analytics::class, 'agreePage'])->name('agree-page');
Route::get('/disagree-page', [Analytics::class, 'disagreePage'])->name('disagree-page');

Route::get('/session-check', function () {
    return response()->json(['active' => auth()->check()]);
})->name('session-check');

