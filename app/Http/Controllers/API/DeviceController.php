<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DeviceController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_serial' => 'required|string|unique:devices',
            'device_name' => 'required|string',
            'device_ip' => 'required|ip|unique:devices',
            'device_type' => 'required|in:fingerprint,face_recognition,multi_biometric,rfid_only,mobile,web',
            'communication_type' => 'required|in:tcp_ip,wifi,usb,bluetooth,4g',
            'location' => 'required|string',
            'firmware_version' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $device = Device::create([
                'device_serial' => $request->device_serial,
                'device_name' => $request->device_name,
                'device_ip' => $request->device_ip,
                'device_type' => $request->device_type,
                'communication_type' => $request->communication_type,
                'location' => $request->location,
                'firmware_version' => $request->firmware_version,
                'status' => 'online',
                'last_sync' => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Device registered successfully',
                'data' => [
                    'device_id' => $device->id,
                    'device_serial' => $device->device_serial,
                    'registration_time' => $device->created_at,
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('Device registration failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Device registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function heartbeat(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_serial' => 'required|string',
            'device_ip' => 'required|ip',
            'status' => 'required|in:online,offline,maintenance,error',
            'current_users' => 'nullable|integer|min:0',
            'attendance_buffer' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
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
                'last_sync' => now(),
                'current_users' => $request->current_users ?? $device->current_users,
                'attendance_buffer' => $request->attendance_buffer ?? $device->attendance_buffer,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Heartbeat received',
                'data' => [
                    'device_id' => $device->id,
                    'last_sync' => $device->last_sync,
                    'server_time' => now(),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Heartbeat processing failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Heartbeat processing failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function syncUsers(Request $request): JsonResponse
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
            ], 400);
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
            $successCount = 0;
            $errorCount = 0;

            foreach ($request->users as $userData) {
                try {
                    $employee = Employee::where('employee_id', $userData['employee_id'])->first();
                    
                    if (!$employee) {
                        $syncResults[] = [
                            'employee_id' => $userData['employee_id'],
                            'status' => 'error',
                            'message' => 'Employee not found'
                        ];
                        $errorCount++;
                        continue;
                    }

                    switch ($userData['action']) {
                        case 'add':
                        case 'update':
                            $device->employees()->syncWithoutDetaching([
                                $employee->id => [
                                    'device_user_id' => $userData['device_user_id'],
                                    'assigned_at' => now()
                                ]
                            ]);
                            $syncResults[] = [
                                'employee_id' => $userData['employee_id'],
                                'status' => 'success',
                                'message' => 'User synchronized successfully'
                            ];
                            $successCount++;
                            break;
                            
                        case 'delete':
                            $device->employees()->detach($employee->id);
                            $syncResults[] = [
                                'employee_id' => $userData['employee_id'],
                                'status' => 'success',
                                'message' => 'User removed from device'
                            ];
                            $successCount++;
                            break;
                    }

                } catch (\Exception $e) {
                    $syncResults[] = [
                        'employee_id' => $userData['employee_id'],
                        'status' => 'error',
                        'message' => $e->getMessage()
                    ];
                    $errorCount++;
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User synchronization completed',
                'data' => [
                    'total_processed' => count($request->users),
                    'success_count' => $successCount,
                    'error_count' => $errorCount,
                    'results' => $syncResults,
                    'sync_time' => now(),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('User synchronization failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'User synchronization failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function pushAttendance(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_serial' => 'required|string',
            'attendances' => 'required|array|min:1',
            'attendances.*.employee_id' => 'required|string',
            'attendances.*.punch_time' => 'required|date',
            'attendances.*.punch_type' => 'required|in:check_in,check_out,break_in,break_out,overtime_in,overtime_out',
            'attendances.*.verification_type' => 'required|in:fingerprint,face,rfid,password',
            'attendances.*.device_ip' => 'nullable|ip',
            'attendances.*.location' => 'nullable|string',
            'attendances.*.latitude' => 'nullable|numeric|between:-90,90',
            'attendances.*.longitude' => 'nullable|numeric|between:-180,180',
            'attendances.*.work_code' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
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
            $successCount = 0;
            $errorCount = 0;

            foreach ($request->attendances as $attendanceData) {
                try {
                    $employee = Employee::where('employee_id', $attendanceData['employee_id'])->first();
                    
                    if (!$employee) {
                        $attendanceResults[] = [
                            'employee_id' => $attendanceData['employee_id'],
                            'punch_time' => $attendanceData['punch_time'],
                            'status' => 'error',
                            'message' => 'Employee not found'
                        ];
                        $errorCount++;
                        continue;
                    }

                    $attendance = Attendance::create([
                        'employee_id' => $employee->id,
                        'device_id' => $device->id,
                        'punch_time' => Carbon::parse($attendanceData['punch_time']),
                        'punch_type' => $attendanceData['punch_type'],
                        'verification_type' => $attendanceData['verification_type'],
                        'device_ip' => $attendanceData['device_ip'] ?? $request->ip(),
                        'location' => $attendanceData['location'] ?? $device->location,
                        'latitude' => $attendanceData['latitude'],
                        'longitude' => $attendanceData['longitude'],
                        'work_code' => $attendanceData['work_code'],
                        'sync_status' => 'synced',
                    ]);

                    $attendanceResults[] = [
                        'employee_id' => $attendanceData['employee_id'],
                        'punch_time' => $attendanceData['punch_time'],
                        'status' => 'success',
                        'message' => 'Attendance recorded successfully',
                        'attendance_id' => $attendance->id
                    ];
                    $successCount++;

                } catch (\Exception $e) {
                    $attendanceResults[] = [
                        'employee_id' => $attendanceData['employee_id'],
                        'punch_time' => $attendanceData['punch_time'],
                        'status' => 'error',
                        'message' => $e->getMessage()
                    ];
                    $errorCount++;
                }
            }

            $device->update(['last_sync' => now()]);

            return response()->json([
                'status' => 'success',
                'message' => 'Attendance data processed',
                'data' => [
                    'total_processed' => count($request->attendances),
                    'success_count' => $successCount,
                    'error_count' => $errorCount,
                    'results' => $attendanceResults,
                    'sync_time' => now(),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Attendance synchronization failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Attendance synchronization failed',
                'error' => $e->getMessage()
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
            ], 400);
        }

        try {
            $device = Device::with(['employees' => function($query) {
                $query->select('employees.id', 'employees.employee_id', 'employees.first_name', 'employees.last_name');
            }])->where('device_serial', $request->device_serial)->first();
            
            if (!$device) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Device not found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Device information retrieved',
                'data' => [
                    'device' => [
                        'id' => $device->id,
                        'device_serial' => $device->device_serial,
                        'device_name' => $device->device_name,
                        'device_ip' => $device->device_ip,
                        'device_type' => $device->device_type,
                        'location' => $device->location,
                        'status' => $device->status,
                        'max_users' => $device->max_users,
                        'current_users' => $device->current_users,
                        'last_sync' => $device->last_sync,
                    ],
                    'employees' => $device->employees->map(function($employee) {
                        return [
                            'employee_id' => $employee->employee_id,
                            'name' => $employee->first_name . ' ' . $employee->last_name,
                        ];
                    }),
                    'server_time' => now(),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Get device info failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve device information',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
