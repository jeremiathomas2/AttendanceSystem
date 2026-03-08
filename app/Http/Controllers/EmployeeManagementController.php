<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Device;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Str;

class EmployeeManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Employee::query();
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        
        if ($request->filled('status')) {
            $query->where('employment_status', $request->status);
        }
        
        $employees = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $devices = Device::where('is_active', true)->get();
        return view('employees.create', compact('devices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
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
            'fingerprint_template' => 'nullable|json',
            'face_template' => 'nullable|json',
            'rfid_card' => 'nullable|string|max:255|unique:employees,rfid_card',
            'device_user_id' => 'nullable|string|max:255',
            'is_active' => 'boolean',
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
                'fingerprint_template' => $request->fingerprint_template,
                'face_template' => $request->face_template,
                'rfid_card' => $request->rfid_card ?: 'RFID' . Str::pad(Employee::count() + 1, 8, '0', STR_PAD_LEFT),
                'device_user_id' => $request->device_user_id ?: (Employee::count() + 1),
                'is_active' => $request->boolean('is_active', true),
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
     * Display the specified resource.
     */
    public function show(Employee $employee): View
    {
        $employee->load(['devices', 'attendances' => function ($query) {
            return $query->orderBy('punch_time', 'desc')->limit(10);
        }]);
        
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee): View
    {
        $devices = Device::where('is_active', true)->get();
        return view('employees.edit', compact('employee', 'devices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|string|max:50|unique:employees,employee_id,' . $employee->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'hire_date' => 'required|date',
            'employment_status' => 'required|in:active,terminated,suspended,on_leave',
            'work_schedule' => 'required|in:regular,flexible,shift',
            'fingerprint_template' => 'nullable|json',
            'face_template' => 'nullable|json',
            'rfid_card' => 'nullable|string|max:255|unique:employees,rfid_card,' . $employee->id,
            'device_user_id' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $employee->update([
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
                'fingerprint_template' => $request->fingerprint_template,
                'face_template' => $request->face_template,
                'rfid_card' => $request->rfid_card,
                'device_user_id' => $request->device_user_id,
                'is_active' => $request->boolean('is_active', true),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Employee updated successfully',
                'data' => $employee
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update employee: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee): JsonResponse
    {
        try {
            $employee->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Employee deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete employee: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employee details for API
     */
    public function getDetails(Employee $employee): JsonResponse
    {
        $employee->load([
            'attendances' => function ($query) {
                return $query->orderBy('punch_time', 'desc')->limit(50);
            },
            'devices' => function ($query) {
                return $query->where('is_active', true);
            }
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $employee
        ]);
    }

    /**
     * Assign employee to devices
     */
    public function assignDevices(Request $request, Employee $employee): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'devices' => 'required|array',
            'devices.*' => 'required|exists:devices,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $deviceIds = $request->devices;
            $employee->devices()->sync($deviceIds);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Employee assigned to devices successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to assign devices: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employee attendance records
     */
    public function getAttendance(Request $request, Employee $employee): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'punch_type' => 'nullable|in:check_in,check_out,overtime_start,overtime_end',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $query = $employee->attendances()->with('device');
        
        if ($request->filled('start_date')) {
            $query->whereDate('punch_time', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('punch_time', '<=', $request->end_date);
        }
        
        if ($request->filled('punch_type')) {
            $query->where('punch_type', $request->punch_type);
        }
        
        $attendances = $query->orderBy('punch_time', 'desc')->paginate(20);
        
        return response()->json([
            'status' => 'success',
            'data' => $attendances
        ]);
    }

    /**
     * Bulk operations on employees
     */
    public function bulkImport(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv,xlsx',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // TODO: Implement CSV/Excel import logic
        return response()->json([
            'status' => 'success',
            'message' => 'Bulk import functionality coming soon'
        ]);
    }

    /**
     * Get departments list for dropdown
     */
    public function getDepartments(): JsonResponse
    {
        $departments = Employee::select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return response()->json([
            'status' => 'success',
            'data' => $departments
        ]);
    }

    /**
     * Get positions list for dropdown
     */
    public function getPositions(): JsonResponse
    {
        $positions = Employee::select('position')
            ->distinct()
            ->orderBy('position')
            ->pluck('position');

        return response()->json([
            'status' => 'success',
            'data' => $positions
        ]);
    }
}
