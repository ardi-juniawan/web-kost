<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Tenant\DashboardController as TenantDashboard;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('rooms', RoomController::class);
        Route::resource('bank-accounts', BankAccountController::class);
        Route::resource('expenses', ExpenseController::class);
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/cancel', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        
        Route::resource('tenants', TenantController::class);
        Route::post('/tenants/{tenant}/notify', [TenantController::class, 'notify'])->name('tenants.notify');
    });

    // Tenant Routes
    Route::middleware(['tenant'])->prefix('tenant')->name('tenant.')->group(function () {
        Route::get('/dashboard', [TenantDashboard::class, 'index'])->name('dashboard');
        Route::get('/payments', [TenantDashboard::class, 'payments'])->name('payments');
        Route::post('/payments', [TenantDashboard::class, 'storePayment'])->name('payments.store');
    });
});

Route::get('/dashboard', function() {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('tenant.dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
