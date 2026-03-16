@extends('layouts.app-sidebar')

@section('page-title', 'Dashboard')
@section('breadcrumb', 'Home / Dashboard')

@section('content')
<!-- Dashboard Content -->
<div class="space-y-6">
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Total Employees</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $totalEmployees ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-white/80">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>12% from last month</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Present Today</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $presentToday ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-check text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-white/80">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>8% from yesterday</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Active Devices</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $activeDevices ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-fingerprint text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-white/80">
                <i class="fas fa-check mr-1"></i>
                <span>All systems operational</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm">Attendance Rate</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $attendanceRate ?? 0 }}%</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-white/80">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>3% improvement</span>
            </div>
        </div>
    </div>
    
    <!-- Charts and Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Attendance Chart -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Weekly Attendance Trend</h3>
                <select class="text-sm border border-gray-300 rounded-lg px-3 py-1 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option>This Week</option>
                    <option>Last Week</option>
                    <option>This Month</option>
                </select>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
        
        <!-- Recent Activities -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activities</h3>
            <div class="space-y-3">
                <div class="flex items-start space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">John Doe checked in</p>
                        <p class="text-xs text-gray-500">2 minutes ago</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">Device ZKT-8000 synced</p>
                        <p class="text-xs text-gray-500">15 minutes ago</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2"></div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">New employee added</p>
                        <p class="text-xs text-gray-500">1 hour ago</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-2 h-2 bg-red-500 rounded-full mt-2"></div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-900">Device offline: ZKT-7001</p>
                        <p class="text-xs text-gray-500">2 hours ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions & Device Status -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <button onclick="quickAction('syncDevices')" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors text-center">
                    <i class="fas fa-sync text-2xl text-indigo-600 mb-2"></i>
                    <p class="text-sm font-medium text-gray-900">Sync Devices</p>
                </button>
                <button onclick="quickAction('exportToday')" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors text-center">
                    <i class="fas fa-download text-2xl text-green-600 mb-2"></i>
                    <p class="text-sm font-medium text-gray-900">Export Today</p>
                </button>
                <button onclick="quickAction('addEmployee')" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors text-center">
                    <i class="fas fa-user-plus text-2xl text-blue-600 mb-2"></i>
                    <p class="text-sm font-medium text-gray-900">Add Employee</p>
                </button>
                <button onclick="quickAction('generateReport')" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors text-center">
                    <i class="fas fa-chart-bar text-2xl text-purple-600 mb-2"></i>
                    <p class="text-sm font-medium text-gray-900">Generate Report</p>
                </button>
            </div>
        </div>
        
        <!-- Device Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Device Status</h3>
                <button class="text-sm text-indigo-600 hover:text-indigo-800">View All</button>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">ZKT-8000</p>
                            <p class="text-xs text-gray-500">Main Office</p>
                        </div>
                    </div>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Online</span>
                </div>
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">ZKT-7001</p>
                            <p class="text-xs text-gray-500">Entrance</p>
                        </div>
                    </div>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Online</span>
                </div>
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">ZKT-6002</p>
                            <p class="text-xs text-gray-500">Back Office</p>
                        </div>
                    </div>
                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Offline</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize Chart
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Present',
                data: [65, 78, 82, 75, 88, 45, 30],
                borderColor: 'rgb(79, 70, 229)',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.3
            }, {
                label: 'Absent',
                data: [15, 12, 8, 15, 2, 5, 10],
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 2,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: {
                        size: 14
                    },
                    bodyFont: {
                        size: 13
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 12
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        font: {
                            size: 12
                        },
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            elements: {
                point: {
                    radius: 4,
                    hoverRadius: 6,
                    borderWidth: 2,
                    backgroundColor: '#fff'
                },
                line: {
                    borderWidth: 3
                }
            }
        }
    });
});

// Quick Actions
function quickAction(action) {
    switch(action) {
        case 'syncDevices':
            if (confirm('Sync all devices? This may take a few minutes.')) {
                showNotification('Devices sync started...', 'info');
            }
            break;
        case 'exportToday':
            window.open('/reports/export?date=today', '_blank');
            break;
        case 'addEmployee':
            window.location.href = '{{ route("employees.create") }}';
            break;
        case 'generateReport':
            window.location.href = '{{ route("reports-system.index") }}';
            break;
    }
}
</script>
@endsection
