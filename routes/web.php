<?php
// routes/web.php
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', function () {
    return redirect()->route('login');
});
Route::middleware('auth')->group(function () {

    // Employee routes
    Route::get('/dashboard', [AttendanceController::class, 'dashboard'])->name('dashboard');
    Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clock-out');
    Route::post('/attendance/log-gps', [AttendanceController::class, 'logGps'])->name('attendance.log-gps');
    Route::post('/attendance/{attendance}/correction', [AttendanceController::class, 'correctionRequest'])->name('attendance.correction');

    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        // High-level admin (Manage employees, locations, GPS)
        Route::middleware('role:super_admin|admin')->group(function () {
            Route::resource('employees', Admin\EmployeeController::class);
            Route::resource('locations', Admin\LocationController::class)->only(['index','store','update','destroy']);
            Route::get('gps', [Admin\GpsController::class, 'index'])->name('gps.index');
            Route::get('gps/{employee}/route', [Admin\GpsController::class, 'route'])->name('gps.route');
        });

        // Attendance (Admin and Managers)
        Route::middleware('role:super_admin|admin|manager')->group(function () {
            Route::get('attendance', [Admin\AttendanceController::class, 'index'])->name('attendance.index');
            Route::get('attendance/export', [Admin\AttendanceController::class, 'export'])->name('attendance.export');
            Route::get('attendance/corrections', [Admin\AttendanceController::class, 'corrections'])->name('attendance.corrections');
            Route::post('attendance/corrections/{correction}', [Admin\AttendanceController::class, 'approveCorrection'])->name('attendance.corrections.review');
            Route::get('attendance/corrections/{correction}', fn() => redirect()->route('admin.attendance.corrections'));
        });
    });
});