<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AttendanceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'employee_id' => 'nullable|string',
            'department' => 'nullable|string',
            'punch_type' => 'nullable|in:check_in,check_out,break_in,break_out,overtime_in,overtime_out',
            'verification_type' => 'nullable|in:fingerprint,face,rfid,password',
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
            $query = Attendance::with(['employee:id,employee_id,first_name,last_name,department', 'device:id,device_name,location']);

            if ($request->start_date) {
                $query->whereDate('punch_time', '>=', $request->start_date);
            }

            if ($request->end_date) {
                $query->whereDate('punch_time', '<=', $request->end_date);
            }

            if ($request->employee_id) {
                $employee = Employee::where('employee_id', $request->employee_id)->first();
                if ($employee) {
                    $query->where('employee_id', $employee->id);
                }
            }

            if ($request->department) {
                $query->byDepartment($request->department);
            }

            if ($request->punch_type) {
                $query->where('punch_type', $request->punch_type);
            }

            if ($request->verification_type) {
                $query->byVerificationType($request->verification_type);
            }

            $perPage = $request->per_page ?? 50;
            $attendances = $query->orderBy('punch_time', 'desc')->paginate($perPage);

            return response()->json([
                'status' => 'success',
                'message' => 'Attendance records retrieved',
                'data' => [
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
                'message' => 'Failed to retrieve attendance records',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function today(Request $request): JsonResponse
    {
        try {
            $attendances = Attendance::with(['employee:id,employee_id,first_name,last_name,department', 'device:id,device_name,location'])
                ->today()
                ->orderBy('punch_time', 'desc')
                ->get();

            $summary = [
                'total_checkins' => $attendances->where('punch_type', 'check_in')->count(),
                'total_checkouts' => $attendances->where('punch_type', 'check_out')->count(),
                'unique_employees' => $attendances->pluck('employee_id')->unique()->count(),
                'late_arrivals' => $attendances->filter(fn($a) => $a->is_late)->count(),
                'early_checkouts' => $attendances->filter(fn($a) => $a->is_early_checkout)->count(),
            ];

            return response()->json([
                'status' => 'success',
                'message' => 'Today\'s attendance retrieved',
                'data' => [
                    'date' => today()->format('Y-m-d'),
                    'summary' => $summary,
                    'attendances' => $attendances,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve today\'s attendance',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function report(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'report_type' => 'required|in:daily,weekly,monthly,summary,ssr',
            'department' => 'nullable|string',
            'employee_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            $reportType = $request->report_type;

            $query = Attendance::with(['employee:id,employee_id,first_name,last_name,department'])
                ->whereBetween('punch_time', [$startDate, $endDate]);

            if ($request->department) {
                $query->byDepartment($request->department);
            }

            if ($request->employee_id) {
                $employee = Employee::where('employee_id', $request->employee_id)->first();
                if ($employee) {
                    $query->where('employee_id', $employee->id);
                }
            }

            switch ($reportType) {
                case 'daily':
                    $report = $this->generateDailyReport($query, $startDate, $endDate);
                    break;
                case 'weekly':
                    $report = $this->generateWeeklyReport($query, $startDate, $endDate);
                    break;
                case 'monthly':
                    $report = $this->generateMonthlyReport($query, $startDate, $endDate);
                    break;
                case 'summary':
                    $report = $this->generateSummaryReport($query, $startDate, $endDate);
                    break;
                case 'ssr':
                    $report = $this->generateSSRReport($query, $startDate, $endDate);
                    break;
            }

            return response()->json([
                'status' => 'success',
                'message' => ucfirst($reportType) . ' report generated',
                'data' => [
                    'report_type' => $reportType,
                    'period' => [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                    ],
                    'generated_at' => now(),
                    'report' => $report,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate report',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function generateDailyReport($query, $startDate, $endDate): array
    {
        $period = CarbonPeriod::create($startDate, $endDate);
        $dailyData = [];

        foreach ($period as $date) {
            $dayAttendances = (clone $query)->whereDate('punch_time', $date)->get();
            
            $dailyData[] = [
                'date' => $date->format('Y-m-d'),
                'day_of_week' => $date->format('l'),
                'total_employees' => $dayAttendances->pluck('employee_id')->unique()->count(),
                'total_checkins' => $dayAttendances->where('punch_type', 'check_in')->count(),
                'total_checkouts' => $dayAttendances->where('punch_type', 'check_out')->count(),
                'late_arrivals' => $dayAttendances->filter(fn($a) => $a->is_late)->count(),
                'early_checkouts' => $dayAttendances->filter(fn($a) => $a->is_early_checkout)->count(),
            ];
        }

        return $dailyData;
    }

    private function generateWeeklyReport($query, $startDate, $endDate): array
    {
        $weeklyData = [];
        $currentWeek = $startDate->copy()->startOfWeek();
        
        while ($currentWeek->lte($endDate)) {
            $weekEnd = $currentWeek->copy()->endOfWeek();
            $weekAttendances = (clone $query)->whereBetween('punch_time', [$currentWeek, $weekEnd])->get();
            
            $weeklyData[] = [
                'week_start' => $currentWeek->format('Y-m-d'),
                'week_end' => $weekEnd->format('Y-m-d'),
                'week_number' => $currentWeek->weekOfYear,
                'total_employees' => $weekAttendances->pluck('employee_id')->unique()->count(),
                'total_checkins' => $weekAttendances->where('punch_type', 'check_in')->count(),
                'total_checkouts' => $weekAttendances->where('punch_type', 'check_out')->count(),
                'average_daily_attendance' => $weekAttendances->pluck('employee_id')->unique()->count() / 7,
            ];
            
            $currentWeek->addWeek();
        }

        return $weeklyData;
    }

    private function generateMonthlyReport($query, $startDate, $endDate): array
    {
        $monthlyData = [];
        $currentMonth = $startDate->copy()->startOfMonth();
        
        while ($currentMonth->lte($endDate)) {
            $monthEnd = $currentMonth->copy()->endOfMonth();
            $monthAttendances = (clone $query)->whereBetween('punch_time', [$currentMonth, $monthEnd])->get();
            
            $monthlyData[] = [
                'month' => $currentMonth->format('Y-m'),
                'month_name' => $currentMonth->format('F Y'),
                'total_employees' => $monthAttendances->pluck('employee_id')->unique()->count(),
                'total_checkins' => $monthAttendances->where('punch_type', 'check_in')->count(),
                'total_checkouts' => $monthAttendances->where('punch_type', 'check_out')->count(),
                'working_days' => $currentMonth->diffInDaysFiltered(function($date) {
                    return !$date->isWeekend();
                }, $monthEnd),
            ];
            
            $currentMonth->addMonth();
        }

        return $monthlyData;
    }

    private function generateSummaryReport($query, $startDate, $endDate): array
    {
        $attendances = $query->get();
        
        return [
            'period_summary' => [
                'total_employees' => $attendances->pluck('employee_id')->unique()->count(),
                'total_checkins' => $attendances->where('punch_type', 'check_in')->count(),
                'total_checkouts' => $attendances->where('punch_type', 'check_out')->count(),
                'late_arrivals' => $attendances->filter(fn($a) => $a->is_late)->count(),
                'early_checkouts' => $attendances->filter(fn($a) => $a->is_early_checkout)->count(),
            ],
            'verification_types' => $attendances->groupBy('verification_type')->map->count(),
            'department_summary' => $attendances->groupBy('employee.department')->map(function($group) {
                return [
                    'total_employees' => $group->pluck('employee_id')->unique()->count(),
                    'total_checkins' => $group->where('punch_type', 'check_in')->count(),
                ];
            }),
        ];
    }

    private function generateSSRReport($query, $startDate, $endDate): array
    {
        $attendances = $query->orderBy('punch_time')->get();
        $ssrData = [];

        foreach ($attendances->groupBy('employee_id') as $employeeId => $employeeAttendances) {
            $employee = $employeeAttendances->first()->employee;
            $dailyRecords = [];

            foreach ($employeeAttendances->groupBy(fn($a) => $a->punch_time->format('Y-m-d')) as $date => $dayAttendances) {
                $checkIn = $dayAttendances->where('punch_type', 'check_in')->first();
                $checkOut = $dayAttendances->where('punch_type', 'check_out')->last();

                $dailyRecords[] = [
                    'date' => $date,
                    'check_in' => $checkIn?->punch_time->format('H:i:s'),
                    'check_out' => $checkOut?->punch_time->format('H:i:s'),
                    'work_hours' => $checkIn && $checkOut ? $checkIn->punch_time->diffInHours($checkOut->punch_time) : 0,
                    'status' => $checkIn ? ($checkOut ? 'Complete' : 'Incomplete') : 'Absent',
                ];
            }

            $ssrData[] = [
                'employee_id' => $employee->employee_id,
                'employee_name' => $employee->first_name . ' ' . $employee->last_name,
                'department' => $employee->department,
                'daily_records' => $dailyRecords,
                'total_days' => count($dailyRecords),
                'present_days' => $dayAttendances->where('punch_type', 'check_in')->count(),
                'total_work_hours' => array_sum(array_column($dailyRecords, 'work_hours')),
            ];
        }

        return $ssrData;
    }

    public function liveAttendance(Request $request): JsonResponse
    {
        try {
            $minutes = $request->get('minutes', 30);
            $cutoffTime = now()->subMinutes($minutes);

            $recentAttendances = Attendance::with(['employee:id,employee_id,first_name,last_name,department', 'device:id,device_name,location'])
                ->where('punch_time', '>=', $cutoffTime)
                ->orderBy('punch_time', 'desc')
                ->limit(50)
                ->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Live attendance data retrieved',
                'data' => [
                    'attendances' => $recentAttendances,
                    'cutoff_time' => $cutoffTime->format('Y-m-d H:i:s'),
                    'total_records' => $recentAttendances->count(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve live attendance',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function dashboardStats(Request $request): JsonResponse
    {
        try {
            $today = now();
            $thisMonth = $today->copy()->startOfMonth();
            $lastMonth = $today->copy()->subMonth()->startOfMonth()->endOfMonth();

            $stats = [
                'today' => [
                    'total_checkins' => Attendance::today()->where('punch_type', 'check_in')->count(),
                    'unique_employees' => Attendance::today()->pluck('employee_id')->unique()->count(),
                    'late_arrivals' => Attendance::today()->where('punch_type', 'check_in')->get()->filter(fn($a) => $a->is_late)->count(),
                ],
                'this_month' => [
                    'total_attendances' => Attendance::whereMonth('punch_time', $thisMonth->month)->count(),
                    'unique_employees' => Attendance::whereMonth('punch_time', $thisMonth->month)->pluck('employee_id')->unique()->count(),
                ],
                'devices' => [
                    'total_devices' => Device::count(),
                    'online_devices' => Device::where('status', 'online')->count(),
                    'offline_devices' => Device::where('status', 'offline')->count(),
                ],
                'employees' => [
                    'total_employees' => Employee::count(),
                    'active_employees' => Employee::where('is_active', true)->count(),
                ],
            ];

            return response()->json([
                'status' => 'success',
                'message' => 'Dashboard statistics retrieved',
                'data' => $stats,
                'generated_at' => now(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve dashboard statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
