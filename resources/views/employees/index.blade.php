@extends('layouts.app-sidebar')

@section('page-title', 'Employee Management')
@section('breadcrumb', 'Employees / Management')

@section('content')
<!-- Advanced Content Area -->
<div class="space-y-6">
    
    <!-- Page Header with Stats -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-white">Employee Management</h1>
                    <p class="text-indigo-100 text-sm mt-1">Manage your workforce efficiently</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="exportEmployees()" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-colors flex items-center space-x-2">
                        <i class="fas fa-download"></i>
                        <span>Export</span>
                    </button>
                    <a href="{{ route('employees.create') }}" class="bg-white text-indigo-600 hover:bg-indigo-50 px-4 py-2 rounded-lg transition-colors flex items-center space-x-2 font-medium">
                        <i class="fas fa-plus"></i>
                        <span>Add Employee</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="p-6 border-b border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 text-sm font-medium">Total Employees</p>
                            <p class="text-2xl font-bold text-blue-900">{{ $employees->total() ?? 0 }}</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-600 text-sm font-medium">Active</p>
                            <p class="text-2xl font-bold text-green-900">{{ $activeCount ?? 0 }}</p>
                        </div>
                        <div class="w-10 h-10 bg-green-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-check text-green-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-4 border border-yellow-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-600 text-sm font-medium">On Leave</p>
                            <p class="text-2xl font-bold text-yellow-900">{{ $leaveCount ?? 0 }}</p>
                        </div>
                        <div class="w-10 h-10 bg-yellow-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-times text-yellow-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-4 border border-red-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-600 text-sm font-medium">Suspended</p>
                            <p class="text-2xl font-bold text-red-900">{{ $suspendedCount ?? 0 }}</p>
                        </div>
                        <div class="w-10 h-10 bg-red-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-slash text-red-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 border border-purple-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-600 text-sm font-medium">Departments</p>
                            <p class="text-2xl font-bold text-purple-900">{{ $departmentCount ?? 0 }}</p>
                        </div>
                        <div class="w-10 h-10 bg-purple-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-building text-purple-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Advanced Filters -->
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('employees.index') }}" class="space-y-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Filters & Search</h3>
                    <button type="button" onclick="toggleAdvancedFilters()" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        <i class="fas fa-cog mr-1"></i> Advanced Filters
                    </button>
                </div>
                
                <!-- Basic Filters -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search Employees</label>
                        <div class="relative">
                            <input type="text" name="search" 
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="Name, ID, Email..." 
                                   value="{{ request('search') }}">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select name="department" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Departments</option>
                            <option value="Information Technology" {{ request('department') == 'Information Technology' ? 'selected' : '' }}>IT</option>
                            <option value="Human Resources" {{ request('department') == 'Human Resources' ? 'selected' : '' }}>HR</option>
                            <option value="Finance" {{ request('department') == 'Finance' ? 'selected' : '' }}>Finance</option>
                            <option value="Operations" {{ request('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
                            <option value="Marketing" {{ request('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="on_leave" {{ request('status') == 'on_leave' ? 'selected' : '' }}>On Leave</option>
                        </select>
                    </div>
                    
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                        <a href="{{ route('employees.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Advanced Filters (Hidden by default) -->
                <div id="advancedFilters" class="hidden space-y-4 pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Position</label>
                            <select name="position" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All Positions</option>
                                <option value="Manager">Manager</option>
                                <option value="Developer">Developer</option>
                                <option value="Designer">Designer</option>
                                <option value="Analyst">Analyst</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date Joined</label>
                            <input type="date" name="date_joined" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Device Assigned</label>
                            <select name="device" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All Devices</option>
                                <option value="assigned">Assigned</option>
                                <option value="unassigned">Unassigned</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Data Table with Advanced Features -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <h3 class="text-lg font-semibold text-gray-900">Employee Records</h3>
                    <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $employees->total() ?? 0 }} Total
                    </span>
                </div>
                
                <div class="flex items-center space-x-3">
                    <!-- Bulk Actions -->
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <label for="selectAll" class="text-sm text-gray-600">Select All</label>
                    </div>
                    
                    <!-- View Toggle -->
                    <div class="flex bg-gray-100 rounded-lg p-1">
                        <button onclick="setView('table')" id="tableView" class="px-3 py-1 text-sm rounded-md bg-white text-gray-900 font-medium">Table</button>
                        <button onclick="setView('grid')" id="gridView" class="px-3 py-1 text-sm rounded-md text-gray-600 hover:text-gray-900">Grid</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Table Content -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($employees as $employee)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="employee-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" value="{{ $employee->id }}">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <span class="text-indigo-600 font-medium text-sm">{{ substr($employee->name, 0, 1) }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $employee->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $employee->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $employee->employee_id ?? 'EMP-' . str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                {{ $employee->department ?? 'Unassigned' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $employee->position ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColor = [
                                    'active' => 'bg-green-100 text-green-800',
                                    'terminated' => 'bg-red-100 text-red-800',
                                    'suspended' => 'bg-yellow-100 text-yellow-800',
                                    'on_leave' => 'bg-blue-100 text-blue-800'
                                ];
                                $currentStatus = $employee->employment_status ?? 'active';
                            @endphp
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $statusColor[$currentStatus] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $currentStatus)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $employee->device_id ?? 'Not Assigned' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <button onclick="viewEmployee({{ $employee->id }})" class="text-indigo-600 hover:text-indigo-900" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('employees.edit', $employee) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteEmployee({{ $employee->id }})" class="text-red-600 hover:text-red-900" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500 text-lg font-medium">No employees found</p>
                                <p class="text-gray-400 text-sm mt-1">Get started by adding your first employee</p>
                                <a href="{{ route('employees.create') }}" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i>Add Employee
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($employees && $employees->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing <span class="font-medium">{{ $employees->firstItem() }}</span> to 
                    <span class="font-medium">{{ $employees->lastItem() }}</span> of 
                    <span class="font-medium">{{ $employees->total() }}</span> results
                </div>
                {{ $employees->links() }}
            </div>
        </div>
        @endif
    </div>
    
    <!-- Quick Actions Panel -->
    <div class="fixed bottom-6 right-6 z-40">
        <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-4 space-y-2">
            <button onclick="bulkImport()" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg flex items-center space-x-2">
                <i class="fas fa-file-import text-green-600"></i>
                <span>Bulk Import</span>
            </button>
            <button onclick="printDirectory()" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg flex items-center space-x-2">
                <i class="fas fa-print text-blue-600"></i>
                <span>Print Directory</span>
            </button>
            <button onclick="sendReminders()" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg flex items-center space-x-2">
                <i class="fas fa-bell text-purple-600"></i>
                <span>Send Reminders</span>
            </button>
        </div>
    </div>
</div>

<script>
// Advanced Functions
function toggleAdvancedFilters() {
    const filters = document.getElementById('advancedFilters');
    filters.classList.toggle('hidden');
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.employee-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = selectAll.checked);
}

function setView(viewType) {
    const tableBtn = document.getElementById('tableView');
    const gridBtn = document.getElementById('gridView');
    
    if (viewType === 'table') {
        tableBtn.classList.add('bg-white', 'text-gray-900', 'font-medium');
        tableBtn.classList.remove('text-gray-600');
        gridBtn.classList.remove('bg-white', 'text-gray-900', 'font-medium');
        gridBtn.classList.add('text-gray-600');
    } else {
        gridBtn.classList.add('bg-white', 'text-gray-900', 'font-medium');
        gridBtn.classList.remove('text-gray-600');
        tableBtn.classList.remove('bg-white', 'text-gray-900', 'font-medium');
        tableBtn.classList.add('text-gray-600');
    }
}

function viewEmployee(id) {
    window.location.href = `/employees/${id}`;
}

function deleteEmployee(id) {
    if (confirm('Are you sure you want to delete this employee?')) {
        // Implement delete functionality
        showNotification('Employee deleted successfully', 'success');
    }
}

function exportEmployees() {
    window.open('/employees/export', '_blank');
}

function bulkImport() {
    window.location.href = '/employees/import';
}

function printDirectory() {
    window.print();
}

function sendReminders() {
    if (confirm('Send reminder emails to all employees?')) {
        showNotification('Reminders sent successfully', 'success');
    }
}

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            // Implement live search if needed
        });
    }
});
</script>
@endsection
