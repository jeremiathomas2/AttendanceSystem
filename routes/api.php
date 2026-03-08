<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\DeviceController;
use App\Http\Controllers\API\AttendanceController;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ApiController;

Route::prefix('v1')->group(function () {
    
    // Public System Status
    Route::get('system/status', [ApiController::class, 'getSystemStatus']);
    
    // Authentication Routes (with rate limiting)
    Route::prefix('auth')->middleware(['throttle:5,1'])->group(function () {
        Route::post('login', [AuthController::class, 'login']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });
    
    // Protected Authentication Routes
    Route::prefix('auth')->middleware(['auth:sanctum'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
    
    // Device Management Routes (with security and rate limiting)
    Route::prefix('devices')->middleware(['api.security', 'throttle:60,1'])->group(function () {
        Route::post('register', [ApiController::class, 'registerDevice']);
        Route::post('heartbeat', [ApiController::class, 'deviceHeartbeat']);
        Route::post('sync-users', [ApiController::class, 'syncUsersToDevice']);
        Route::post('push-attendance', [ApiController::class, 'pushAttendanceData']);
        Route::get('info', [ApiController::class, 'getDeviceInfo']);
    });

    // Employee Management Routes (protected)
    Route::prefix('employees')->middleware(['auth:sanctum', 'api.security', 'throttle:30,1'])->group(function () {
        Route::get('/', [ApiController::class, 'getEmployees']);
        Route::post('/', [ApiController::class, 'createEmployee']);
        Route::get('{employee}', [EmployeeController::class, 'show']);
        Route::put('{employee}', [EmployeeController::class, 'update']);
        Route::delete('{employee}', [EmployeeController::class, 'destroy']);
        Route::get('{employee}/attendances', [EmployeeController::class, 'attendances']);
        Route::post('{employee}/enroll-biometric', [EmployeeController::class, 'enrollBiometric']);
    });

    // Attendance Management Routes (protected)
    Route::prefix('attendances')->middleware(['auth:sanctum', 'api.security', 'throttle:60,1'])->group(function () {
        Route::get('/', [ApiController::class, 'getAttendances']);
        Route::post('/', [AttendanceController::class, 'store']);
        Route::get('today', [AttendanceController::class, 'today']);
        Route::get('report', [AttendanceController::class, 'report']);
        Route::get('summary', [AttendanceController::class, 'summary']);
        Route::post('process', [AttendanceController::class, 'processAttendance']);
    });

    // Real-time Monitoring Routes (protected)
    Route::prefix('monitoring')->middleware(['auth:sanctum', 'api.security', 'throttle:100,1'])->group(function () {
        Route::get('live-attendance', [AttendanceController::class, 'liveAttendance']);
        Route::get('device-status', [DeviceController::class, 'deviceStatus']);
        Route::get('dashboard-stats', [AttendanceController::class, 'dashboardStats']);
    });

    // Sync Routes (protected)
    Route::prefix('sync')->middleware(['auth:sanctum', 'api.security', 'throttle:10,1'])->group(function () {
        Route::post('devices', [DeviceController::class, 'syncAllDevices']);
        Route::post('attendance', [AttendanceController::class, 'syncAttendance']);
        Route::get('status', [DeviceController::class, 'syncStatus']);
    });
});

Route::fallback(function () {
    return response()->json([
        'status' => 'error',
        'message' => 'API endpoint not found',
        'available_endpoints' => [
            'GET /api/v1/system/status' => 'System status (public)',
            'POST /api/v1/auth/login' => 'Admin login (rate limited: 5/min)',
            'POST /api/v1/devices/register' => 'Register new device (rate limited: 60/min)',
            'POST /api/v1/devices/heartbeat' => 'Device heartbeat (rate limited: 60/min)',
            'POST /api/v1/devices/sync-users' => 'Sync users to device (rate limited: 60/min)',
            'POST /api/v1/devices/push-attendance' => 'Push attendance data (rate limited: 60/min)',
            'GET /api/v1/devices/info' => 'Get device information (rate limited: 60/min)',
            'GET /api/v1/employees' => 'List employees (authenticated, rate limited: 30/min)',
            'POST /api/v1/employees' => 'Create employee (authenticated, rate limited: 30/min)',
            'GET /api/v1/attendances' => 'List attendances (authenticated, rate limited: 60/min)',
            'GET /api/v1/attendances/today' => 'Today\'s attendances (authenticated, rate limited: 60/min)',
            'GET /api/v1/monitoring/live-attendance' => 'Live attendance monitoring (authenticated, rate limited: 100/min)',
            'GET /api/v1/monitoring/dashboard-stats' => 'Dashboard statistics (authenticated, rate limited: 100/min)',
        ],
        'security_features' => [
            'Rate Limiting' => 'Applied to all endpoints',
            'Security Headers' => 'X-Content-Type-Options, X-Frame-Options, X-XSS-Protection, etc.',
            'Request Logging' => 'All API requests are logged for security monitoring',
            'Input Validation' => 'All inputs are validated and sanitized',
            'SQL Injection Protection' => 'Using Laravel\'s built-in ORM protection',
            'XSS Protection' => 'Content Security Policy and input sanitization',
        ]
    ], 404);
});
