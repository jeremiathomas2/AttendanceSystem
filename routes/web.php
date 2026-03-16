<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SplashController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EmployeeManagementController;
use App\Http\Controllers\DeviceManagementController;
use App\Http\Controllers\AttendanceManagementController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SettingsManagementController;

Route::get('/', [SplashController::class, 'index'])->name('splash');

// Test Route
Route::get('/test-login', function () {
    // Test admin user creation
    $user = \App\Models\User::where('email', 'admin@attendance.com')->first();
    
    if (!$user) {
        $user = \App\Models\User::create([
            'name' => 'System Administrator',
            'email' => 'admin@attendance.com',
            'password' => bcrypt('Sudosu'),
            'email_verified_at' => now(),
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Admin user created',
            'credentials' => [
                'email' => 'admin@attendance.com',
                'password' => 'Sudosu'
            ]
        ]);
    }
    
    return response()->json([
        'status' => 'info',
        'message' => 'Admin user already exists',
        'user' => $user
    ]);
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Two-Factor Authentication Routes
Route::prefix('2fa')->group(function () {
    Route::get('/challenge', [AuthController::class, 'showTwoFactorChallenge'])->name('2fa.challenge');
    Route::post('/challenge', [AuthController::class, 'handleTwoFactorChallenge']);
});

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getDashboardStats']);
    Route::get('/dashboard/live-attendance', [DashboardController::class, 'getLiveAttendance']);
    Route::get('/dashboard/chart', [DashboardController::class, 'getAttendanceChart']);
    Route::get('/dashboard/device-status', [DashboardController::class, 'getDeviceStatus']);
    
    // Report Routes
    Route::prefix('reports')->group(function () {
        Route::get('/attendance-summary', [ReportController::class, 'attendanceSummary']);
        Route::get('/department', [ReportController::class, 'departmentReport']);
        Route::get('/device', [ReportController::class, 'deviceReport']);
        Route::get('/monthly-trend', [ReportController::class, 'monthlyTrend']);
        Route::post('/export', [ReportController::class, 'exportReport']);
    });
    
    // Employee Management Routes
    Route::prefix('employees')->group(function () {
        Route::get('/', [EmployeeManagementController::class, 'index'])->name('employees.index');
        Route::get('/create', [EmployeeManagementController::class, 'create'])->name('employees.create');
        Route::post('/', [EmployeeManagementController::class, 'store']);
        Route::get('/{employee}', [EmployeeManagementController::class, 'show'])->name('employees.show');
        Route::get('/{employee}/edit', [EmployeeManagementController::class, 'edit'])->name('employees.edit');
        Route::put('/{employee}', [EmployeeManagementController::class, 'update']);
        Route::delete('/{employee}', [EmployeeManagementController::class, 'destroy']);
        Route::get('/{employee}/details', [EmployeeManagementController::class, 'getDetails']);
        Route::post('/{employee}/assign-devices', [EmployeeManagementController::class, 'assignDevices']);
        Route::get('/{employee}/attendance', [EmployeeManagementController::class, 'getAttendance']);
        Route::post('/bulk-import', [EmployeeManagementController::class, 'bulkImport']);
        Route::get('/departments', [EmployeeManagementController::class, 'getDepartments']);
        Route::get('/positions', [EmployeeManagementController::class, 'getPositions']);
    });
    
    // Device Management Routes
    Route::prefix('devices')->group(function () {
        Route::get('/', [DeviceManagementController::class, 'index'])->name('devices.index');
        Route::get('/create', [DeviceManagementController::class, 'create'])->name('devices.create');
        Route::post('/', [DeviceManagementController::class, 'store']);
        Route::get('/{device}', [DeviceManagementController::class, 'show'])->name('devices.show');
        Route::get('/{device}/edit', [DeviceManagementController::class, 'edit'])->name('devices.edit');
        Route::put('/{device}', [DeviceManagementController::class, 'update']);
        Route::delete('/{device}', [DeviceManagementController::class, 'destroy']);
        Route::get('/{device}/status', [DeviceManagementController::class, 'getStatus']);
        Route::put('/{device}/configuration', [DeviceManagementController::class, 'updateConfiguration']);
        Route::post('/{device}/test-connection', [DeviceManagementController::class, 'testConnection']);
        Route::post('/{device}/sync', [DeviceManagementController::class, 'syncDevice']);
        Route::get('/types', [DeviceManagementController::class, 'getDeviceTypes']);
        Route::get('/statistics', [DeviceManagementController::class, 'getStatistics']);
    });
    
    // Attendance Management Routes
    Route::prefix('attendances')->group(function () {
        Route::get('/', [AttendanceManagementController::class, 'index'])->name('attendances.index');
        Route::get('/create', [AttendanceManagementController::class, 'create'])->name('attendances.create');
        Route::post('/', [AttendanceManagementController::class, 'store']);
        Route::get('/{attendance}', [AttendanceManagementController::class, 'show'])->name('attendances.show');
        Route::get('/{attendance}/edit', [AttendanceManagementController::class, 'edit'])->name('attendances.edit');
        Route::put('/{attendance}', [AttendanceManagementController::class, 'update']);
        Route::delete('/{attendance}', [AttendanceManagementController::class, 'destroy']);
        Route::post('/bulk-operations', [AttendanceManagementController::class, 'bulkOperations']);
        Route::get('/statistics', [AttendanceManagementController::class, 'getStatistics']);
        Route::post('/export', [AttendanceManagementController::class, 'export']);
        Route::get('/employees/{employee}/summary', [AttendanceManagementController::class, 'getEmployeeSummary']);
    });
    
    // Reports System Routes
    Route::prefix('reports-system')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('reports-system.index');
        Route::get('/attendance-summary', [ReportsController::class, 'attendanceSummary']);
        Route::get('/department', [ReportsController::class, 'departmentReport']);
        Route::get('/device', [ReportsController::class, 'deviceReport']);
        Route::get('/monthly-trend', [ReportsController::class, 'monthlyTrend']);
        Route::post('/export', [ReportsController::class, 'exportReport']);
        Route::post('/schedule', [ReportsController::class, 'scheduleReport']);
        Route::get('/scheduled', [ReportsController::class, 'getScheduledReports']);
    });
    
    // Settings Management Routes
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsManagementController::class, 'index'])->name('settings.index');
        Route::get('/profile', [SettingsManagementController::class, 'profile'])->name('settings.profile');
        Route::put('/profile', [SettingsManagementController::class, 'updateProfile']);
        Route::get('/account', [SettingsManagementController::class, 'account'])->name('settings.account');
        Route::put('/account', [SettingsManagementController::class, 'updateAccount']);
        Route::get('/password', [SettingsManagementController::class, 'password'])->name('settings.password');
        Route::put('/password', [SettingsManagementController::class, 'updatePassword']);
        Route::get('/system', [SettingsManagementController::class, 'system'])->name('settings.system');
        Route::put('/system', [SettingsManagementController::class, 'updateSystem']);
        Route::get('/security', [SettingsManagementController::class, 'security'])->name('settings.security');
        Route::put('/security', [SettingsManagementController::class, 'updateSecurity']);
        Route::get('/notifications', [SettingsManagementController::class, 'notifications'])->name('settings.notifications');
        Route::put('/notifications', [SettingsManagementController::class, 'updateNotifications']);
        Route::post('/notifications/mark-read', [SettingsManagementController::class, 'markNotificationsRead']);
        Route::get('/notifications/count', [SettingsManagementController::class, 'getNotificationCount'])->name('settings.notifications.count');
    Route::get('/api/notifications', [SettingsManagementController::class, 'getNotificationsApi'])->name('settings.notifications.api');
        Route::get('/backup', [SettingsManagementController::class, 'backup'])->name('settings.backup');
        Route::post('/backup', [SettingsManagementController::class, 'createBackup']);
        Route::get('/system-info', [SettingsManagementController::class, 'getSystemInfo']);
        Route::post('/clear-cache', [SettingsManagementController::class, 'clearCache']);
        Route::get('/logs', [SettingsManagementController::class, 'getLogs']);
        Route::post('/test-email', [SettingsManagementController::class, 'testEmail']);
    });
    
    // Legacy Settings routes (for compatibility)
    Route::get('/settings', [SettingsManagementController::class, 'index'])->name('settings');
    Route::post('/settings/profile', [SettingsManagementController::class, 'updateProfile']);
    Route::get('/settings/devices', [DeviceManagementController::class, 'index']);
    Route::post('/settings/devices', [DeviceManagementController::class, 'store']);
    Route::put('/settings/devices/{id}', [DeviceManagementController::class, 'update']);
    Route::delete('/settings/devices/{id}', [DeviceManagementController::class, 'destroy']);
    Route::post('/settings/reports', [SettingsManagementController::class, 'updateSystem']);
    
    // Two-Factor Authentication Settings
    Route::prefix('settings/2fa')->group(function () {
        Route::post('/enable', [AuthController::class, 'enableTwoFactor']);
        Route::post('/confirm', [AuthController::class, 'confirmTwoFactor']);
        Route::post('/disable', [AuthController::class, 'disableTwoFactor']);
        Route::post('/recovery-codes', [AuthController::class, 'generateRecoveryCodes']);
    });
});
