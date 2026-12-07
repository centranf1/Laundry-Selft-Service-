<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeviceFunctionMapController;
use App\Http\Controllers\Admin\MachineCategoryController;
use App\Http\Controllers\Admin\MachineController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\PricingRuleController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SmartConnectionController;
use App\Http\Controllers\Admin\SmartDeviceController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UsageSessionController as AdminUsageSessionController;
use App\Http\Controllers\Customer\MachineController as CustomerMachineController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\UsageSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Webhook\MidtransController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'can:admin'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/machine-categories', [MachineCategoryController::class, 'index'])->name('machine-categories.index');
    Route::post('/machine-categories', [MachineCategoryController::class, 'store'])->name('machine-categories.store');
    Route::put('/machine-categories/{machine_category}', [MachineCategoryController::class, 'update'])->name('machine-categories.update');
    Route::delete('/machine-categories/{machine_category}', [MachineCategoryController::class, 'destroy'])->name('machine-categories.destroy');
    Route::get('/machines', [MachineController::class, 'index'])->name('machines.index');
    Route::get('/machines/datatable', [MachineController::class, 'datatable'])->name('machines.datatable');
    Route::post('/machines', [MachineController::class, 'store'])->name('machines.store');
    Route::put('/machines/{machine}', [MachineController::class, 'update'])->name('machines.update');
    Route::delete('/machines/{machine}', [MachineController::class, 'destroy'])->name('machines.destroy');
    Route::get('/machines/{machine}/qr', [MachineController::class, 'qr'])->name('machines.qr');
    Route::get('/pricing-rules', [PricingRuleController::class, 'index'])->name('pricing-rules.index');
    Route::post('/pricing-rules', [PricingRuleController::class, 'store'])->name('pricing-rules.store');
    Route::put('/pricing-rules/{pricing_rule}', [PricingRuleController::class, 'update'])->name('pricing-rules.update');
    Route::delete('/pricing-rules/{pricing_rule}', [PricingRuleController::class, 'destroy'])->name('pricing-rules.destroy');
    Route::get('/payment-gateway', [PaymentGatewayController::class, 'index'])->name('payment-gateways.index');
    Route::put('/payment-gateway', [PaymentGatewayController::class, 'update'])->name('payment-gateways.update');
    Route::get('/smart-connections', [SmartConnectionController::class, 'index'])->name('smart-connections.index');
    Route::post('/smart-connections', [SmartConnectionController::class, 'store'])->name('smart-connections.store');
    Route::put('/smart-connections/{smart_connection}', [SmartConnectionController::class, 'update'])->name('smart-connections.update');
    Route::get('/smart-devices', [SmartDeviceController::class, 'index'])->name('smart-devices.index');
    Route::post('/smart-devices', [SmartDeviceController::class, 'store'])->name('smart-devices.store');
    Route::post('/smart-devices/{smart_device}/command', [SmartDeviceController::class, 'command'])->name('smart-devices.command');
    Route::get('/device-function-maps', [DeviceFunctionMapController::class, 'index'])->name('device-function-maps.index');
    Route::post('/device-function-maps', [DeviceFunctionMapController::class, 'store'])->name('device-function-maps.store');
    Route::get('/usage-sessions', [AdminUsageSessionController::class, 'index'])->name('usage-sessions.index');
});

Route::get('/m/{token}', [CustomerMachineController::class, 'show'])->name('customer.machine.show');
Route::get('/m/{token}/duration', [CustomerMachineController::class, 'calculateDuration'])
    ->middleware('throttle:30,1')
    ->name('customer.machine.duration');
Route::get('/m/{token}/session', [UsageSessionController::class, 'status'])
    ->middleware('throttle:30,1')
    ->name('customer.machine.session');
Route::post('/m/{token}/payment', [PaymentController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('customer.payment.store');
Route::get('/m/{token}/payment/{transaction}', [PaymentController::class, 'show'])->name('customer.payment.show');
Route::get('/m/{token}/payment/{transaction}/status', [PaymentController::class, 'status'])
    ->middleware('throttle:30,1')
    ->name('customer.payment.status');

Route::post('/webhooks/midtrans', [MidtransController::class, 'store'])->name('webhooks.midtrans');

require __DIR__.'/auth.php';
