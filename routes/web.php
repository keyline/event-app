<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventFieldController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ScannerController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::get('/register/{companySlug}/{eventSlug}', [PublicRegistrationController::class, 'show'])->name('public.register');
Route::post('/register/{companySlug}/{eventSlug}', [PublicRegistrationController::class, 'store'])->name('public.register.store');
Route::get('/registration-success/{registrationNo}', [PublicRegistrationController::class, 'success'])->name('public.register.success');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('events', EventController::class)->except('show');
    Route::get('events/{event}/attendance', [EventController::class, 'attendance'])->name('events.attendance');
    Route::get('events/{event}/template', [EventController::class, 'template'])->name('events.template');
    Route::post('events/{event}/template', [EventController::class, 'saveTemplate'])->name('events.template.save');
    Route::resource('events.fields', EventFieldController::class)->except('show');
    Route::get('registrations/export', [RegistrationController::class, 'export'])->name('registrations.export');
    Route::resource('registrations', RegistrationController::class)->only(['index', 'show']);
    Route::get('scanner', [ScannerController::class, 'index'])->name('scanner.index');
    Route::post('scanner/check', [ScannerController::class, 'check'])->name('scanner.check');

    Route::middleware('role:super_admin')->group(function () {
        Route::resource('companies', CompanyController::class)->except('show');
        Route::resource('admins', AdminUserController::class)->parameters(['admins' => 'admin'])->except('show');
    });
});
