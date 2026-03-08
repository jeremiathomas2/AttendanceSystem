<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function profile()
    {
        return view('settings.profile');
    }

    public function devices()
    {
        return view('settings.devices');
    }

    public function reports()
    {
        return view('settings.reports');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();
        $user->update($request->only(['name', 'email', 'phone', 'department']));

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully'
        ]);
    }

    public function getDevices()
    {
        // Mock data for demonstration
        $devices = [
            [
                'id' => 1,
                'device_name' => 'Main Entrance',
                'device_type' => 'fingerprint',
                'location' => 'Front Door',
                'status' => 'online',
                'last_sync' => '2 mins ago',
                'ip_address' => '192.168.1.100'
            ],
            [
                'id' => 2,
                'device_name' => 'Back Office',
                'device_type' => 'face',
                'location' => 'Office Area',
                'status' => 'online',
                'last_sync' => '5 mins ago',
                'ip_address' => '192.168.1.101'
            ],
            [
                'id' => 3,
                'device_name' => 'Warehouse',
                'device_type' => 'rfid',
                'location' => 'Warehouse',
                'status' => 'offline',
                'last_sync' => '2 hours ago',
                'ip_address' => '192.168.1.102'
            ]
        ];

        return response()->json([
            'status' => 'success',
            'data' => $devices
        ]);
    }

    public function addDevice(Request $request)
    {
        $request->validate([
            'device_name' => 'required|string|max:255',
            'device_type' => 'required|in:fingerprint,face,rfid',
            'location' => 'required|string|max:255',
            'ip_address' => 'nullable|ip'
        ]);

        // Mock device creation
        $device = [
            'id' => rand(1000, 9999),
            'device_name' => $request->device_name,
            'device_type' => $request->device_type,
            'location' => $request->location,
            'status' => 'offline',
            'last_sync' => 'Never',
            'ip_address' => $request->ip_address
        ];

        return response()->json([
            'status' => 'success',
            'message' => 'Device added successfully',
            'data' => $device
        ]);
    }

    public function updateDevice(Request $request, $id)
    {
        $request->validate([
            'device_name' => 'required|string|max:255',
            'device_type' => 'required|in:fingerprint,face,rfid',
            'location' => 'required|string|max:255',
            'ip_address' => 'nullable|ip'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Device updated successfully'
        ]);
    }

    public function deleteDevice($id)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Device deleted successfully'
        ]);
    }

    public function saveReportSettings(Request $request)
    {
        $request->validate([
            'default_date_range' => 'required|string',
            'export_format' => 'required|string|in:pdf,excel,csv',
            'include_employee_details' => 'boolean',
            'include_attendance_times' => 'boolean',
            'include_department_info' => 'boolean',
            'include_device_info' => 'boolean',
            'daily_report_time' => 'nullable|string',
            'weekly_report_day' => 'nullable|string',
            'weekly_report_time' => 'nullable|string',
            'email_recipients' => 'nullable|string'
        ]);

        // Save settings to database or config
        // This is a mock implementation

        return response()->json([
            'status' => 'success',
            'message' => 'Report settings saved successfully'
        ]);
    }
}
