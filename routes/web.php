<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\AllocationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\MachineController;
use App\Http\Controllers\Admin\PricingRuleController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\OrderFileController;
use App\Http\Controllers\Customer\PortalOrderController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Finance\InvoiceController as FinanceInvoiceController;
use App\Http\Controllers\Finance\PaymentController as FinancePaymentController;
use App\Http\Controllers\Finance\ReceivablesController;
use App\Http\Controllers\Customer\PortalInvoiceController;
use App\Http\Controllers\Admin\JobTransferController;
use App\Http\Controllers\Inventory\ItemController;
use App\Http\Controllers\Inventory\MovementController;
use App\Http\Controllers\Hr\EmployeeController;
use App\Http\Controllers\Hr\AttendanceController;
use App\Http\Controllers\Hr\LeaveController;
use App\Http\Controllers\Hr\PayrollController;
use App\Http\Controllers\Finance\ExpenseController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\TrackingController;

// Dashboard 
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])->name('dashboard');
Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth'])->name('home');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

// Platform Admin only
Route::middleware(['auth', 'role:platform_admin'])->prefix('admin')->group(function () {
    Route::resource('plans', PlanController::class);
    Route::resource('tenants', TenantController::class);

    Route::resource('subscriptions', SubscriptionController::class)->except(['edit', 'update']);
    Route::post('subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel'])
        ->name('subscriptions.cancel');

    Route::resource('invoices', InvoiceController::class)->except(['edit', 'update']);
    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store']);
});

// Press Responsible only
Route::middleware(['auth', 'role:press_responsible'])->prefix('press_responsible')->group(function () {
    Route::resource('units', UnitController::class);
    Route::resource('orders', OrderController::class);
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('orders/{order}/tracking', [OrderController::class, 'regenerateTracking'])->name('orders.tracking.regenerate');

    Route::resource('pricing-rules', PricingRuleController::class)
        ->parameters(['pricing-rules' => 'rule'])
        ->except(['show']);

    Route::post('orders/{order}/quotations', [QuotationController::class, 'store'])->name('quotations.store');
    Route::get('quotations/{quotation}', [QuotationController::class, 'show'])->name('quotations.show');
    Route::post('quotations/{quotation}/accept', [QuotationController::class, 'accept'])->name('quotations.accept');

    Route::resource('machines', MachineController::class)->except(['show']);

    // Allocation
    Route::get('orders/{order}/scorecard', [AllocationController::class, 'scorecard'])->name('allocations.scorecard');
    Route::post('orders/{order}/approve', [AllocationController::class, 'approve'])->name('allocations.approve');
    Route::get('allocations/{allocation}', [AllocationController::class, 'show'])->name('allocations.show');
});

// Unit Manager only
Route::middleware(['auth', 'role:unit_manager'])->prefix('unit_manager')->group(function () {
    Route::get('/my-unit', [UnitController::class, 'myUnit'])->name('unit.my-unit');
});
// Production Jobs: press responsible, unit manager, operator
Route::middleware(['auth', 'role:press_responsible,unit_manager,operator'])
    ->prefix('production')->group(function () {
        Route::get('jobs', [JobController::class, 'index'])->name('jobs.index');
        Route::get('jobs/{id}', [JobController::class, 'show'])->name('jobs.show');
        Route::post('jobs/{id}/advance', [JobController::class, 'advance'])->name('jobs.advance');
        Route::post('jobs/{id}/rework', [JobController::class, 'rework'])->name('jobs.rework');
         Route::get('jobs/{id}/card', [JobController::class, 'card'])->name('jobs.card');
        Route::get('scan', [JobController::class, 'find'])->name('jobs.find');
        Route::get('scan/{code}', [JobController::class, 'scan'])->name('jobs.scan');
});

// Artwork files: press responsible and customers (ownership checked in the controller)
Route::middleware(['auth', 'role:press_responsible,customer'])->group(function () {
    Route::post('order-files/{order}', [OrderFileController::class, 'store'])->name('files.store');
    Route::get('files/{file}', [OrderFileController::class, 'download'])->name('files.download');
});

// Customer portal
Route::middleware(['auth', 'role:customer'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('orders', [PortalOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/create', [PortalOrderController::class, 'create'])->name('orders.create');
    Route::post('orders', [PortalOrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{id}', [PortalOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{id}/cancel', [PortalOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('orders/{id}/reorder', [PortalOrderController::class, 'reorder'])->name('orders.reorder');
    Route::post('quotations/{id}/accept', [PortalOrderController::class, 'acceptQuotation'])->name('quotations.accept');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('invoices', [PortalInvoiceController::class, 'index'])->name('invoices.index');
    Route::get('invoices/{id}', [PortalInvoiceController::class, 'show'])->name('invoices.show');
});

// Finance: read access for accountant and press responsible
Route::middleware(['auth', 'role:accountant,press_responsible'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('invoices', [FinanceInvoiceController::class, 'index'])->name('invoices.index');
    Route::get('invoices/create', [FinanceInvoiceController::class, 'create'])->name('invoices.create');
    Route::get('invoices/{invoice}', [FinanceInvoiceController::class, 'show'])->name('invoices.show');
    Route::get('invoices/{invoice}/print', [FinanceInvoiceController::class, 'print'])->name('invoices.print');
    Route::get('payments', [FinancePaymentController::class, 'index'])->name('payments.index');
    Route::get('receivables', [ReceivablesController::class, 'index'])->name('receivables');
});

// Finance: only the accountant can create invoices and record payments
Route::middleware(['auth', 'role:accountant'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('orders/{order}/invoice', [FinanceInvoiceController::class, 'createForOrder'])->name('invoices.create-for-order');
    Route::post('orders/{order}/invoice', [FinanceInvoiceController::class, 'store'])->name('invoices.store');
    Route::post('invoices/{invoice}/void', [FinanceInvoiceController::class, 'void'])->name('invoices.void');
    Route::post('invoices/{invoice}/payments', [FinancePaymentController::class, 'store'])->name('payments.store');
});
// Inter-unit transfers
Route::middleware(['auth', 'role:press_responsible,unit_manager'])->prefix('transfers')->name('transfers.')->group(function () {
    Route::get('/', [JobTransferController::class, 'index'])->name('index');
    Route::get('create/{job}', [JobTransferController::class, 'create'])->name('create');
    Route::post('/', [JobTransferController::class, 'store'])->name('store');
    Route::get('{id}', [JobTransferController::class, 'show'])->name('show');
    Route::post('{id}/approve', [JobTransferController::class, 'approve'])->name('approve');
    Route::post('{id}/reject', [JobTransferController::class, 'reject'])->name('reject');
    Route::post('{id}/cancel', [JobTransferController::class, 'cancel'])->name('cancel');
    Route::post('{id}/handover', [JobTransferController::class, 'handover'])->name('handover');
    Route::post('{id}/receive', [JobTransferController::class, 'receive'])->name('receive');
});

// Inventory: item setup is only for the press responsible
Route::middleware(['auth', 'role:press_responsible'])->prefix('inventory')->name('inventory.')->group(function () {
    Route::get('items/create', [ItemController::class, 'create'])->name('create');
    Route::post('items', [ItemController::class, 'store'])->name('store');
    Route::get('items/{id}/edit', [ItemController::class, 'edit'])->name('edit');
    Route::put('items/{id}', [ItemController::class, 'update'])->name('update');
});

// Inventory: viewing and posting movements (managers are limited inside the controller)
Route::middleware(['auth', 'role:press_responsible,unit_manager'])->prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/', [ItemController::class, 'index'])->name('index');
    Route::get('items/{id}', [ItemController::class, 'show'])->name('show');
    Route::post('items/{id}/movements', [MovementController::class, 'store'])->name('movements.store');
});
// ---------- HR: press responsible only ----------
Route::middleware(['auth', 'role:press_responsible'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::get('leaves/{id}/review', [LeaveController::class, 'review'])->name('leaves.review');

    Route::post('leaves/{id}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::post('leaves/{id}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

    Route::post('payroll/{id}/approve', [PayrollController::class, 'approve'])->name('payroll.approve');
});

// ---------- HR / payroll: accountant only ----------
Route::middleware(['auth', 'role:accountant'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('payroll/create', [PayrollController::class, 'create'])->name('payroll.create');
    Route::post('payroll', [PayrollController::class, 'store'])->name('payroll.store');
    Route::post('payroll/{id}/refresh', [PayrollController::class, 'refresh'])->name('payroll.refresh');
    Route::put('payroll/items/{itemId}', [PayrollController::class, 'updateItem'])->name('payroll.items.update');
    Route::post('payroll/{id}/pay', [PayrollController::class, 'pay'])->name('payroll.pay');
    Route::delete('payroll/{id}', [PayrollController::class, 'destroy'])->name('payroll.destroy');
});

// ---------- Attendance and leave requests: press responsible and unit manager ----------
Route::middleware(['auth', 'role:press_responsible,unit_manager'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('attendance/summary', [AttendanceController::class, 'summary'])->name('attendance.summary');

    Route::get('leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('leaves', [LeaveController::class, 'store'])->name('leaves.store');
});

// ---------- Employee records (salary is hidden from unit managers inside the view) ----------
Route::middleware(['auth', 'role:press_responsible,accountant,unit_manager'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('employees/{id}', [EmployeeController::class, 'show'])->name('employees.show');
});

// ---------- Payroll viewing: accountant and press responsible ----------
Route::middleware(['auth', 'role:accountant,press_responsible'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('payroll/{id}', [PayrollController::class, 'show'])->name('payroll.show');
    Route::get('payroll/{id}/print', [PayrollController::class, 'print'])->name('payroll.print');
    Route::get('payroll/items/{itemId}/payslip', [PayrollController::class, 'payslip'])->name('payroll.payslip');
});

// ---------- Expenses ----------
Route::middleware(['auth', 'role:accountant'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
});
Route::middleware(['auth', 'role:accountant,press_responsible'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');
});
// Audit log: press responsible (own press) and platform admin (all presses)
Route::middleware(['auth', 'role:press_responsible,platform_admin'])->group(function () {
    Route::get('audit', [AuditLogController::class, 'index'])->name('audit.index');
});

// Public order tracking: no login, limited to 20 requests per minute per visitor
Route::middleware('throttle:20,1')->group(function () {
    Route::get('track', [TrackingController::class, 'index'])->name('track.index');
    Route::get('track/{code}', [TrackingController::class, 'show'])->name('track.show');
});