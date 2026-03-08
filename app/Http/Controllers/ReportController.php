<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Device;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Generate attendance summary report
     */
    public function attendanceSummary(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'department' => 'nullable|string',
            'employee_id' => 'nullable|integer',
        ]);

        $startDate = Carbon::parse($request->input('start_date'));
        $endDate = Carbon::parse($request->input('end_date'));
        
        $query = Attendance::with(['employee', 'device'])
            ->whereBetween('punch_time', [$startDate, $endDate]);

        // Apply filters
        if ($request->filled('department')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department', $request->input('department'));
            });
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->input('employee_id'));
        }

        $attendances = $query->orderBy('punch_time')->get();

        // Group by employee and calculate metrics
        $employeeStats = [];
        foreach ($attendances as $attendance) {
            $employeeId = $attendance->employee_id;
            $date = $attendance->punch_time->format('Y-m-d');
            
            if (!isset($employeeStats[$employeeId])) {
                $employeeStats[$employeeId] = [
                    'employee' => $attendance->employee,
                    'total_days' => 0,
                    'present_days' => 0,
                    'absent_days' => 0,
                    'late_arrivals' => 0,
                    'early_checkouts' => 0,
                    'total_work_hours' => 0,
                    'overtime_hours' => 0,
                    'daily_records' => [],
                ];
            }

            if (!isset($employeeStats[$employeeId]['daily_records'][$date])) {
                $employeeStats[$employeeId]['daily_records'][$date] = [
                    'check_in' => null,
                    'check_out' => null,
                    'work_hours' => 0,
                    'is_late' => false,
                    'is_early_checkout' => false,
                ];
                $employeeStats[$employeeId]['total_days']++;
            }

            $dayRecord = &$employeeStats[$employeeId]['daily_records'][$date];

            if ($attendance->punch_type === 'check_in') {
                $dayRecord['check_in'] = $attendance->punch_time;
                $dayRecord['is_late'] = $attendance->is_exception;
                if ($attendance->is_exception) {
                    $employeeStats[$employeeId]['late_arrivals']++;
                }
            } elseif ($attendance->punch_type === 'check_out') {
                $dayRecord['check_out'] = $attendance->punch_time;
                $dayRecord['is_early_checkout'] = $attendance->is_exception;
                if ($attendance->is_exception) {
                    $employeeStats[$employeeId]['early_checkouts']++;
                }
                
                // Calculate work hours
                if ($dayRecord['check_in']) {
                    $workHours = $dayRecord['check_in']->diffInHours($dayRecord['check_out']);
                    $dayRecord['work_hours'] = $workHours;
                    $employeeStats[$employeeId]['total_work_hours'] += $workHours;
                }
            }

            $employeeStats[$employeeId]['present_days'] = count($employeeStats[$employeeId]['daily_records']);
        }

        // Calculate absent days
        $totalPeriodDays = $startDate->diffInDays($endDate) + 1;
        $workDays = 0;
        $period = CarbonPeriod::create($startDate, $endDate);
        foreach ($period as $date) {
            if (!$date->isWeekend()) {
                $workDays++;
            }
        }

        foreach ($employeeStats as $employeeId => &$stats) {
            $stats['absent_days'] = $workDays - $stats['present_days'];
            $stats['attendance_rate'] = $workDays > 0 ? round(($stats['present_days'] / $workDays) * 100, 2) : 0;
        }

        return response()->json([
            'status' => 'success',
            'data' => array_values($employeeStats),
            'summary' => [
                'total_employees' => count($employeeStats),
                'total_work_days' => $workDays,
                'total_present_days' => array_sum(array_column($employeeStats, 'present_days')),
                'total_absent_days' => array_sum(array_column($employeeStats, 'absent_days')),
                'total_late_arrivals' => array_sum(array_column($employeeStats, 'late_arrivals')),
                'total_early_checkouts' => array_sum(array_column($employeeStats, 'early_checkouts')),
                'average_attendance_rate' => count($employeeStats) > 0 ? 
                    round(array_sum(array_column($employeeStats, 'attendance_rate')) / count($employeeStats), 2) : 0,
            ],
        ]);
    }

    /**
     * Generate department-wise attendance report
     */
    public function departmentReport(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->input('start_date'));
        $endDate = Carbon::parse($request->input('end_date'));

        $departmentStats = DB::table('employees')
            ->leftJoin('attendances', function ($join) use ($startDate, $endDate) {
                $join->on('employees.id', '=', 'attendances.employee_id')
                     ->whereBetween('attendances.punch_time', [$startDate, $endDate]);
            })
            ->select(
                'employees.department',
                DB::raw('COUNT(DISTINCT employees.id) as total_employees'),
                DB::raw('COUNT(DISTINCT DATE(attendances.punch_time)) as total_present_days'),
                DB::raw('COUNT(CASE WHEN attendances.is_exception = 1 AND attendances.punch_type = "check_in" THEN 1 END) as late_arrivals'),
                DB::raw('COUNT(CASE WHEN attendances.is_exception = 1 AND attendances.punch_type = "check_out" THEN 1 END) as early_checkouts'),
                DB::raw('AVG(CASE WHEN attendances.punch_type = "check_in" THEN HOUR(attendances.punch_time) * 60 + MINUTE(attendances.punch_time) END) as avg_checkin_time'),
                DB::raw('AVG(CASE WHEN attendances.punch_type = "check_out" THEN HOUR(attendances.punch_time) * 60 + MINUTE(attendances.punch_time) END) as avg_checkout_time')
            )
            ->groupBy('employees.department')
            ->orderBy('employees.department')
            ->get();

        // Calculate work days and attendance rates
        $workDays = 0;
        $period = CarbonPeriod::create($startDate, $endDate);
        foreach ($period as $date) {
            if (!$date->isWeekend()) {
                $workDays++;
            }
        }

        foreach ($departmentStats as &$stats) {
            $stats->total_work_days = $workDays * $stats->total_employees;
            $stats->absent_days = $stats->total_work_days - $stats->total_present_days;
            $stats->attendance_rate = $stats->total_work_days > 0 ? 
                round(($stats->total_present_days / $stats->total_work_days) * 100, 2) : 0;
            $stats->avg_checkin_time = $stats->avg_checkin_time ? 
                sprintf('%02d:%02d', floor($stats->avg_checkin_time / 60), $stats->avg_checkin_time % 60) : 'N/A';
            $stats->avg_checkout_time = $stats->avg_checkout_time ? 
                sprintf('%02d:%02d', floor($stats->avg_checkout_time / 60), $stats->avg_checkout_time % 60) : 'N/A';
        }

        return response()->json([
            'status' => 'success',
            'data' => $departmentStats,
        ]);
    }

    /**
     * Generate device performance report
     */
    public function deviceReport(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->input('start_date'));
        $endDate = Carbon::parse($request->input('end_date'));

        $deviceStats = DB::table('devices')
            ->leftJoin('attendances', function ($join) use ($startDate, $endDate) {
                $join->on('devices.id', '=', 'attendances.device_id')
                     ->whereBetween('attendances.punch_time', [$startDate, $endDate]);
            })
            ->select(
                'devices.*',
                DB::raw('COUNT(attendances.id) as total_punches'),
                DB::raw('COUNT(DISTINCT attendances.employee_id) as unique_employees'),
                DB::raw('COUNT(DISTINCT DATE(attendances.punch_time)) as active_days'),
                DB::raw('MAX(attendances.punch_time) as last_activity'),
                DB::raw('COUNT(CASE WHEN attendances.verification_type = "fingerprint" THEN 1 END) as fingerprint_usage'),
                DB::raw('COUNT(CASE WHEN attendances.verification_type = "face" THEN 1 END) as face_usage'),
                DB::raw('COUNT(CASE WHEN attendances.verification_type = "rfid" THEN 1 END) as rfid_usage'),
                DB::raw('COUNT(CASE WHEN attendances.verification_type = "password" THEN 1 END) as password_usage')
            )
            ->groupBy('devices.id')
            ->orderBy('devices.device_name')
            ->get();

        foreach ($deviceStats as &$stats) {
            $stats->utilization_rate = $stats->current_users > 0 ? 
                round(($stats->unique_employees / $stats->current_users) * 100, 2) : 0;
            $stats->avg_daily_punches = $stats->active_days > 0 ? 
                round($stats->total_punches / $stats->active_days, 2) : 0;
        }

        return response()->json([
            'status' => 'success',
            'data' => $deviceStats,
        ]);
    }

    /**
     * Generate monthly trend report
     */
    public function monthlyTrend(Request $request): JsonResponse
    {
        $request->validate([
            'year' => 'required|integer|min:2020|max:' . date('Y'),
        ]);

        $year = $request->input('year');

        $monthlyStats = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->select(
                DB::raw('MONTH(attendances.punch_time) as month'),
                DB::raw('COUNT(DISTINCT attendances.employee_id) as active_employees'),
                DB::raw('COUNT(DISTINCT DATE(attendances.punch_time)) as active_days'),
                DB::raw('COUNT(CASE WHEN attendances.is_exception = 1 AND attendances.punch_type = "check_in" THEN 1 END) as late_arrivals'),
                DB::raw('COUNT(CASE WHEN attendances.is_exception = 1 AND attendances.punch_type = "check_out" THEN 1 END) as early_checkouts'),
                DB::raw('COUNT(CASE WHEN attendances.punch_type = "check_in" THEN 1 END) as total_checkins'),
                DB::raw('COUNT(CASE WHEN attendances.punch_type = "check_out" THEN 1 END) as total_checkouts')
            )
            ->whereYear('attendances.punch_time', $year)
            ->groupBy(DB::raw('MONTH(attendances.punch_time)'))
            ->orderBy(DB::raw('MONTH(attendances.punch_time)'))
            ->get();

        // Initialize all months with zero values
        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData[$month] = [
                'month' => $month,
                'month_name' => Carbon::create($year, $month, 1)->format('F'),
                'active_employees' => 0,
                'active_days' => 0,
                'late_arrivals' => 0,
                'early_checkouts' => 0,
                'total_checkins' => 0,
                'total_checkouts' => 0,
            ];
        }

        // Fill with actual data
        foreach ($monthlyStats as $stat) {
            $monthlyData[$stat->month] = [
                'month' => $stat->month,
                'month_name' => Carbon::create($year, $stat->month, 1)->format('F'),
                'active_employees' => $stat->active_employees,
                'active_days' => $stat->active_days,
                'late_arrivals' => $stat->late_arrivals,
                'early_checkouts' => $stat->early_checkouts,
                'total_checkins' => $stat->total_checkins,
                'total_checkouts' => $stat->total_checkouts,
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => array_values($monthlyData),
        ]);
    }

    /**
     * Export report to CSV
     */
    public function exportReport(Request $request): JsonResponse
    {
        $request->validate([
            'report_type' => 'required|in:attendance_summary,department,device,monthly_trend',
            'start_date' => 'required_if:report_type,attendance_summary,department,device|date',
            'end_date' => 'required_if:report_type,attendance_summary,department,device|date|after_or_equal:start_date',
            'year' => 'required_if:report_type,monthly_trend|integer',
        ]);

        // Generate report data based on type
        $data = match($request->input('report_type')) {
            'attendance_summary' => $this->getAttendanceSummaryData($request),
            'department' => $this->getDepartmentData($request),
            'device' => $this->getDeviceData($request),
            'monthly_trend' => $this->getMonthlyTrendData($request),
            default => [],
        };

        // Generate CSV content
        $csvContent = $this->generateCSV($data, $request->input('report_type'));

        return response()->json([
            'status' => 'success',
            'csv_content' => base64_encode($csvContent),
            'filename' => $request->input('report_type') . '_report_' . now()->format('Y-m-d_H-i-s') . '.csv',
        ]);
    }

    /**
     * Helper methods for getting report data
     */
    private function getAttendanceSummaryData($request)
    {
        // Implementation similar to attendanceSummary method
        return [];
    }

    private function getDepartmentData($request)
    {
        // Implementation similar to departmentReport method
        return [];
    }

    private function getDeviceData($request)
    {
        // Implementation similar to deviceReport method
        return [];
    }

    private function getMonthlyTrendData($request)
    {
        // Implementation similar to monthlyTrend method
        return [];
    }

    /**
     * Generate CSV content from data
     */
    private function generateCSV($data, $reportType): string
    {
        $csv = '';
        
        if (empty($data)) {
            return "No data available\n";
        }

        // Add headers based on report type
        $headers = match($reportType) {
            'attendance_summary' => ['Employee Name', 'Employee ID', 'Department', 'Present Days', 'Absent Days', 'Late Arrivals', 'Early Checkouts', 'Total Work Hours', 'Attendance Rate'],
            'department' => ['Department', 'Total Employees', 'Present Days', 'Absent Days', 'Late Arrivals', 'Early Checkouts', 'Attendance Rate', 'Avg Check-in Time', 'Avg Check-out Time'],
            'device' => ['Device Name', 'Location', 'Status', 'Total Punches', 'Unique Employees', 'Active Days', 'Utilization Rate', 'Last Activity'],
            'monthly_trend' => ['Month', 'Active Employees', 'Active Days', 'Late Arrivals', 'Early Checkouts', 'Total Check-ins', 'Total Check-outs'],
            default => [],
        };

        $csv .= implode(',', $headers) . "\n";

        // Add data rows
        foreach ($data as $row) {
            $rowData = [];
            foreach ($headers as $header) {
                $value = $row->{strtolower(str_replace(' ', '_', $header))} ?? '';
                $rowData[] = is_numeric($value) ? $value : '"' . str_replace('"', '""', $value) . '"';
            }
            $csv .= implode(',', $rowData) . "\n";
        }

        return $csv;
    }
}
