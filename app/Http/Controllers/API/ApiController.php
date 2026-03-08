<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Device;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
    /**
     * Device API endpoints
     */
    public function registerDevice(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_serial' => 'required|string|max:255|unique:devices,device_serial',
            'device_name' => 'required|string|max:255',
            'device_ip' => 'required|ip',
            'device_type' => 'required|in:fingerprint,face,rfid,multi_biometric',
            'location' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'firmware_version' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $device = Device::create([
                'device_serial' => $request->device_serial,
                'device_name' => $request->device_name,
                'device_ip' => $request->device_ip,
                'device_type' => $request->device_type,
                'location' => $request->location,
                'model' => $request->model,
                'firmware_version' => $request->firmware_version,
                'status' => 'online',
                'last_heartbeat' => now(),
                'configuration' => json_encode([
                    'work_start_time' => '09:00:00',
                    'work_end_time' => '17:00:00',
                    'grace_period' => 15,
                    'auto_sync' => true,
                    'sync_interval' => 300,
                ]),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Device registered successfully',
                'data' => $device
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to register device: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deviceHeartbeat(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_serial' => 'required|string',
            'status' => 'required|in:online,offline,maintenance',
            'firmware_version' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $device = Device::where('device_serial', $request->device_serial)->first();
            
            if (!$device) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Device not found'
                ], 404);
            }

            $device->update([
                'status' => $request->status,
                'last_heartbeat' => now(),
                'firmware_version' => $request->firmware_version ?? $device->firmware_version,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Heartbeat received',
                'data' => [
                    'device_id' => $device->id,
                    'last_heartbeat' => $device->last_heartbeat,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to process heartbeat: ' . $e->getMessage()
            ], 500);
        }
    }

    public function syncUsersToDevice(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_serial' => 'required|string',
            'users' => 'required|array|min:1',
            'users.*.employee_id' => 'required|string',
            'users.*.device_user_id' => 'required|string',
            'users.*.action' => 'required|in:add,update,delete',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $device = Device::where('device_serial', $request->device_serial)->first();
            
            if (!$device) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Device not found'
                ], 404);
            }

            $syncResults = [];
            $users = $request->users;

            foreach ($users as $userData) {
                $employee = Employee::where('employee_id', $userData['employee_id'])->first();
                
                if (!$employee) {
                    $syncResults[] = [
                        'employee_id' => $userData['employee_id'],
                        'status' => 'error',
                        'message' => 'Employee not found'
                    ];
                    continue;
                }

                switch ($userData['action']) {
                    case 'add':
                    case 'update':
                        $device->employees()->syncWithoutDetaching([
                            $employee->id => [
                                'device_user_id' => $userData['device_user_id'],
                                'enrollment_date' => now(),
                                'is_active' => true,
                            ]
                        ]);
                        $syncResults[] = [
                            'employee_id' => $userData['employee_id'],
                            'status' => 'success',
                            'message' => 'User synced successfully'
                        ];
                        break;
                    
                    case 'delete':
                        $device->employees()->detach($employee->id);
                        $syncResults[] = [
                            'employee_id' => $userData['employee_id'],
                            'status' => 'success',
                            'message' => 'User removed from device'
                        ];
                        break;
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User synchronization completed',
                'data' => $syncResults
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to sync users: ' . $e->getMessage()
            ], 500);
        }
    }

    public function pushAttendanceData(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_serial' => 'required|string',
            'attendances' => 'required|array|min:1',
            'attendances.*.employee_id' => 'required|string',
            'attendances.*.punch_time' => 'required|date_format:Y-m-d H:i:s',
            'attendances.*.punch_type' => 'required|in:check_in,check_out,overtime_start,overtime_end',
            'attendances.*.verification_type' => 'required|in:fingerprint,face,rfid,password,mobile',
            'attendances.*.location' => 'nullable|string',
            'attendances.*.latitude' => 'nullable|numeric',
            'attendances.*.longitude' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $device = Device::where('device_serial', $request->device_serial)->first();
            
            if (!$device) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Device not found'
                ], 404);
            }

            $attendanceResults = [];
            $attendances = $request->attendances;

            DB::beginTransaction();
            
            try {
                foreach ($attendances as $attendanceData) {
                    $employee = Employee::where('employee_id', $attendanceData['employee_id'])->first();
                    
                    if (!$employee) {
                        $attendanceResults[] = [
                            'employee_id' => $attendanceData['employee_id'],
                            'status' => 'error',
                            'message' => 'Employee not found'
                        ];
                        continue;
                    }

                    // Check for late arrival or early checkout
                    $punchTime = Carbon::parse($attendanceData['punch_time']);
                    $isException = false;
                    $exceptionReason = null;

                    if ($attendanceData['punch_type'] === 'check_in') {
                        $workStartTime = Carbon::parse($punchTime->format('Y-m-d') . ' 09:00:00');
                        if ($punchTime->gt($workStartTime->addMinutes(15))) {
                            $isException = true;
                            $exceptionReason = 'Late Arrival';
                        }
                    } elseif ($attendanceData['punch_type'] === 'check_out') {
                        $workEndTime = Carbon::parse($punchTime->format('Y-m-d') . ' 17:00:00');
                        if ($punchTime->lt($workEndTime)) {
                            $isException = true;
                            $exceptionReason = 'Early Checkout';
                        }
                    }

                    $attendance = Attendance::create([
                        'employee_id' => $employee->id,
                        'device_id' => $device->id,
                        'punch_time' => $punchTime,
                        'punch_type' => $attendanceData['punch_type'],
                        'verification_type' => $attendanceData['verification_type'],
                        'location' => $attendanceData['location'] ?? $device->location,
                        'device_serial' => $device->device_serial,
                        'ip_address' => $device->device_ip,
                        'latitude' => $attendanceData['latitude'] ?? null,
                        'longitude' => $attendanceData['longitude'] ?? null,
                        'is_exception' => $isException,
                        'exception_reason' => $exceptionReason,
                    ]);

                    $attendanceResults[] = [
                        'employee_id' => $attendanceData['employee_id'],
                        'attendance_id' => $attendance->id,
                        'status' => 'success',
                        'message' => 'Attendance recorded successfully'
                    ];
                }

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Attendance data processed successfully',
                    'data' => $attendanceResults
                ]);
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to process attendance data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDeviceInfo(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_serial' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $device = Device::with(['employees' => function ($query) {
                $query->wherePivot('is_active', true);
            }])->where('device_serial', $request->device_serial)->first();
            
            if (!$device) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Device not found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $device
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get device info: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Employee API endpoints
     */
    public function getEmployees(Request $request): JsonResponse
    {
        try {
            $query = Employee::query();
            
            // Apply filters
            if ($request->filled('department')) {
                $query->where('department', $request->department);
            }
            
            if ($request->filled('is_active')) {
                $query->where('is_active', $request->boolean('is_active'));
            }
            
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('employee_id', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            $employees = $query->paginate($request->input('per_page', 15));

            return response()->json([
                'status' => 'success',
                'data' => $employees
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch employees: ' . $e->getMessage()
            ], 500);
        }
    }

    public function createEmployee(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|string|max:50|unique:employees,employee_id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'required|date',
            'employment_status' => 'required|in:active,terminated,suspended,on_leave',
            'work_schedule' => 'required|in:regular,flexible,shift',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $employee = Employee::create([
                'employee_id' => $request->employee_id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'department' => $request->department,
                'position' => $request->position,
                'salary' => $request->salary,
                'hire_date' => $request->hire_date,
                'employment_status' => $request->employment_status,
                'work_schedule' => $request->work_schedule,
                'rfid_card' => 'RFID' . str_pad(Employee::count() + 1, 8, '0', STR_PAD_LEFT),
                'device_user_id' => Employee::count() + 1,
                'is_active' => true,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Employee created successfully',
                'data' => $employee
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create employee: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Attendance API endpoints
     */
    public function getAttendances(Request $request): JsonResponse
    {
        try {
            $query = Attendance::with(['employee', 'device']);
            
            // Apply filters
            if ($request->filled('employee_id')) {
                $query->whereHas('employee', function ($q) use ($request) {
                    $q->where('employee_id', $request->employee_id);
                });
            }
            
            if ($request->filled('device_serial')) {
                $query->where('device_serial', $request->device_serial);
            }
            
            if ($request->filled('punch_type')) {
                $query->where('punch_type', $request->punch_type);
            }
            
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('punch_time', [
                    Carbon::parse($request->start_date),
                    Carbon::parse($request->end_date)
                ]);
            }
            
            if ($request->filled('is_exception')) {
                $query->where('is_exception', $request->boolean('is_exception'));
            }

            $attendances = $query->orderBy('punch_time', 'desc')
                ->paginate($request->input('per_page', 20));

            return response()->json([
                'status' => 'success',
                'data' => $attendances
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch attendances: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * System status endpoint
     */
    public function getSystemStatus(): JsonResponse
    {
        try {
            $status = [
                'system' => [
                    'status' => 'online',
                    'version' => config('app.version', '1.0.0'),
                    'laravel_version' => app()->version(),
                    'php_version' => PHP_VERSION,
                    'timezone' => config('app.timezone'),
                    'timestamp' => now()->toISOString(),
                ],
                'database' => [
                    'status' => 'connected',
                    'connection' => config('database.default'),
                ],
                'statistics' => [
                    'total_employees' => Employee::count(),
                    'active_employees' => Employee::where('is_active', true)->count(),
                    'total_devices' => Device::count(),
                    'online_devices' => Device::where('status', 'online')->count(),
                    'total_attendances' => Attendance::count(),
                    'today_attendances' => Attendance::whereDate('punch_time', today())->count(),
                ],
            ];

            return response()->json([
                'status' => 'success',
                'data' => $status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get system status: ' . $e->getMessage()
            ], 500);
        }
    }
}
