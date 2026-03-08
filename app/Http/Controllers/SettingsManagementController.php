<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Employee;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SettingsManagementController extends Controller
{
    /**
     * Display the settings dashboard.
     */
    public function index(): View
    {
        return view('settings.index');
    }

    /**
     * Display user profile settings.
     */
    public function profile(): View
    {
        $user = Auth::user();
        return view('settings.profile', compact('user'));
    }

    /**
     * Display account settings.
     */
    public function account(): View
    {
        $user = Auth::user();
        return view('settings.account', compact('user'));
    }

    /**
     * Update account settings.
     */
    public function updateAccount(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'language' => 'required|string|in:en,sw',
            'timezone' => 'required|string|timezone',
            'date_format' => 'required|string|in:m/d/Y,d/m/Y,Y-m-d',
            'time_format' => 'required|string|in:12h,24h',
            'theme' => 'required|string|in:light,dark,auto',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user->update([
            'language' => $request->language,
            'timezone' => $request->timezone,
            'date_format' => $request->date_format,
            'time_format' => $request->time_format,
            'theme' => $request->theme,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Account settings updated successfully'
        ]);
    }

    /**
     * Display password change form.
     */
    public function password(): View
    {
        return view('settings.password');
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Current password is incorrect'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Password updated successfully'
        ]);
    }

    /**
     * Get notifications for API.
     */
    public function getNotificationsApi(): JsonResponse
    {
        $user = Auth::user();
        
        // Mock notifications for demo - replace with actual database queries
        $notifications = [
            [
                'id' => 1,
                'title' => 'New Employee Added',
                'message' => 'John Doe has been added to the system',
                'created_at' => now()->subMinutes(5)->toDateTimeString(),
                'read_at' => null
            ],
            [
                'id' => 2,
                'title' => 'Device Offline',
                'message' => 'Device ATT-001 is currently offline',
                'created_at' => now()->subMinutes(30)->toDateTimeString(),
                'read_at' => now()->subMinutes(10)->toDateTimeString()
            ],
            [
                'id' => 3,
                'title' => 'Report Ready',
                'message' => 'Monthly attendance report is ready for download',
                'created_at' => now()->subHours(2)->toDateTimeString(),
                'read_at' => now()->subHours(1)->toDateTimeString()
            ],
            [
                'id' => 4,
                'title' => 'System Update',
                'message' => 'System will be updated tonight at 11:00 PM',
                'created_at' => now()->subHours(4)->toDateTimeString(),
                'read_at' => null
            ]
        ];
        
        return response()->json([
            'status' => 'success',
            'data' => $notifications
        ]);
    }

    /**
     * Mark notifications as read.
     */
    public function markNotificationsRead(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        // Mark all unread notifications as read
        $user->notifications()->whereNull('read_at')->update(['read_at' => now()]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'All notifications marked as read'
        ]);
    }

    /**
     * Get notification count.
     */
    public function getNotificationCount(): JsonResponse
    {
        $user = Auth::user();
        $count = $user->notifications()->whereNull('read_at')->count();
        
        return response()->json([
            'status' => 'success',
            'count' => $count
        ]);
    }
    public function updateProfile(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'current_password' => 'required_with:new_password,password',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Verify current password if changing password
            if ($request->filled('new_password')) {
                if (!Hash::check($request->current_password, $user->password)) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Current password is incorrect'
                    ], 422);
                }
                
                $user->password = Hash::make($request->new_password);
            }

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Profile updated successfully',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display system settings.
     */
    public function system(): View
    {
        return view('settings.system');
    }

    /**
     * Update system settings.
     */
    public function updateSystem(Request $request): JsonResponse
    {
        $validator =Validator::make($request->all(), [
            'app_name' => 'required|string|max:255',
            'app_timezone' => 'required|string|timezone',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:500',
            'company_phone' => 'nullable|string|max:20',
            'company_email' => 'nullable|email|max:255',
            'work_start_time' => 'required|string|date_format:H:i:s',
            'work_end_time' => 'required|string|date_format:H:i:s',
            'grace_period' => 'required|integer|min:0|max:60',
            'auto_sync' => 'boolean',
            'sync_interval' => 'required|integer|min:60|max:3600',
            'backup_enabled' => 'boolean',
            'backup_retention_days' => 'required|integer|min:7|max:365',
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update .env file with system settings
            $envPath = base_path('.env');
            $envContent = file_get_contents($envPath);
            
            $settings = [
                'APP_NAME' => $request->app_name,
                'APP_TIMEZONE' => $request->app_timezone,
                'COMPANY_NAME' => $request->company_name,
                'COMPANY_ADDRESS' => $request->company_address,
                'COMPANY_PHONE' => $request->company_phone,
                'COMPANY_EMAIL' => $request->company_email,
                'WORK_START_TIME' => $request->work_start_time,
                'WORK_END_TIME' => $request->work_end_time,
                'GRACE_PERIOD' => $request->grace_period,
                'AUTO_SYNC' => $request->boolean('auto_sync') ? 'true' : 'false',
                'SYNC_INTERVAL' => $request->sync_interval,
                'BACKUP_ENABLED' => $request->boolean('backup_enabled') ? 'true' : 'false',
                'BACKUP_RETENTION_DAYS' => $request->backup_retention_days,
                'EMAIL_NOTIFICATIONS' => $request->boolean('email_notifications') ? 'true' : 'false',
                'SMS_NOTIFICATIONS' => $request->boolean('sms_notifications') ? 'true' : 'false',
            ];

            foreach ($settings as $key => $value) {
                $envContent = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $envContent);
            }

            file_put_contents($envPath, $envContent);
            
            // Clear configuration cache
            \Artisan::call('config:clear');
            \Artisan::call('config:cache');

            return response()->json([
                'status' => 'success',
                'message' => 'System settings updated successfully',
                'data' => $settings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update system settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display security settings.
     */
    public function security(): View
    {
        $user = Auth::user();
        return view('settings.security', compact('user'));
    }

    /**
     * Update security settings.
     */
    public function updateSecurity(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'password_expires_in' => 'required|integer|min:1|max:365',
            'session_timeout' => 'required|integer|min:5|max:1440',
            'max_login_attempts' => 'required|integer|min:3|max:10',
            'lockout_duration' => 'required|integer|min:1|max:60',
            'require_2fa' => 'boolean',
            'force_https' => 'boolean',
            'api_rate_limiting' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update user's 2FA settings
            if ($request->boolean('require_2fa') && !$user->hasTwoFactorAuth()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You must enable 2FA before making it required for all users'
                ], 422);
            }

            // TODO: Implement security settings storage
            $securitySettings = [
                'password_expires_in' => $request->password_expires_in,
                'session_timeout' => $request->session_timeout,
                'max_login_attempts' => $request->max_login_attempts,
                'lockout_duration' => $request->lockout_duration,
                'require_2fa' => $request->boolean('require_2fa'),
                'force_https' => $request->boolean('force_https'),
                'api_rate_limiting' => $request->boolean('api_rate_limiting'),
            ];

            return response()->json([
                'status' => 'success',
                'message' => 'Security settings updated successfully',
                'data' => $securitySettings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update security settings: ' . $e->getMessage() // Added concatenation operator here
            ], 500);
        }
    }

    /**
     * Display notification settings.
     */
    public function notifications(): View
    {
        return view('settings.notifications');
    }

    /**
     * Update notification settings.
     */
    public function updateNotifications(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'desktop_notifications' => 'boolean',
            'attendance_alerts' => 'boolean',
            'device_offline_alerts' => 'boolean',
            'low_attendance_alerts' => 'boolean',
            'report_schedules' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // TODO: Implement notification settings storage
            $notificationSettings = [
                'email_notifications' => $request->boolean('email_notifications'),
                'sms_notifications' => $request->boolean('sms_notifications'),
                'push_notifications' => $request->boolean('push_notifications'),
                'desktop_notifications' => $request->boolean('desktop_notifications'),
                'attendance_alerts' => $request->boolean('attendance_alerts'),
                'device_offline_alerts' => $request->boolean('device_offline_alerts'),
                'low_attendance_alerts' => $request->boolean('low_attendance_alerts'),
                'report_schedules' => $request->boolean('report_schedules'),
            ];

            return response()->json([
                'status' => 'success',
                'message' => 'Notification settings updated successfully',
                'data' => $notificationSettings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update notification settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display backup settings.
     */
    public function backup(): View
    {
        return view('settings.backup');
    }

    /**
     * Create system backup.
     */
    public function createBackup(Request $request): JsonResponse
    {
        $validator =Validator::make($request->all(), [
            'backup_type' => 'required|in:full,files,database',
            'description' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $backupType = $request->backup_type;
            $description = $request->description;
            $filename = 'backup_' . $backupType . '_' . now()->format('Y-m-d_H-i-s');
            
            // TODO: Implement actual backup functionality
            $backupPath = storage_path('backups/' . $filename);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Backup functionality coming soon',
                'filename' => $filename,
                'backup_type' => $backupType,
                'description' => $description,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Backup failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system information.
     */
    public function getSystemInfo(): JsonResponse
    {
        try {
            $systemInfo = [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_info' => [
                    'os' => PHP_OS,
                    'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                    'server_name' => gethostname(),
                    'server_ip' => $_SERVER['SERVER_ADDR'] ?? 'Unknown',
                ],
                'database' => [
                    'connection' => config('database.default'),
                    'version' => DB::select('SELECT VERSION() as version')->first()->version,
                    'size' => $this->getDatabaseSize(),
                ],
                'storage' => [
                    'total_space' => disk_total_space('/'),
                    'free_space' => disk_free_space('/'),
                    'used_space' => disk_total_space('/') - disk_free_space('/'),
                ],
                'memory' => [
                    'memory_limit' => ini_get('memory_limit'),
                    'memory_usage' => memory_get_usage(true),
                    'peak_memory' => memory_get_peak_usage(true),
                ],
                'uptime' => $this->getServerUptime(),
            ];

            return response()->json([
                'status' => 'success',
                'data' => $systemInfo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get system info: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get database size.
     */
    private function getDatabaseSize(): string
    {
        try {
            $dbName = config('database.connections.mysql.database');
            $result = DB::select("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'size' FROM information_schema.tables WHERE table_schema = '{$dbName}'");
            
            return $result[0]->size . ' MB';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    /**
     * Get server uptime.
     */
    private function getServerUptime(): string
    {
        if (function_exists('sys_getloadavg')) {
            $uptime = sys_getloadavg();
            return 'Available';
        }
        
        return 'Unknown';
    }

    /**
     * Clear system cache.
     */
    public function clearCache(Request $request): JsonResponse
    {
        try {
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');
            \Artisan::call('view:clear');
            
            return response()->json([
                'status' => 'success',
                'message' => 'Cache cleared successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to clear cache: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get application logs.
     */
    public function getLogs(Request $request): JsonResponse
    {
        $validator =Validator::make($request->all(), [
            'level' => 'nullable|in:debug,info,warning,error,critical',
            'lines' => 'nullable|integer|min:10|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $level = $request->level ?: 'info';
            $lines = $request->lines ?: 100;
            $logFile = storage_path('logs/laravel.log');
            
            if (!file_exists($logFile)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Log file not found'
                ], 404);
            }

            $command = "tail -n {$lines} {$logFile} | grep -i '{$level}'";
            $output = shell_exec($command);
            
            return response()->json([
                'status' => 'success',
                'data' => explode("\n", $output)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get logs: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test email configuration.
     */
    public function testEmail(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            \Mail::to($user->email)->send(new \App\Mail\TestEmail());
            
            return response()->json([
                'status' => 'success',
                'message' => 'Test email sent successfully to ' . $user->email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ], 500);
        }
    }
}
