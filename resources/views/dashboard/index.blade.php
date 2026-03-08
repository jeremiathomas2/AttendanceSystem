<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Attendance System - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card { 
            @apply bg-white rounded-lg shadow-md p-6; 
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .stat-card { 
            @apply bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-lg p-6; 
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.25), 0 10px 10px -5px rgba(79, 70, 229, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .stat-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 20px 35px -5px rgba(79, 70, 229, 0.35), 0 15px 15px -5px rgba(79, 70, 229, 0.08);
        }
        
        .status-online { 
            @apply bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold; 
            border: 1px solid #10b981;
        }
        
        .status-offline { 
            @apply bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold; 
            border: 1px solid #ef4444;
        }
        
        /* Enhanced Sidebar Styles */
        .sidebar-nav {
            @apply relative;
        }
        
        .sidebar-nav .nav-item {
            @apply flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 font-medium;
            color: #374151;
        }
        
        .sidebar-nav .nav-item:hover {
            @apply bg-gray-50;
            color: #1f2937;
            transform: translateX(2px);
        }
        
        .sidebar-nav .nav-item.active {
            @apply bg-indigo-50 text-indigo-700;
            font-weight: 600;
            border-left: 4px solid #4f46e5;
        }
        
        .sidebar-nav .nav-item i {
            @apply text-lg w-5;
        }
        
        /* Enhanced Header Styles */
        .header-custom {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }
        
        /* Enhanced Button Styles */
        .btn-custom-primary {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
        }
        
        .btn-custom-primary:hover {
            background: linear-gradient(135deg, #4338ca, #4f46e5);
            transform: translateY(-1px);
            box-shadow: 0 8px 12px -1px rgba(79, 70, 229, 0.4);
        }
        
        /* Enhanced Table Styles */
        .table-custom {
            background: #ffffff;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }
        
        .table-custom thead th {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #e5e7eb;
            color: #374151;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }
        
        .table-custom tbody tr:hover {
            background: #f8fafc;
        }
        
        /* Enhanced Form Controls */
        .form-control-custom {
            background-color: #ffffff;
            border: 2px solid #e5e7eb;
            color: #1f2937;
            font-weight: 500;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        
        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: #4f46e5;
            color: #1f2937;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }
        
        /* Enhanced Text Colors */
        .text-primary-custom {
            color: #4f46e5 !important;
        }
        
        .text-secondary-custom {
            color: #6b7280 !important;
        }
        
        .text-muted-custom {
            color: #9ca3af !important;
        }
        
        /* Enhanced Background */
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #1f2937;
        }
        
        /* Enhanced Badge Styles */
        .badge-custom {
            font-weight: 600;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
        }
        
        .badge-success-custom {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .badge-warning-custom {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }
        
        .badge-danger-custom {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .badge-info-custom {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header-custom">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-fingerprint text-primary-custom text-2xl mr-3"></i>
                    <h1 class="text-xl font-bold text-secondary-custom">Time Attendance System</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-secondary-custom">Last updated: <span id="lastUpdated">--</span></span>
                    <button onclick="refreshData()" class="btn-custom-primary">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                    <div class="relative">
                        <button onclick="toggleProfileMenu()" class="flex items-center space-x-3 text-secondary-custom hover:text-primary-custom transition-colors">
                            <img src="https://picsum.photos/seed/{{ Auth::user()->email }}/32/32.jpg" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full">
                            <div class="text-left">
                                <p class="text-sm font-medium text-secondary-custom">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-muted-custom">{{ Auth::user()->email }}</p>
                            </div>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        
                        <!-- Profile Dropdown Menu -->
                        <div id="profileMenu" class="hidden absolute right-0 mt-2 w-64 glass-effect rounded-xl shadow-2xl border border-white/20 z-50">
                            <div class="p-4 border-b border-white/20">
                                <div class="flex items-center space-x-3">
                                    <div class="relative avatar-glow">
                                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full blur-lg opacity-75"></div>
                                        <img src="https://picsum.photos/seed/{{ Auth::user()->email }}/48/48.jpg" alt="{{ Auth::user()->name }}" class="relative w-12 h-12 rounded-full border-2 border-white/50">
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-white/80">{{ Auth::user()->email }}</p>
                                        <div class="inline-flex items-center mt-1">
                                            <div class="w-2 h-2 bg-green-400 rounded-full mr-1 animate-pulse"></div>
                                            <p class="text-xs text-green-300">Administrator</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="py-2">
                                <a href="{{ route('settings.profile') }}" class="profile-item flex items-center px-4 py-3 text-sm text-white/90 hover:bg-white/10 rounded-lg transition-all duration-300 group">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2 mr-3">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <span class="font-medium">My Profile</span>
                                    <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                </a>
                                <a href="{{ route('settings.account') }}" class="profile-item flex items-center px-4 py-3 text-sm text-white/90 hover:bg-white/10 rounded-lg transition-all duration-300 group">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2 mr-3">
                                        <i class="fas fa-cog text-white"></i>
                                    </div>
                                    <span class="font-medium">Account Settings</span>
                                    <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                </a>
                                <a href="{{ route('settings.password') }}" class="profile-item flex items-center px-4 py-3 text-sm text-white/90 hover:bg-white/10 rounded-lg transition-all duration-300 group">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2 mr-3">
                                        <i class="fas fa-key text-white"></i>
                                    </div>
                                    <span class="font-medium">Change Password</span>
                                    <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                </a>
                                <a href="{{ route('settings.notifications') }}" class="profile-item flex items-center px-4 py-3 text-sm text-white/90 hover:bg-white/10 rounded-lg transition-all duration-300 group relative">
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2 mr-3">
                                        <i class="fas fa-bell text-white"></i>
                                    </div>
                                    <span class="font-medium">Notifications</span>
                                    <div class="absolute top-3 right-3">
                                        <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                                    </div>
                                    <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                </a>
                                <hr class="my-2 border-white/20">
                                <form method="POST" action="{{ route('logout') }}" id="logoutForm" class="block">
                                    @csrf
                                    <button type="submit" id="logoutBtn" class="profile-item w-full text-left px-4 py-3 text-sm text-red-300 hover:bg-white/10 rounded-lg transition-all duration-300 flex items-center group">
                                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2 mr-3">
                                            <i class="fas fa-sign-out-alt text-white"></i>
                                        </div>
                                        <span class="font-medium">Logout</span>
                                        <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Employees Card -->
            <div class="relative group cursor-pointer transform transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3">
                            <i class="fas fa-users text-2xl text-white"></i>
                        </div>
                        <div class="text-right">
                            <span class="text-white/80 text-xs uppercase tracking-wider">Total</span>
                            <p class="text-3xl font-bold text-white" id="totalEmployees">--</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-indigo-100 text-sm font-medium">Total Employees</p>
                        <div class="flex items-center text-indigo-100">
                            <i class="fas fa-arrow-up text-xs mr-1"></i>
                            <span class="text-xs">12%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Present Today Card -->
            <div class="relative group cursor-pointer transform transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3">
                            <i class="fas fa-user-check text-2xl text-white"></i>
                        </div>
                        <div class="text-right">
                            <span class="text-white/80 text-xs uppercase tracking-wider">Present</span>
                            <p class="text-3xl font-bold text-white" id="presentToday">--</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-emerald-100 text-sm font-medium">Present Today</p>
                        <div class="flex items-center text-emerald-100">
                            <i class="fas fa-arrow-up text-xs mr-1"></i>
                            <span class="text-xs">8%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Late Arrivals Card -->
            <div class="relative group cursor-pointer transform transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-r from-amber-500 to-orange-600 rounded-xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative bg-gradient-to-r from-amber-500 to-orange-600 rounded-xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3">
                            <i class="fas fa-clock text-2xl text-white"></i>
                        </div>
                        <div class="text-right">
                            <span class="text-white/80 text-xs uppercase tracking-wider">Late</span>
                            <p class="text-3xl font-bold text-white" id="lateArrivals">--</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-amber-100 text-sm font-medium">Late Arrivals</p>
                        <div class="flex items-center text-amber-100">
                            <i class="fas fa-arrow-down text-xs mr-1"></i>
                            <span class="text-xs">3%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Online Devices Card -->
            <div class="relative group cursor-pointer transform transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-r from-rose-500 to-red-600 rounded-xl blur-lg opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative bg-gradient-to-r from-rose-500 to-red-600 rounded-xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3">
                            <i class="fas fa-server text-2xl text-white"></i>
                        </div>
                        <div class="text-right">
                            <span class="text-white/80 text-xs uppercase tracking-wider">Online</span>
                            <p class="text-3xl font-bold text-white" id="onlineDevices">--</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-rose-100 text-sm font-medium">Online Devices</p>
                        <div class="flex items-center text-rose-100">
                            <div class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></div>
                            <span class="text-xs">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Left Sidebar with Modern Navigation -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md h-full">
                <!-- Sidebar Header -->
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-fingerprint text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-secondary-custom">Time Attendance</h3>
                            <p class="text-xs text-muted-custom">Admin Portal</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="p-4 space-y-2">
                    <!-- Dashboard -->
                    <a href="/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition-colors group">
                        <i class="fas fa-home text-lg w-5"></i>
                        <span class="font-medium">Dashboard</span>
                        <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>

                    <!-- Employees -->
                    <a href="/employees" class="sidebar-nav nav-item">
                        <i class="fas fa-users text-lg w-5"></i>
                        <span class="font-medium">Employees</span>
                        <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>

                    <!-- Devices -->
                    <a href="/devices" class="sidebar-nav nav-item">
                        <i class="fas fa-server text-lg w-5"></i>
                        <span class="font-medium">Devices</span>
                        <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>

                    <!-- Attendance -->
                    <a href="/attendance" class="sidebar-nav nav-item">
                        <i class="fas fa-clock text-lg w-5"></i>
                        <span class="font-medium">Attendance</span>
                        <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>

                    <!-- Reports -->
                    <a href="/reports" class="sidebar-nav nav-item">
                        <i class="fas fa-chart-bar text-lg w-5"></i>
                        <span class="font-medium">Reports</span>
                        <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>

                    <!-- Settings -->
                    <a href="/settings" class="sidebar-nav nav-item">
                        <i class="fas fa-cog text-lg w-5"></i>
                        <span class="font-medium">Settings</span>
                        <i class="fas fa-chevron-right text-xs ml-auto opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="lg:col-span-3 space-y-6">
            <!-- Main Dashboard Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column - Status Information -->
                <div class="space-y-6">
                    <!-- Device Status -->
                    <div class="card">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-secondary-custom">Device Status</h2>
                        </div>
                        <div id="deviceStatus" class="space-y-3">
                            <div class="text-center text-muted-custom">
                                <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                <p>Loading device status...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Department Stats -->
                    <div class="card">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-secondary-custom">Department Stats</h2>
                        </div>
                        <div id="departmentStats" class="space-y-3">
                            <div class="text-center text-muted-custom">
                                <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                <p>Loading department stats...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Middle & Right Columns - Attendance Data -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Live Attendance -->
                    <div class="card">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-secondary-custom">Live Attendance</h2>
                            <select id="timeFilter" onchange="refreshLiveAttendance()" class="form-control-custom">
                                <option value="30">Last 30 minutes</option>
                                <option value="60">Last 1 hour</option>
                                <option value="180">Last 3 hours</option>
                            </select>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="table-custom min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-custom uppercase">Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-custom uppercase">Employee</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-custom uppercase">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-custom uppercase">Device</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-secondary-custom uppercase">Method</th>
                                    </tr>
                                </thead>
                                <tbody id="liveAttendanceBody" class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-muted-custom">
                                            <i class="fas fa-spinner fa-spin mr-2"></i>Loading attendance data...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Attendance Chart -->
                    <div class="card">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-secondary-custom">Attendance Trends</h2>
                            <select id="chartPeriod" onchange="refreshChart()" class="form-control-custom">
                                <option value="week">This Week</option>
                                <option value="month">This Month</option>
                                <option value="quarter">This Quarter</option>
                                <option value="year">This Year</option>
                            </select>
                        </div>
                        <canvas id="attendanceChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

    <script>
        let attendanceChart = null;

        async function fetchDashboardStats() {
            try {
                const response = await fetch('/api/v1/monitoring/dashboard-stats');
                const data = await response.json();
                
                if (data.status === 'success') {
                    updateStats(data.data);
                    updateDeviceStatus(data.data.devices);
                    updateDepartmentStats(data.data.department_stats);
                    updateRecentActivity(data.data.recent_activity);
                }
            } catch (error) {
                console.error('Error fetching dashboard stats:', error);
            }
        }

        function updateStats(stats) {
            document.getElementById('totalEmployees').textContent = stats.employees.total_employees || 0;
            document.getElementById('presentToday').textContent = stats.today.unique_employees || 0;
            document.getElementById('lateArrivals').textContent = stats.today.late_arrivals || 0;
            document.getElementById('onlineDevices').textContent = stats.devices.online_devices || 0;
        }

        function updateDeviceStatus(devices) {
            const container = document.getElementById('deviceStatus');
            const totalDevices = devices.total_devices || 0;
            const onlineDevices = devices.online_devices || 0;
            const offlineDevices = devices.offline_devices || 0;

            container.innerHTML = `
                <div class="flex justify-between items-center p-3 bg-green-50 rounded">
                    <span class="text-green-800">Online</span>
                    <span class="font-bold text-green-900">${onlineDevices}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-red-50 rounded">
                    <span class="text-red-800">Offline</span>
                    <span class="font-bold text-red-900">${offlineDevices}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-800">Total</span>
                    <span class="font-bold text-gray-900">${totalDevices}</span>
                </div>
            `;
        }

        function updateDepartmentStats(departments) {
            const container = document.getElementById('departmentStats');
            
            if (departments.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center">No department data available</p>';
                return;
            }

            container.innerHTML = departments.map(dept => `
                <div class="p-3 bg-gray-50 rounded">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-900">${dept.department}</span>
                        <span class="text-sm text-gray-600">${dept.total_employees} employees</span>
                    </div>
                    <div class="mt-2">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: ${(dept.active_employees / dept.total_employees) * 100}%"></div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function updateRecentActivity(activities) {
            const container = document.getElementById('recentActivity');
            
            if (activities.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center">No recent activity</p>';
                return;
            }

            container.innerHTML = activities.slice(0, 5).map(activity => `
                <div class="p-3 bg-gray-50 rounded">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">${activity.employee_name}</p>
                            <p class="text-xs text-gray-600">${activity.punch_type} - ${activity.verification_type}</p>
                        </div>
                        <span class="text-xs text-gray-500">${activity.time_ago}</span>
                    </div>
                </div>
            `).join('');
        }

        async function refreshLiveAttendance() {
            const minutes = document.getElementById('timeFilter').value;
            const tbody = document.getElementById('liveAttendanceBody');
            
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        <i class="fas fa-spinner fa-spin mr-2"></i>Loading...
                    </td>
                </tr>
            `;

            try {
                const response = await fetch(`/api/v1/monitoring/live-attendance?minutes=${minutes}`);
                const data = await response.json();
                
                if (data.status === 'success') {
                    updateLiveAttendanceTable(data.data.attendances);
                }
            } catch (error) {
                console.error('Error fetching live attendance:', error);
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-red-500">
                            Failed to load attendance data
                        </td>
                    </tr>
                `;
            }
        }

        function updateLiveAttendanceTable(attendances) {
            const tbody = document.getElementById('liveAttendanceBody');
            
            if (attendances.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No attendance records in the selected time period
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = attendances.map(attendance => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${new Date(attendance.punch_time).toLocaleTimeString()}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${attendance.employee ? attendance.employee.first_name + ' ' + attendance.employee.last_name : 'Unknown'}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full ${
                            attendance.punch_type === 'check_in' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'
                        }">
                            ${attendance.punch_type.replace('_', ' ')}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${attendance.device ? attendance.device.device_name : 'Unknown'}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <i class="fas fa-${getVerificationIcon(attendance.verification_type)} mr-1"></i>
                        ${attendance.verification_type}
                    </td>
                </tr>
            `).join('');
        }

        function getVerificationIcon(type) {
            const icons = {
                'fingerprint': 'fingerprint',
                'face': 'user',
                'rfid': 'credit-card',
                'password': 'key'
            };
            return icons[type] || 'question';
        }

        async function refreshChart() {
            const period = document.getElementById('chartPeriod').value;
            
            try {
                const response = await fetch(`/api/v1/attendances/chart?period=${period}`);
                const data = await response.json();
                
                if (data.status === 'success') {
                    updateChart(data.data.chart_data);
                }
            } catch (error) {
                console.error('Error fetching chart data:', error);
            }
        }

        function updateChart(chartData) {
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            
            if (attendanceChart) {
                attendanceChart.destroy();
            }

            attendanceChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.map(item => item.date || item.day),
                    datasets: [{
                        label: 'Check-ins',
                        data: chartData.map(item => item.checkins),
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        function refreshData() {
            fetchDashboardStats();
            refreshLiveAttendance();
            refreshChart();
            updateLastUpdated();
        }

        function toggleProfileMenu() {
            const menu = document.getElementById('profileMenu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        // Close profile menu when clicking outside
        document.addEventListener('click', function(event) {
            const profileMenu = document.getElementById('profileMenu');
            const profileButton = event.target.closest('button[onclick="toggleProfileMenu()"]');
            
            if (profileMenu && !profileMenu.contains(event.target) && !profileButton) {
                profileMenu.classList.add('hidden');
            }
        });

        // Load notification count periodically
        function updateNotificationBadge() {
            fetch('{{ route("settings.notifications.count") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' && data.count > 0) {
                        const badge = document.querySelector('.bg-red-500.rounded-full');
                        if (badge) {
                            badge.style.display = 'block';
                        }
                    }
                })
                .catch(error => {
                    console.log('Error fetching notification count:', error);
                });
        }

        // Update notification count every 30 seconds
        setInterval(updateNotificationBadge, 30000);
        
        // Initial load
        updateNotificationBadge();

        // Handle logout form submission
        const logoutForm = document.getElementById('logoutForm');
        const logoutBtn = document.getElementById('logoutBtn');
        
        if (logoutForm) {
            logoutForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Show loading state
                if (logoutBtn) {
                    logoutBtn.disabled = true;
                    logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Logging out...';
                    logoutBtn.classList.add('opacity-50');
                }
                
                // Submit the form normally
                fetch(logoutForm.action, {
                    method: 'POST',
                    body: new FormData(logoutForm),
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    }
                })
                .then(response => {
                    if (response.ok) {
                        // Redirect to login page
                        window.location.href = '/login';
                    } else {
                        // Show error and restore button
                        if (logoutBtn) {
                            logoutBtn.disabled = false;
                            logoutBtn.innerHTML = '<i class="fas fa-sign-out-alt mr-2"></i>Logout';
                            logoutBtn.classList.remove('opacity-50');
                        }
                    }
                })
                .catch(error => {
                    console.error('Logout error:', error);
                    // Restore button on error
                    if (logoutBtn) {
                        logoutBtn.disabled = false;
                        logoutBtn.innerHTML = '<i class="fas fa-sign-out-alt mr-2"></i>Logout';
                        logoutBtn.classList.remove('opacity-50');
                    }
                });
            });
        }

        function updateLastUpdated() {
            document.getElementById('lastUpdated').textContent = new Date().toLocaleTimeString();
        }

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            refreshData();
            
            // Auto-refresh every 30 seconds
            setInterval(refreshData, 30000);
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                const menu = document.getElementById('profileMenu');
                const button = event.target.closest('button[onclick="toggleProfileMenu()"]');
                
                if (menu && !button && !menu.contains(event.target)) {
                    menu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
