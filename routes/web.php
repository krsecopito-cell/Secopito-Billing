<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Root route - redirect to dashboard or login
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
})->name('home');

// Customer, Department routes
Route::resource('customers', CustomerController::class);
Route::resource('departments', DepartmentController::class);

// Audit Logs routes
Route::middleware(['auth'])->group(function () {
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show');
});

// Billing and Collection System Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Summary Report (Manager/Admin only)
    Route::get('/reports/summary', [ReportController::class, 'index'])->name('reports.summary');
    
    // Invoice routes
    Route::prefix('invoices')->group(function () {
        Route::get('/', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/create', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
        Route::put('/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
        Route::delete('/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
        Route::post('/{invoice}/mark-overdue', [InvoiceController::class, 'markAsOverdue'])->name('invoices.mark-overdue');
    });

    // Payment routes
    Route::prefix('payments')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::get('/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
        Route::put('/{payment}', [PaymentController::class, 'update'])->name('payments.update');
        Route::delete('/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
        Route::post('/{payment}/mark-completed', [PaymentController::class, 'markAsCompleted'])->name('payments.mark-completed');
        Route::post('/{payment}/mark-failed', [PaymentController::class, 'markAsFailed'])->name('payments.mark-failed');
    });

    // Profile routes
    Route::get('/profile', function () {
        return view('profile.edit', ['user' => auth()->user()]);
    })->name('profile.edit');
    
    Route::put('/profile', function (\Illuminate\Http\Request $request) {
        auth()->user()->update($request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]));
        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    })->name('profile.update');

    // Admin Dashboard & Management (Admin only)
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Admin Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Invoice Management
        Route::get('/invoices', [AdminDashboardController::class, 'deleteInvoices'])->name('invoices.delete');
        Route::delete('/invoices/{invoice}', [AdminDashboardController::class, 'destroyInvoice'])->name('invoices.destroy');
        
        // Payment Management
        Route::get('/payments', [AdminDashboardController::class, 'deletePayments'])->name('payments.delete');
        Route::delete('/payments/{payment}', [AdminDashboardController::class, 'destroyPayment'])->name('payments.destroy');
        
        // Cleanup Test Data
        Route::get('/cleanup', [AdminDashboardController::class, 'cleanUp'])->name('cleanup');
        Route::post('/cleanup', [AdminDashboardController::class, 'deleteTestData'])->name('cleanup.destroy');
        
        // Settings
        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
        Route::get('/settings/templates', [AdminSettingsController::class, 'templates'])->name('settings.templates');
        Route::put('/settings/templates', [AdminSettingsController::class, 'updateTemplates'])->name('settings.updateTemplates');
        Route::get('/settings/payment', [AdminSettingsController::class, 'payment'])->name('settings.payment');
        Route::put('/settings/payment', [AdminSettingsController::class, 'updatePayment'])->name('settings.updatePayment');
        
        // User management
        Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    });
});