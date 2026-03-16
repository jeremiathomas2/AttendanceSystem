@extends('layouts.app-sidebar')

@section('page-title', 'Advanced Employee Management')
@section('breadcrumb', 'Employees / Advanced Management')

@section('content')
<!-- Advanced Content Area with Components -->
<x-advanced-content 
    title="Employee Management" 
    :actions="[
        ['type' => 'link', 'label' => 'Add Employee', 'url' => route('employees.create'), 'icon' => 'fas fa-plus'],
        ['type' => 'button', 'label' => 'Bulk Import', 'onclick' => 'bulkImport()', 'icon' => 'fas fa-upload'],
        ['type' => 'button', 'label' => 'Export', 'onclick' => 'exportEmployees()', 'icon' => 'fas fa-download']
    ]"
    :stats="[
        ['label' => 'Total Employees', 'value' => $totalEmployees ?? 0, 'icon' => 'fas fa-users', 'color' => 'blue', 'change' => '+12%', 'change_type' => 'up'],
        ['label' => 'Active Today', 'value' => $activeToday ?? 0, 'icon' => 'fas fa-user-check', 'color' => 'green', 'change' => '+8%', 'change_type' => 'up'],
        ['label' => 'On Leave', 'value' => $onLeave ?? 0, 'icon' => 'fas fa-calendar-times', 'color' => 'yellow', 'change' => '-2%', 'change_type' => 'down'],
        ['label' => 'New This Month', 'value' => $newThisMonth ?? 0, 'icon' => 'fas fa-user-plus', 'color' => 'purple', 'change' => '+15%', 'change_type' => 'up'],
        ['label' => 'Departments', 'value' => $departments ?? 0, 'icon' => 'fas fa-building', 'color' => 'indigo']
    ]"
>
    <!-- Custom Filters for Employees -->
    <div class="col-md-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
        <select name="department" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">All Departments</option>
            <option value="Information Technology">IT</option>
            <option value="Human Resources">HR</option>
            <option value="Finance">Finance</option>
            <option value="Operations">Operations</option>
            <option value="Marketing">Marketing</option>
        </select>
    </div>
    
    <div class="col-md-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Employment Status</label>
        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="terminated">Terminated</option>
            <option value="suspended">Suspended</option>
            <option value="on_leave">On Leave</option>
        </select>
    </div>
</x-advanced-content>

<!-- Tab Navigation -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8 px-6" aria-label="Tabs">
            <button onclick="switchTab('all')" id="tab-all" class="tab-button py-4 px-1 border-b-2 border-indigo-500 font-medium text-sm text-indigo-600">
                All Employees
            </button>
            <button onclick="switchTab('active')" id="tab-active" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                Active Only
            </button>
            <button onclick="switchTab('recent')" id="tab-recent" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                Recently Added
            </button>
            <button onclick="switchTab('department')" id="tab-department" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                By Department
            </button>
        </nav>
    </div>
</div>

<!-- Tab Content -->
<div id="tab-content">
    <!-- All Employees Tab -->
    <div id="content-all" class="tab-content">
        <!-- View Toggle Container -->
        <div id="tableView-all">
            <x-data-table 
                title="Employee Directory"
                :data="$employees ?? collect([])"
                :columns="[
                    [
                        'title' => 'Employee',
                        'key' => 'name',
                        'type' => 'avatar',
                        'value' => fn($item) => $item->name,
                        'subtitle' => fn($item) => $item->email
                    ],
                    [
                        'title' => 'Employee ID',
                        'key' => 'employee_id',
                        'value' => fn($item) => $item->employee_id ?? 'EMP-' . str_pad($item->id, 4, '0', STR_PAD_LEFT)
                    ],
                    [
                        'title' => 'Department',
                        'key' => 'department',
                        'type' => 'badge',
                        'value' => fn($item) => $item->department ?? 'Unassigned',
                        'colors' => [
                            'Information Technology' => 'bg-blue-100 text-blue-800',
                            'Human Resources' => 'bg-green-100 text-green-800',
                            'Finance' => 'bg-yellow-100 text-yellow-800',
                            'Operations' => 'bg-purple-100 text-purple-800',
                            'Marketing' => 'bg-pink-100 text-pink-800',
                            'Unassigned' => 'bg-gray-100 text-gray-800'
                        ]
                    ],
                    [
                        'title' => 'Position',
                        'key' => 'position',
                        'value' => fn($item) => $item->position ?? 'N/A'
                    ],
                    [
                        'title' => 'Status',
                        'key' => 'status',
                        'type' => 'badge',
                        'value' => fn($item) => $item->employment_status ?? 'active',
                        'colors' => [
                            'active' => 'bg-green-100 text-green-800',
                            'terminated' => 'bg-red-100 text-red-800',
                            'suspended' => 'bg-yellow-100 text-yellow-800',
                            'on_leave' => 'bg-blue-100 text-blue-800'
                        ]
                    ],
                    [
                        'title' => 'Date Joined',
                        'key' => 'created_at',
                        'type' => 'date',
                        'value' => fn($item) => $item->created_at
                    ]
                ]"
                :actions="[
                    ['type' => 'view', 'onclick' => 'viewEmployee', 'icon' => 'fas fa-eye', 'title' => 'View Details'],
                    ['type' => 'edit', 'url' => fn($item) => route('employees.edit', $item), 'icon' => 'fas fa-edit', 'title' => 'Edit Employee'],
                    ['type' => 'delete', 'onclick' => 'deleteEmployee', 'icon' => 'fas fa-trash', 'title' => 'Delete Employee']
                ]"
                :pagination="$pagination ?? null"
                :show-bulk-actions="true"
                :show-view-toggle="true"
                empty-message="No employees found"
                empty-icon="fas fa-users"
                :empty-action="['label' => 'Add Your First Employee', 'onclick' => 'window.location.href=\"' . route('employees.create') . '\"', 'icon' => 'fas fa-plus']"
            />
        </div>
        
        <!-- Grid View (Hidden by default) -->
        <div id="gridView-all" class="hidden">
            <x-card-grid 
                :data="$employees ?? collect([])"
                :columns="3"
                :show-actions="true"
                empty-message="No employees found"
                empty-icon="fas fa-users"
            >
                @foreach($employees ?? [] as $employee)
                    <div class="employee-card" data-id="{{ $employee->id }}">
                        <!-- Card content will be automatically generated -->
                    </div>
                @endforeach
            </x-card-grid>
        </div>
    </div>
    
    <!-- Other tabs would have similar content structures -->
    <div id="content-active" class="tab-content hidden">
        <div class="text-center py-12">
            <i class="fas fa-user-check text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg font-medium">Active Employees Only</p>
            <p class="text-gray-400 text-sm mt-1">Showing only active employee records</p>
        </div>
    </div>
    
    <div id="content-recent" class="tab-content hidden">
        <div class="text-center py-12">
            <i class="fas fa-clock text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg font-medium">Recently Added</p>
            <p class="text-gray-400 text-sm mt-1">Employees added in the last 30 days</p>
        </div>
    </div>
    
    <div id="content-department" class="tab-content hidden">
        <div class="text-center py-12">
            <i class="fas fa-building text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg font-medium">Department View</p>
            <p class="text-gray-400 text-sm mt-1">Employees organized by department</p>
        </div>
    </div>
</div>

<!-- Quick Stats Panel -->
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Attendance Rate</h3>
            <i class="fas fa-chart-line text-indigo-600"></i>
        </div>
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">This Week</span>
                <span class="text-sm font-medium text-gray-900">94.5%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2 rounded-full" style="width: 94.5%"></div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Device Coverage</h3>
            <i class="fas fa-fingerprint text-green-600"></i>
        </div>
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Assigned</span>
                <span class="text-sm font-medium text-gray-900">87%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 h-2 rounded-full" style="width: 87%"></div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Profile Completion</h3>
            <i class="fas fa-user-check text-blue-600"></i>
        </div>
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Complete</span>
                <span class="text-sm font-medium text-gray-900">78%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-blue-500 to-cyan-600 h-2 rounded-full" style="width: 78%"></div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Training Status</h3>
            <i class="fas fa-graduation-cap text-purple-600"></i>
        </div>
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Certified</span>
                <span class="text-sm font-medium text-gray-900">92%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-purple-500 to-pink-600 h-2 rounded-full" style="width: 92%"></div>
            </div>
        </div>
    </div>
</div>

<!-- Activity Timeline -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
        <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
    </div>
    <div class="p-6">
        <div class="space-y-4">
            <div class="flex items-start space-x-3">
                <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                <div class="flex-1">
                    <p class="text-sm text-gray-900"><strong>John Doe</strong> checked in at Main Office</p>
                    <p class="text-xs text-gray-500">2 minutes ago</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                <div class="flex-1">
                    <p class="text-sm text-gray-900"><strong>Jane Smith</strong> profile updated</p>
                    <p class="text-xs text-gray-500">15 minutes ago</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2"></div>
                <div class="flex-1">
                    <p class="text-sm text-gray-900"><strong>Mike Johnson</strong> assigned to device ZKT-8000</p>
                    <p class="text-xs text-gray-500">1 hour ago</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <div class="w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                <div class="flex-1">
                    <p class="text-sm text-gray-900"><strong>Sarah Wilson</strong> completed training module</p>
                    <p class="text-xs text-gray-500">2 hours ago</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Tab switching functionality
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active state from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('border-indigo-500', 'text-indigo-600');
        button.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected tab content
    document.getElementById('content-' + tabName).classList.remove('hidden');
    
    // Add active state to selected tab
    const activeTab = document.getElementById('tab-' + tabName);
    activeTab.classList.remove('border-transparent', 'text-gray-500');
    activeTab.classList.add('border-indigo-500', 'text-indigo-600');
}

// View toggle functionality
function toggleView(viewType) {
    const tableView = document.getElementById('tableView-all');
    const gridView = document.getElementById('gridView-all');
    
    if (viewType === 'grid') {
        tableView.classList.add('hidden');
        gridView.classList.remove('hidden');
    } else {
        gridView.classList.add('hidden');
        tableView.classList.remove('hidden');
    }
}

// Employee actions
function viewEmployee(id) {
    window.location.href = `/employees/${id}`;
}

function deleteEmployee(id) {
    if (confirm('Are you sure you want to delete this employee?')) {
        showNotification('Employee deleted successfully', 'success');
    }
}

function bulkImport() {
    window.location.href = '/employees/import';
}

function exportEmployees() {
    window.open('/employees/export', '_blank');
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Set initial tab
    switchTab('all');
});
</script>
@endsection
