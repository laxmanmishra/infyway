<?php

use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\TenantSettingsController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\AttendanceRecordController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\MfaController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\PayrollStructureController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\Ess\MyLeaveController;
use App\Http\Controllers\Ess\MyTimesheetController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified', 'tenant', 'mfa'])->name('dashboard');

Route::middleware(['auth', 'tenant', 'mfa'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('ess')->name('ess.')->group(function () {
        Route::get('timesheets', [MyTimesheetController::class, 'index'])->name('timesheets.index');
        Route::post('timesheets', [MyTimesheetController::class, 'store'])->name('timesheets.store');
        Route::delete('timesheets/{timeLog}', [MyTimesheetController::class, 'destroy'])->name('timesheets.destroy');

        Route::get('leave', [MyLeaveController::class, 'index'])->name('leave.index');
        Route::get('leave/create', [MyLeaveController::class, 'create'])->name('leave.create');
        Route::post('leave', [MyLeaveController::class, 'store'])->name('leave.store');
    });

    Route::resource('customers', CustomerController::class);
    Route::resource('invoices', InvoiceController::class);

    Route::resource('vendors', VendorController::class);
    Route::get('vendors/export/csv', [VendorController::class, 'exportCsv'])->name('vendors.export.csv');
    Route::get('purchase-invoices/export/csv', [PurchaseInvoiceController::class, 'exportCsv'])->name('purchase-invoices.export.csv');
    Route::resource('purchase-invoices', PurchaseInvoiceController::class);

    Route::resource('projects', ProjectController::class);
    Route::get('projects/{project}/report', [ProjectController::class, 'report'])->name('projects.report');
    Route::post('projects/{project}/tasks', [ProjectController::class, 'storeTask'])->name('projects.tasks.store');
    Route::put('projects/{project}/tasks/{task}/status', [ProjectController::class, 'updateTaskStatus'])->name('projects.tasks.status');
    Route::delete('projects/{project}/tasks/{task}', [ProjectController::class, 'destroyTask'])->name('projects.tasks.destroy');

    Route::post('projects/{project}/milestones', [ProjectController::class, 'storeMilestone'])->name('projects.milestones.store');
    Route::put('projects/{project}/milestones/{milestone}/status', [ProjectController::class, 'updateMilestoneStatus'])->name('projects.milestones.status');
    Route::delete('projects/{project}/milestones/{milestone}', [ProjectController::class, 'destroyMilestone'])->name('projects.milestones.destroy');

    Route::post('projects/{project}/time-logs', [ProjectController::class, 'storeTimeLog'])->name('projects.time-logs.store');
    Route::delete('projects/{project}/time-logs/{timeLog}', [ProjectController::class, 'destroyTimeLog'])->name('projects.time-logs.destroy');

    Route::post('projects/{project}/attachments', [ProjectController::class, 'storeAttachment'])->name('projects.attachments.store');
    Route::get('projects/{project}/attachments/{attachment}/download', [ProjectController::class, 'downloadAttachment'])->name('projects.attachments.download');
    Route::delete('projects/{project}/attachments/{attachment}', [ProjectController::class, 'destroyAttachment'])->name('projects.attachments.destroy');

    Route::resource('products', ProductController::class);
    Route::resource('warehouses', WarehouseController::class);

    Route::resource('departments', DepartmentController::class);

    Route::get('employees/export/csv', [EmployeeController::class, 'exportCsv'])->name('employees.export.csv');
    Route::resource('employees', EmployeeController::class);

    Route::resource('leave-types', LeaveTypeController::class);
    Route::post('leave-requests/{leave_request}/approve', [LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
    Route::post('leave-requests/{leave_request}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');
    Route::resource('leave-requests', LeaveRequestController::class);

    Route::resource('attendance-records', AttendanceRecordController::class);

    Route::resource('payroll-structures', PayrollStructureController::class);
    Route::resource('payroll-runs', PayrollRunController::class);

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('roles', AdminRoleController::class)->except(['show']);
        Route::get('users', [UserRoleController::class, 'index'])->name('users.index');
        Route::put('users/{user}/roles', [UserRoleController::class, 'update'])->name('users.roles.update');

        Route::get('tenant-settings', [TenantSettingsController::class, 'edit'])->name('tenant-settings.edit');
        Route::post('tenant-settings', [TenantSettingsController::class, 'update'])->name('tenant-settings.update');
    });

    Route::get('/mfa/settings', [MfaController::class, 'settings'])->name('mfa.settings');
    Route::post('/mfa/settings/enable', [MfaController::class, 'enable'])->name('mfa.enable');
    Route::post('/mfa/settings/disable', [MfaController::class, 'disable'])->name('mfa.disable');
});

Route::middleware('auth')->group(function () {
    Route::get('/mfa/challenge', [MfaController::class, 'challenge'])->name('mfa.challenge');
    Route::post('/mfa/challenge', [MfaController::class, 'verifyChallenge'])->name('mfa.challenge.verify');
});

require __DIR__.'/auth.php';
