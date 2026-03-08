<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AttendanceManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Attendance::with(['employee', 'device']);
        
        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('punch_time', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('punch_time', '<=', $request->end_date);
        }
        
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        
        if ($request->filled('device_id')) {
            $query->where('device_id', $request->device_id);
        }
        
        if ($request->filled('punch_type')) {
            $query->where('punch_type', $request->punch_type);
        }
        
        if ($request->filled('verification_type')) {
            $query->where('verification_type', $request->verification_type);
        }
        
        if ($request->filled('is_exception')) {
            $query->where('is_exception', $request->boolean('is_exception'));
        }
        
        $attendances = $query->orderBy('punch_time', 'desc')->paginate(20);
        
        return view('attendances.index', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $employees = Employee::where('is_active', true)->get();
        $devices = Device::where('is_active', true)->get();
        return view('attendances.create', compact('employees', 'devices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'device_id' => 'nullable|exists:devices,id',
            'punch_time' => 'required|date',
            'punch_type' => 'required|in:check_in,check_out,break_in,break_out,overtime_start,overtime_end',
            'verification_type' => 'required|in:fingerprint,face,rfid,password,mobile',
            'location' => 'nullable|string|max:255',
            'device_serial' => 'nullable|string|max:255',
            'ip_address' => 'nullable|ip',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $punchTime = Carbon::parse($request->punch_time);
            
            // Check for late arrival or early checkout
            $isException = false;
            $exceptionReason = null;
            
            if ($request->punch_type === 'check_in') {
                $workStartTime = Carbon::parse($punchTime->format('Y-m-d') . ' 09:00:00');
                if ($punchTime->gt($workStartTime->addMinutes(15))) {
                    $isException = true;
                    $exceptionReason = 'Late Arrival';
                }
            } elseif ($request->punch_type === 'check_out') {
                $workEndTime = Carbon::parse($punchTime->format('Y-m-d') . ' 17:00:00');
                if ($punchTime->lt($workEndTime)) {
                    $isException = true;
                    $exceptionReason = 'Early Checkout';
                }
            }

            $attendance = Attendance::create([
                'employee_id' => $request->employee_id,
                'device_id' => $request->device_id,
                'punch_time' => $punchTime,
                'punch_type' => $request->punch_type,
                'verification_type' => $request->verification_type,
                'location' => $request->location,
                'device_serial' => $request->device_serial,
                'ip_address' => $request->ip_address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_exception' => $isException,
                'exception_reason' => $exceptionReason,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Attendance record created successfully',
                'data' => $attendance
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create attendance record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance): View
    {
        $attendance->load(['employee', 'device']);
        return view('attendances.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance): View
    {
        $attendance->load(['employee', 'device']);
        $employees = Employee::where('is_active', true)->get();
        $devices = Device::where('is_active', true)->get();
        return view('attendances.edit', compact('attendance', 'employees', 'devices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance $attendance): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'punch_time' => 'required|date',
            'punch_type' => 'required|in:check_in,check_out,break_in,break_out,overtime_start,overtime_end',
            'verification_type' => 'required|in:fingerprint,face,rfid,password,mobile',
            'location' => 'nullable|string|max:255',
            'device_serial' => 'nullable|string|max:255',
            'ip_address' => 'nullable|ip',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'is_exception' => 'boolean',
            'exception_reason' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $attendance->update([
                'punch_time' => Carbon::parse($request->punch_time),
                'punch_type' => $request->punch_type,
                'verification_type' => $request->verification_type,
                'location' => $request->location,
                'device_serial' => $request->device_serial,
                'ip_address' => $request->ip_address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_exception' => $request->boolean('is_exception'),
                'exception_reason' => $request->exception_reason,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Attendance record updated successfully',
                'data' => $attendance
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update attendance record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance): JsonResponse
    {
        try {
            $attendance->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Attendance record deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete attendance record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk operations on attendance records
     */
    public function bulkOperations(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'operation' => 'required|in:delete,mark_exception,unmark_exception',
            'attendance_ids' => 'required|array',
            'attendance_ids.*' => 'exists:attendances,id',
            'exception_reason' => 'required_if:operation,mark_exception|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $attendanceIds = $request->attendance_ids;
            $operation = $request->operation;
            $count = 0;

            switch ($operation) {
                case 'delete':
                    Attendance::whereIn('id', $attendanceIds)->delete();
                    $count = count($attendanceIds);
                    $message = "Deleted {$count} attendance records";
                    break;
                
                case 'mark_exception':
                    Attendance::whereIn('id', $attendanceIds)->update([
                        'is_exception' => true,
                        'exception_reason' => $request->exception_reason,
                    ]);
                    $count = count($attendanceIds);
                    $message = "Marked {$count} records as exceptions";
                    break;
                
                case 'unmark_exception':
                    Attendance::whereIn('id', $attendanceIds)->update([
                        'is_exception' => false,
                        'exception_reason' => null,
                    ]);
                    $count = count($attendanceIds);
                    $message = "Unmarked {$count} records as exceptions";
                    break;
            }

            return response()->json([
                'status' => 'success',
                'message' => $message,
                'count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bulk operation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get attendance statistics
     */
    public function getStatistics(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);

            $stats = [
                'total_records' => Attendance::whereBetween('punch_time', [$startDate, $endDate])->count(),
                'unique_employees' => Attendance::whereBetween('punch_time', [$startDate, $endDate])
                    ->distinct('employee_id')
                    ->count('employee_id'),
                'check_ins' => Attendance::whereBetween('punch_time', [$startDate, $endDate])
                    ->where('punch_type', 'check_in')
                    ->count(),
                'check_outs' => Attendance::whereBetween('punch_time', [$startDate, $endDate])
                    ->where('punch_type', 'check_out')
                    ->count(),
                'exceptions' => Attendance::whereBetween('punch_time', [$startDate, $endDate])
                    ->where('is_exception', true)
                    ->count(),
                'by_verification_type' => Attendance::whereBetween('punch_time', [$startDate, $endDate])
                    ->select('verification_type', DB::raw('count(*) as count'))
                    ->groupBy('verification_type')
                    ->pluck('count', 'verification_type')
                    ->toArray(),
                'by_punch_type' => Attendance::whereBetween('punch_time', [$startDate, $endDate])
                    ->select('punch_type', DB::raw('count(*) as count'))
                    ->groupBy('punch_type')
                    ->pluck('count', 'punch_type')
                    ->toArray(),
                'daily_breakdown' => $this->getDailyBreakdown($startDate, $endDate),
            ];

            return response()->json([
                'status' => 'success',
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export attendance data
     */
    public function export(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'format' => 'required|in:csv,xlsx,pdf',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $format = $request->format;
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);

            $attendances = Attendance::with(['employee', 'device'])
                ->whereBetween('punch_time', [$startDate, $endDate])
                ->orderBy('punch_time', 'desc')
                ->get();

            // TODO: Implement actual export functionality based on format
            $filename = "attendance_export_{$startDate->format('Y-m-d')}_to_{$endDate->format('Y-m-d')}.{$format}";

            return response()->json([
                'status' => 'success',
                'message' => 'Export functionality coming soon',
                'filename' => $filename,
                'record_count' => $attendances->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Export failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get daily breakdown for statistics
     */
    private function getDailyBreakdown($startDate, $endDate): array
    {
        $period = CarbonPeriod::create($startDate, $endDate);
        $data = [];

        foreach ($period as $date) {
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('D'),
                'total' => Attendance::whereDate('punch_time', $date)->count(),
                'check_ins' => Attendance::whereDate('punch_time', $date)->where('punch_type', 'check_in')->count(),
                'check_outs' => Attendance::whereDate('punch_time', $date)->where('punch_type', 'check_out')->count(),
                'exceptions' => Attendance::whereDate('punch_time', $date)->where('is_exception', true)->count(),
            ];
        }

        return $data;
    }

    /**
     * Get attendance summary for a specific employee
     */
    public function getEmployeeSummary(Request $request, Employee $employee): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);

            $attendances = $employee->attendances()
                ->whereBetween('punch_time', [$startDate, $endDate])
                ->orderBy('punch_time')
                ->get();

            $summary = $this->calculateEmployeeSummary($attendances);

            return response()->json([
                'status' => 'success',
                'data' => $summary
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get employee summary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculate employee attendance summary
     */
    private function calculateEmployeeSummary($attendances): array
    {
        $summary = [
            'total_days' => 0,
            'present_days' => 0,
            'absent_days' => 0,
            'late_arrivals' => 0,
            'early_checkouts' => 0,
            'total_work_hours' => 0,
            'daily_records' => [],
        ];

        $dailyData = [];

        foreach ($attendances as $attendance) {
            $date = $attendance->punch_time->format('Y-m-d');
            
            if (!isset($dailyData[$date])) {
                $dailyData[$date] = [
                    'check_in' => null,
                    'check_out' => null,
                    'work_hours' => 0,
                    'is_late' => false,
                    'is_early_checkout' => false,
                ];
                $summary['total_days']++;
            }

            $dayRecord = &$dailyData[$date];

            if ($attendance->punch_type === 'check_in') {
                $dayRecord['check_in'] = $attendance->punch_time;
                $dayRecord['is_late'] = $attendance->is_exception;
                if ($attendance->is_exception) {
                    $summary['late_arrivals']++;
                }
            } elseif ($attendance->punch_type === 'check_out') {
                $dayRecord['check_out'] = $attendance->punch_time;
                $dayRecord['is_early_checkout'] = $attendance->is_exception;
                if ($attendance->is_exception) {
                    $summary['early_checkouts']++;
                }
                
                // Calculate work hours
                if ($dayRecord['check_in']) {
                    $workHours = $dayRecord['check_in']->diffInHours($dayRecord['check_out']);
                    $dayRecord['work_hours'] = $workHours;
                    $summary['total_work_hours'] += $workHours;
                }
            }
        }

        $summary['present_days'] = count($dailyData);
        $summary['absent_days'] = $summary['total_days'] - $summary['present_days'];
        $summary['daily_records'] = array_values($dailyData);

        return $summary;
    }
}
