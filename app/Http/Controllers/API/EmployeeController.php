<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'department' => 'nullable|string',
            'status' => 'nullable|in:active,inactive,suspended,terminated',
            'is_active' => 'nullable|boolean',
            'search' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $query = Employee::query();

            if ($request->department) {
                $query->byDepartment($request->department);
            }

            if ($request->status) {
                $query->where('status', $request->status);
            }

            if ($request->has('is_active')) {
                $query->where('is_active', $request->boolean('is_active'));
            }

            if ($request->search) {
                $searchTerm = '%' . $request->search . '%';
                $query->where(function($q) use ($searchTerm) {
                    $q->where('first_name', 'like', $searchTerm)
                      ->orWhere('last_name', 'like', $searchTerm)
                      ->orWhere('employee_id', 'like', $searchTerm)
                      ->orWhere('email', 'like', $searchTerm);
                });
            }

            $perPage = $request->per_page ?? 50;
            $employees = $query->orderBy('last_name', 'asc')->paginate($perPage);

            return response()->json([
                'status' => 'success',
                'message' => 'Employees retrieved successfully',
                'data' => [
                    'employees' => $employees->items(),
                    'pagination' => [
                        'current_page' => $employees->currentPage(),
                        'per_page' => $employees->perPage(),
                        'total' => $employees->total(),
                        'last_page' => $employees->lastPage(),
                        'from' => $employees->firstItem(),
                        'to' => $employees->lastItem(),
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve employees',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|string|unique:employees',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees',
            'phone' => 'nullable|string|max:20',
            'department' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'rfid_card' => 'nullable|string|unique:employees',
            'password' => 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $employeeData = $request->only([
                'employee_id', 'first_name', 'last_name', 'email', 'phone',
                'department', 'position', 'hire_date', 'rfid_card'
            ]);

            $employeeData['status'] = 'active';
            $employeeData['is_active'] = true;

            if ($request->password) {
                $employeeData['password'] = Hash::make($request->password);
            }

            $employee = Employee::create($employeeData);

            return response()->json([
                'status' => 'success',
                'message' => 'Employee created successfully',
                'data' => [
                    'employee' => $employee->fresh(),
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create employee',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Employee $employee): JsonResponse
    {
        try {
            $employee->load(['devices' => function($query) {
                $query->select('devices.id', 'device_name', 'device_type', 'location', 'status');
            }]);

            return response()->json([
                'status' => 'success',
                'message' => 'Employee retrieved successfully',
                'data' => [
                    'employee' => $employee,
                    'attendance_status' => $employee->attendance_status,
                    'today_work_hours' => $employee->total_work_hours_today,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve employee',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Employee $employee): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'status' => 'nullable|in:active,inactive,suspended,terminated',
            'rfid_card' => 'nullable|string|unique:employees,rfid_card,' . $employee->id,
            'is_active' => 'nullable|boolean',
            'password' => 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $updateData = $request->only([
                'first_name', 'last_name', 'email', 'phone', 'department',
                'position', 'hire_date', 'status', 'rfid_card', 'is_active'
            ]);

            if ($request->password) {
                $updateData['password'] = Hash::make($request->password);
            }

            $employee->update($updateData);

            return response()->json([
                'status' => 'success',
                'message' => 'Employee updated successfully',
                'data' => [
                    'employee' => $employee->fresh(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update employee',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Employee $employee): JsonResponse
    {
        try {
            $employee->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Employee deleted successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete employee',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function attendances(Request $request, Employee $employee): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'punch_type' => 'nullable|in:check_in,check_out,break_in,break_out,overtime_in,overtime_out',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $query = $employee->attendances()->with(['device:id,device_name,location']);

            if ($request->start_date) {
                $query->whereDate('punch_time', '>=', $request->start_date);
            }

            if ($request->end_date) {
                $query->whereDate('punch_time', '<=', $request->end_date);
            }

            if ($request->punch_type) {
                $query->where('punch_type', $request->punch_type);
            }

            $perPage = $request->per_page ?? 50;
            $attendances = $query->orderBy('punch_time', 'desc')->paginate($perPage);

            return response()->json([
                'status' => 'success',
                'message' => 'Employee attendances retrieved successfully',
                'data' => [
                    'employee' => [
                        'id' => $employee->id,
                        'employee_id' => $employee->employee_id,
                        'name' => $employee->full_name,
                        'department' => $employee->department,
                    ],
                    'attendances' => $attendances->items(),
                    'pagination' => [
                        'current_page' => $attendances->currentPage(),
                        'per_page' => $attendances->perPage(),
                        'total' => $attendances->total(),
                        'last_page' => $attendances->lastPage(),
                        'from' => $attendances->firstItem(),
                        'to' => $attendances->lastItem(),
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve employee attendances',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function enrollBiometric(Request $request, Employee $employee): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'biometric_type' => 'required|in:fingerprint,face',
            'template_data' => 'required|array',
            'template_data.template' => 'required|string',
            'template_data.quality' => 'nullable|integer|min:0|max:100',
            'template_data.enrollment_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $templateField = $request->biometric_type . '_template';
            
            $employee->update([
                $templateField => array_merge($request->template_data, [
                    'enrolled_at' => now(),
                    'enrolled_by' => auth()->id() ?? 'system',
                ])
            ]);

            return response()->json([
                'status' => 'success',
                'message' => ucfirst($request->biometric_type) . ' template enrolled successfully',
                'data' => [
                    'employee_id' => $employee->employee_id,
                    'biometric_type' => $request->biometric_type,
                    'enrolled_at' => now(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to enroll biometric template',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
