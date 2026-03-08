<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Device;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.index');
    }

    public function getDashboardStats(Request $request): JsonResponse
    {
        try {
            $today = now();
            $thisMonth = $today->copy()->startOfMonth();
            $yesterday = $today->copy()->subDay();
            $lastWeek = $today->copy()->subWeek();

            // Cache expensive queries for better performance
            $cacheKey = 'dashboard_stats_' . $today->format('Y-m-d-H');
            
            $stats = Cache::remember($cacheKey, 300, function () use ($today, $thisMonth, $yesterday, $lastWeek) {
                return [
                    'overview' => [
                        'total_employees' => Employee::count(),
                        'active_employees' => Employee::where('is_active', true)->count(),
                        'total_devices' => Device::count(),
                        'online_devices' => Device::where('status', 'online')->count(),
                        'total_users' => User::count(),
                        'active_users' => User::where('is_active', true)->count(),
                    ],
                    'today' => [
                        'present_employees' => Attendance::whereDate('punch_time', $today)
                            ->where('punch_type', 'check_in')
                            ->pluck('employee_id')
                            ->unique()
                            ->count(),
                        'total_checkins' => Attendance::whereDate('punch_time', $today)
                            ->where('punch_type', 'check_in')
                            ->count(),
                        'total_checkouts' => Attendance::whereDate('punch_time', $today)
                            ->where('punch_type', 'check_out')
                            ->count(),
                        'late_arrivals' => Attendance::whereDate('punch_time', $today)
                            ->where('punch_type', 'check_in')
                            ->where('is_exception', true)
                            ->count(),
                        'early_checkouts' => Attendance::whereDate('punch_time', $today)
                            ->where('punch_type', 'check_out')
                            ->where('is_exception', true)
                            ->count(),
                        'absent_employees' => Employee::where('is_active', true)
                            ->whereNotIn('id', function ($query) use ($today) {
                                $query->select('employee_id')
                                    ->from('attendances')
                                    ->whereDate('punch_time', $today)
                                    ->where('punch_type', 'check_in');
                            })
                            ->count(),
                    ],
                    'this_month' => [
                        'total_attendance_days' => Attendance::whereMonth('punch_time', $thisMonth)
                            ->whereYear('punch_time', $thisMonth)
                            ->where('punch_type', 'check_in')
                            ->count(),
                        'monthly_late_arrivals' => Attendance::whereMonth('punch_time', $thisMonth)
                            ->whereYear('punch_time', $thisMonth)
                            ->where('punch_type', 'check_in')
                            ->where('is_exception', true)
                            ->count(),
                        'monthly_early_checkouts' => Attendance::whereMonth('punch_time', $thisMonth)
                            ->whereYear('punch_time', $thisMonth)
                            ->where('punch_type', 'check_out')
                            ->where('is_exception', true)
                            ->count(),
                        'average_work_hours' => $this->calculateAverageWorkHours($thisMonth, $today),
                    ],
                    'device_health' => [
                        'devices_by_status' => Device::select('status', DB::raw('count(*) as count'))
                            ->groupBy('status')
                            ->pluck('count', 'status')
                            ->toArray(),
                        'devices_by_type' => Device::select('device_type', DB::raw('count(*) as count'))
                            ->groupBy('device_type')
                            ->pluck('count', 'device_type')
                            ->toArray(),
                        'recent_activities' => Device::where('last_heartbeat', '>=', $lastWeek)
                            ->count(),
                    ],
                    'attendance_trends' => [
                        'last_7_days' => $this->getWeeklyAttendanceData(),
                        'department_wise' => $this->getDepartmentAttendanceData($today),
                        'verification_methods' => $this->getVerificationMethodStats($today),
                    ],
                ];
            });

            return response()->json([
                'status' => 'success',
                'data' => $stats,
                'last_updated' => now()->toISOString(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch dashboard stats: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get live attendance feed for real-time monitoring
     */
    public function getLiveAttendance(Request $request): JsonResponse
    {
        try {
            $limit = $request->input('limit', 20);
            $since = $request->input('since'); // For incremental updates
            
            $query = Attendance::with(['employee', 'device'])
                ->orderBy('punch_time', 'desc');
            
            if ($since) {
                $query->where('punch_time', '>', Carbon::parse($since));
            }
            
            $attendances = $query->limit($limit)->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $attendances,
                'timestamp' => now()->toISOString(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch live attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get attendance chart data
     */
    public function getAttendanceChart(Request $request): JsonResponse
    {
        try {
            $period = $request->input('period', '7days'); // 7days, 30days, 90days
            $type = $request->input('type', 'daily'); // daily, weekly, monthly
            
            $endDate = now();
            $startDate = match($period) {
                '7days' => $endDate->copy()->subDays(7),
                '30days' => $endDate->copy()->subDays(30),
                '90days' => $endDate->copy()->subDays(90),
                default => $endDate->copy()->subDays(7),
            };

            $data = $this->generateChartData($startDate, $endDate, $type);
            
            return response()->json([
                'status' => 'success',
                'data' => $data,
                'period' => $period,
                'type' => $type,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate chart data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get device status for real-time monitoring
     */
    public function getDeviceStatus(Request $request): JsonResponse
    {
        try {
            $devices = Device::withCount(['attendances' => function ($query) {
                $query->whereDate('punch_time', today());
            }])->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $devices,
                'timestamp' => now()->toISOString(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch device status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper methods
     */
    private function calculateAverageWorkHours($startDate, $endDate): float
    {
        $result = DB::select("
            SELECT AVG(work_hours) as avg_hours
            FROM (
                SELECT 
                    employee_id,
                    DATE(punch_time) as attendance_date,
                    SUM(CASE 
                        WHEN punch_type = 'check_out' THEN 
                            TIMESTAMPDIFF(MINUTE, 
                                (SELECT MIN(punch_time) 
                                 FROM attendances a2 
                                 WHERE a2.employee_id = a1.employee_id 
                                   AND DATE(a2.punch_time) = DATE(a1.punch_time) 
                                   AND a2.punch_type = 'check_in'),
                                punch_time
                            ) / 60.0
                        ELSE 0
                    END) as work_hours
                FROM attendances a1
                WHERE punch_time BETWEEN ? AND ?
                  AND punch_type IN ('check_in', 'check_out')
                GROUP BY employee_id, DATE(punch_time)
                HAVING work_hours > 0
            ) as daily_hours
        ", [$startDate, $endDate]);

        return $result[0]->avg_hours ?? 0;
    }

    private function getWeeklyAttendanceData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('D'),
                'checkins' => Attendance::whereDate('punch_time', $date)
                    ->where('punch_type', 'check_in')
                    ->count(),
                'checkouts' => Attendance::whereDate('punch_time', $date)
                    ->where('punch_type', 'check_out')
                    ->count(),
                'present' => Attendance::whereDate('punch_time', $date)
                    ->where('punch_type', 'check_in')
                    ->pluck('employee_id')
                    ->unique()
                    ->count(),
            ];
        }
        return $data;
    }

    private function getDepartmentAttendanceData($date): array
    {
        return DB::table('employees')
            ->leftJoin('attendances', function ($join) use ($date) {
                $join->on('employees.id', '=', 'attendances.employee_id')
                     ->whereDate('attendances.punch_time', $date)
                     ->where('attendances.punch_type', 'check_in');
            })
            ->select(
                'employees.department',
                DB::raw('COUNT(DISTINCT employees.id) as total_employees'),
                DB::raw('COUNT(DISTINCT attendances.employee_id) as present_employees')
            )
            ->groupBy('employees.department')
            ->orderBy('present_employees', 'desc')
            ->get()
            ->toArray();
    }

    private function getVerificationMethodStats($date): array
    {
        return Attendance::whereDate('punch_time', $date)
            ->select('verification_type', DB::raw('count(*) as count'))
            ->groupBy('verification_type')
            ->pluck('count', 'verification_type')
            ->toArray();
    }

    private function generateChartData($startDate, $endDate, $type): array
    {
        $data = [];
        
        if ($type === 'daily') {
            $period = CarbonPeriod::create($startDate, $endDate);
            foreach ($period as $date) {
                $data[] = [
                    'date' => $date->format('Y-m-d'),
                    'checkins' => Attendance::whereDate('punch_time', $date)
                        ->where('punch_type', 'check_in')
                        ->count(),
                    'present' => Attendance::whereDate('punch_time', $date)
                        ->where('punch_type', 'check_in')
                        ->pluck('employee_id')
                        ->unique()
                        ->count(),
                    'late' => Attendance::whereDate('punch_time', $date)
                        ->where('punch_type', 'check_in')
                        ->where('is_exception', true)
                        ->count(),
                ];
            }
        } elseif ($type === 'weekly') {
            // Group by week
            $weeks = DB::select("
                SELECT 
                    YEARWEEK(punch_time, 1) as week,
                    MIN(DATE(punch_time)) as week_start,
                    MAX(DATE(punch_time)) as week_end,
                    COUNT(CASE WHEN punch_type = 'check_in' THEN 1 END) as checkins,
                    COUNT(DISTINCT CASE WHEN punch_type = 'check_in' THEN employee_id END) as present,
                    COUNT(CASE WHEN punch_type = 'check_in' AND is_exception = 1 THEN 1 END) as late
                FROM attendances
                WHERE punch_time BETWEEN ? AND ?
                GROUP BY YEARWEEK(punch_time, 1)
                ORDER BY week
            ", [$startDate, $endDate]);

            foreach ($weeks as $week) {
                $data[] = [
                    'week' => $week->week,
                    'week_start' => $week->week_start,
                    'week_end' => $week->week_end,
                    'checkins' => $week->checkins,
                    'present' => $week->present,
                    'late' => $week->late,
                ];
            }
        }

        return $data;
    }
}
