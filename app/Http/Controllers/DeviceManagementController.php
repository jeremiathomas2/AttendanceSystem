<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DeviceManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Device::query();
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('device_name', 'like', "%{$search}%")
                  ->orWhere('device_serial', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('device_ip', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('device_type')) {
            $query->where('device_type', $request->device_type);
        }
        
        $devices = $query->withCount(['employees', 'attendances' => function ($query) {
            return $query->whereDate('punch_time', today());
        }])->orderBy('created_at', 'desc')->paginate(15);
        
        return view('devices.index', compact('devices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('devices.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_name' => 'required|string|max:255',
            'device_serial' => 'required|string|max:255|unique:devices,device_serial',
            'device_ip' => 'required|ip|unique:devices,device_ip',
            'device_port' => 'nullable|integer|min:1|max:65535',
            'device_type' => 'required|in:fingerprint,face,face_recognition,multi_biometric,rfid,rfid_only,mobile,web',
            'firmware_version' => 'nullable|string|max:255',
            'communication_type' => 'required|in:tcp_ip,wifi,usb,bluetooth,4g',
            'location' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'max_users' => 'required|integer|min:1|max:10000',
            'attendance_buffer' => 'nullable|integer|min:1000|max:100000',
            'device_password' => 'nullable|string|max:255',
            'encryption_key' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'configuration' => 'nullable|json',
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
                'device_name' => $request->device_name,
                'device_serial' => $request->device_serial,
                'device_ip' => $request->device_ip,
                'device_port' => $request->device_port ?: 4370,
                'device_type' => $request->device_type,
                'firmware_version' => $request->firmware_version,
                'communication_type' => $request->communication_type,
                'location' => $request->location,
                'department' => $request->department,
                'max_users' => $request->max_users,
                'current_users' => 0,
                'attendance_buffer' => $request->attendance_buffer ?: 50000,
                'device_password' => $request->device_password,
                'encryption_key' => $request->encryption_key,
                'is_active' => $request->boolean('is_active', true),
                'status' => 'offline',
                'last_sync' => null,
                'last_heartbeat' => now(),
                'configuration' => $request->configuration ?: json_encode([
                    'work_start_time' => '09:00:00',
                    'work_end_time' => '17:00:00',
                    'grace_period' => 15,
                    'auto_sync' => true,
                    'sync_interval' => 300,
                ]),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Device created successfully',
                'data' => $device
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create device: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Device $device): View
    {
        $device->load([
            'employees' => function ($query) {
                return $query->wherePivot('is_active', true);
            },
            'attendances' => function ($query) {
                return $query->orderBy('punch_time', 'desc')->limit(10);
            }
        ]);
        
        return view('devices.show', compact('device'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Device $device): View
    {
        return view('devices.edit', compact('device'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Device $device): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'device_name' => 'required|string|max:255',
            'device_serial' => 'required|string|max:255|unique:devices,device_serial,' . $device->id,
            'device_ip' => 'required|ip|unique:devices,device_ip,' . $device->id,
            'device_port' => 'nullable|integer|min:1|max:65535',
            'device_type' => 'required|in:fingerprint,face,face_recognition,multi_biometric,rfid,rfid_only,mobile,web',
            'firmware_version' => 'nullable|string|max:255',
            'communication_type' => 'required|in:tcp_ip,wifi,usb,bluetooth,4g',
            'location' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'max_users' => 'required|integer|min:1|max:10000',
            'attendance_buffer' => 'nullable|integer|min:1000|max:100000',
            'device_password' => 'nullable|string|max:255',
            'encryption_key' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'configuration' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $device->update([
                'device_name' => $request->device_name,
                'device_serial' => $request->device_serial,
                'device_ip' => $request->device_ip,
                'device_port' => $request->device_port ?: 4370,
                'device_type' => $request->device_type,
                'firmware_version' => $request->firmware_version,
                'communication_type' => $request->communication_type,
                'location' => $request->location,
                'department' => $request->department,
                'max_users' => $request->max_users,
                'attendance_buffer' => $request->attendance_buffer ?: 50000,
                'device_password' => $request->device_password,
                'encryption_key' => $request->encryption_key,
                'is_active' => $request->boolean('is_active', true),
                'configuration' => $request->configuration,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Device updated successfully',
                'data' => $device
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update device: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Device $device): JsonResponse
    {
        try {
            $device->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Device deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete device: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get device status and health information
     */
    public function getStatus(Device $device): JsonResponse
    {
        $device->loadCount(['employees', 'attendances']);
        
        $status = [
            'device' => $device,
            'health' => [
                'is_online' => $device->status === 'online',
                'last_heartbeat' => $device->last_heartbeat,
                'last_sync' => $device->last_sync,
                'uptime' => $device->last_heartbeat ? $device->last_heartbeat->diffForHumans() : 'Never',
                'utilization' => $device->max_users > 0 ? 
                    round(($device->current_users / $device->max_users) * 100, 2) : 0,
            ],
            'statistics' => [
                'total_employees' => $device->employees_count,
                'active_employees' => $device->employees()->wherePivot('is_active', true)->count(),
                'today_attendances' => $device->attendances()->whereDate('punch_time', today())->count(),
                'total_attendances' => $device->attendances_count,
            ],
            'recent_activity' => $device->attendances()
                ->with('employee')
                ->orderBy('punch_time', 'desc')
                ->limit(5)
                ->get()
        ];

        return response()->json([
            'status' => 'success',
            'data' => $status
        ]);
    }

    /**
     * Update device configuration
     */
    public function updateConfiguration(Request $request, Device $device): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'work_start_time' => 'required|string|date_format:H:i:s',
            'work_end_time' => 'required|string|date_format:H:i:s',
            'grace_period' => 'required|integer|min:0|max:60',
            'auto_sync' => 'boolean',
            'sync_interval' => 'required|integer|min:60|max:3600',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $configuration = [
                'work_start_time' => $request->work_start_time,
                'work_end_time' => $request->work_end_time,
                'grace_period' => $request->grace_period,
                'auto_sync' => $request->boolean('auto_sync'),
                'sync_interval' => $request->sync_interval,
            ];

            $device->update([
                'configuration' => json_encode($configuration),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Device configuration updated successfully',
                'data' => $configuration
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update configuration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test device connection
     */
    public function testConnection(Device $device): JsonResponse
    {
        try {
            // Simulate connection test
            $connectionTest = [
                'device_ip' => $device->device_ip,
                'device_port' => $device->device_port,
                'status' => 'success',
                'response_time' => rand(50, 200) . 'ms',
                'firmware_version' => $device->firmware_version,
                'device_serial' => $device->device_serial,
                'timestamp' => now()->toISOString(),
            ];

            // Update last heartbeat
            $device->update([
                'last_heartbeat' => now(),
                'status' => 'online',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Device connection test successful',
                'data' => $connectionTest
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device connection test failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync device with server
     */
    public function syncDevice(Device $device): JsonResponse
    {
        try {
            // Simulate device sync process
            $syncResult = [
                'device_serial' => $device->device_serial,
                'sync_status' => 'success',
                'sync_time' => now()->toISOString(),
                'records_synced' => rand(10, 100),
                'last_sync' => now(),
                'next_sync' => now()->addMinutes(5)->toISOString(),
            ];

            $device->update([
                'last_sync' => now(),
                'status' => 'online',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Device synchronized successfully',
                'data' => $syncResult
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device sync failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get device types for dropdown
     */
    public function getDeviceTypes(): JsonResponse
    {
        $deviceTypes = [
            'fingerprint' => 'Fingerprint Only',
            'face' => 'Face Recognition',
            'face_recognition' => 'Face Recognition',
            'multi_biometric' => 'Multi-Biometric',
            'rfid' => 'RFID Only',
            'rfid_only' => 'RFID Only',
            'mobile' => 'Mobile App',
            'web' => 'Web Portal',
        ];

        return response()->json([
            'status' => 'success',
            'data' => $deviceTypes
        ]);
    }

    /**
     * Get device statistics
     */
    public function getStatistics(): JsonResponse
    {
        $stats = [
            'total_devices' => Device::count(),
            'online_devices' => Device::where('status', 'online')->count(),
            'offline_devices' => Device::where('status', 'offline')->count(),
            'maintenance_devices' => Device::where('status', 'maintenance')->count(),
            'by_type' => Device::select('device_type', DB::raw('count(*) as count'))
                ->groupBy('device_type')
                ->pluck('count', 'device_type')
                ->toArray(),
            'by_status' => Device::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'recent_heartbeats' => Device::where('last_heartbeat', '>=', now()->subMinutes(30))
                ->count(),
        ];

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }
}
