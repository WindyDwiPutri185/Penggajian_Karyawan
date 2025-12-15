<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\PositionsController;
use App\Http\Controllers\PayPeriodsController;
use App\Http\Controllers\DeductionsController;
use App\Http\Controllers\TaxesController;
use App\Http\Controllers\PayslipsController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('isGuest')->group(function () {
    Route::get('/admin/login', [StaffController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [StaffController::class, 'loginAuth'])->name('admin.login.auth');
});
// Logout
Route::post('/logout', [StaffController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [StaffController::class, 'logout'])->name('admin.logout');

Route::middleware(['isAdmin'])->prefix('/admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function() { return view('admin.dashboard'); })->name('dashboard');

    Route::prefix('/companies')->name('companies.')->group(function() {
        Route::get('/', [CompanyController::class, 'index'])->name('index');
        Route::get('/create', [CompanyController::class, 'create'])->name('create');
        Route::post('/', [CompanyController::class, 'store'])->name('store');
        Route::get('/{company}/edit', [CompanyController::class, 'edit'])->name('edit');
        Route::put('/{company}', [CompanyController::class, 'update'])->name('update');
        Route::delete('/{company}', [CompanyController::class, 'destroy'])->name('destroy');
        Route::get('/export', [CompanyController::class, 'export'])->name('export');
        Route::get('/trash', [CompanyController::class, 'trash'])->name('trash');
        Route::patch('/{company}/restore', [CompanyController::class, 'restore'])->name('restore');
        Route::delete('/{company}/force-delete', [CompanyController::class, 'forceDelete'])->name('forceDelete');
    });

    Route::prefix('staff')->name('staff.')->group(function() {
        Route::get('/', [StaffController::class, 'index'])->name('index');
        Route::get('/create', [StaffController::class, 'create'])->name('create');
        Route::post('/store', [StaffController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [StaffController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [StaffController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [StaffController::class, 'destroy'])->name('delete');
        Route::get('/export', [StaffController::class, 'export'])->name('export');
        Route::get('/datatables', [StaffController::class, 'datatables'])->name('datatables');
        Route::get('/trash', [StaffController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [StaffController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [StaffController::class, 'deletePermanent'])->name('delete_permanent');
    });

    Route::prefix('positions')->name('positions.')->group(function() {
        Route::get('/datatables', [PositionsController::class, 'datatables'])->name('datatables');
        Route::get('/export', [PositionsController::class, 'export'])->name('export');
        Route::get('/trash', [PositionsController::class, 'trash'])->name('trash');
        Route::get('{position}/restore', [PositionsController::class, 'restore'])->name('restore');
        Route::delete('{position}/force-delete', [PositionsController::class, 'forceDelete'])->name('forceDelete');
        Route::get('/', [PositionsController::class, 'index'])->name('index');
        Route::get('/create', [PositionsController::class, 'create'])->name('create');
        Route::post('/', [PositionsController::class, 'store'])->name('store');
        Route::get('/{position}/edit', [PositionsController::class, 'edit'])->name('edit');
        Route::put('/{position}', [PositionsController::class, 'update'])->name('update');
        Route::delete('/{position}', [PositionsController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('pay_periods')->name('pay_periods.')->group(function() {
        Route::get('/export', [PayPeriodsController::class, 'export'])->name('export');
        Route::get('/trash', [PayPeriodsController::class, 'trash'])->name('trash');
        Route::patch('{pay_period}/restore', [PayPeriodsController::class, 'restore'])->name('restore');
        Route::delete('{pay_period}/force-delete', [PayPeriodsController::class, 'forceDelete'])->name('forceDelete');
        Route::get('/', [PayPeriodsController::class, 'index'])->name('index');
        Route::get('/create', [PayPeriodsController::class, 'create'])->name('create');
        Route::post('/', [PayPeriodsController::class, 'store'])->name('store');
        Route::get('/{pay_period}/edit', [PayPeriodsController::class, 'edit'])->name('edit');
        Route::put('/{pay_period}', [PayPeriodsController::class, 'update'])->name('update');
        Route::delete('/{pay_period}', [PayPeriodsController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('/deductions')->name('deductions.')->group(function() {
        Route::get('/datatables', [DeductionsController::class, 'datatables'])->name('datatables');
        Route::get('/', [DeductionsController::class, 'index'])->name('index');
        Route::get('/create', [DeductionsController::class, 'create'])->name('create');
        Route::post('/store', [DeductionsController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [DeductionsController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DeductionsController::class, 'update'])->name('update');
        Route::delete('/{id}', [DeductionsController::class, 'destroy'])->name('delete');
        Route::get('/export', [DeductionsController::class, 'export'])->name('export');
        Route::get('/trash', [DeductionsController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [DeductionsController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [DeductionsController::class, 'forceDelete'])->name('delete_permanent');
    });

    Route::prefix('/taxes')->name('taxes.')->group(function() {
        Route::get('/datatables', [TaxesController::class, 'datatables'])->name('datatables');
        Route::get('/', [TaxesController::class, 'index'])->name('index');
        Route::get('/create', [TaxesController::class, 'create'])->name('create');
        Route::post('/store', [TaxesController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TaxesController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TaxesController::class, 'update'])->name('update');
        Route::delete('/{id}', [TaxesController::class, 'destroy'])->name('delete');
        Route::get('/export', [TaxesController::class, 'export'])->name('export');
        Route::get('/trash', [TaxesController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [TaxesController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [TaxesController::class, 'forceDelete'])->name('delete_permanent');
    });
    Route::prefix('/attendances')->name('attendances.')->group(function() {
        Route::get('/datatables', [AttendanceController::class, 'datatables'])->name('datatables');
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/create', [AttendanceController::class, 'create'])->name('create');
        Route::post('/store', [AttendanceController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AttendanceController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AttendanceController::class, 'update'])->name('update');
        Route::delete('/{id}', [AttendanceController::class, 'destroy'])->name('delete');
        Route::get('/export', [AttendanceController::class, 'export'])->name('export');
        Route::get('/trash', [AttendanceController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [AttendanceController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [AttendanceController::class, 'forceDelete'])->name('delete_permanent');
    });

    Route::prefix('/payslips')->name('payslips.')->group(function() {
        Route::get('/', [PayslipsController::class, 'index'])->name('index');
        Route::get('/create', [PayslipsController::class, 'create'])->name('create');
        Route::post('/store', [PayslipsController::class, 'store'])->name('store');
        Route::get('/edit/{payslip}', [PayslipsController::class, 'edit'])->name('edit');
        Route::put('/update/{payslip}', [PayslipsController::class, 'update'])->name('update');
        Route::delete('/delete/{payslip}', [PayslipsController::class, 'destroy'])->name('delete');
        Route::get('/export', [PayslipsController::class, 'export'])->name('export');
        Route::get('/trash', [PayslipsController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PayslipsController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PayslipsController::class, 'forceDelete'])->name('delete_permanent');
    });
});

Route::middleware('isStaff')->prefix('staff')->name('staff.')->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [DashboardController::class, 'updatePassword'])->name('profile.password');
    Route::get('/payslips', [DashboardController::class, 'payslips'])->name('payslips');
    Route::get('/payslips/{id}', [DashboardController::class, 'showPayslip'])->name('payslip.show');
    Route::get('/payslips/{id}/download', [DashboardController::class, 'downloadPayslip'])->name('payslip.download');
    Route::post('/checkin', [DashboardController::class, 'checkIn'])->name('checkin');
    Route::post('/checkout', [DashboardController::class, 'checkOut'])->name('checkout');
});
