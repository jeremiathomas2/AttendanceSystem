@extends('layouts.app')

@section('page-title', 'Employees Management')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">Employees Management</h1>
            <p class="text-muted mb-0">Manage employee information and assignments</p>
        </div>
        <div>
            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Employee
            </a>
        </div>
    </div>
</div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('employees.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Name, ID, Email..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Department</label>
                        <select name="department" class="form-select">
                            <option value="">All Departments</option>
                            <option value="Information Technology" {{ request('department') == 'Information Technology' ? 'selected' : '' }}>IT</option>
                            <option value="Human Resources" {{ request('department') == 'Human Resources' ? 'selected' : '' }}>HR</option>
                            <option value="Finance" {{ request('department') == 'Finance' ? 'selected' : '' }}>Finance</option>
                            <option value="Operations" {{ request('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
                            <option value="Marketing" {{ request('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="on_leave" {{ request('status') == 'on_leave' ? 'selected' : '' }}>On Leave</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $employees->total() }}</h4>
                            <p class="mb-0">Total Employees</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $employees->where('employment_status', 'active')->count() }}</h4>
                            <p class="mb-0">Active Employees</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $employees->where('employment_status', 'on_leave')->count() }}</h4>
                            <p class="mb-0">On Leave</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $employees->groupBy('department')->count() }}</h4>
                            <p class="mb-0">Departments</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Employees List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>RFID Card</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->employee_id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                        {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
                                    </div>
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                </div>
                            </td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->department }}</td>
                            <td>{{ $employee->position }}</td>
                            <td>
                                <span class="badge bg-{{ $employee->employment_status == 'active' ? 'success' : ($employee->employment_status == 'terminated' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($employee->employment_status) }}
                                </span>
                            </td>
                            <td>{{ $employee->rfid_card }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-info" onclick="viewAttendance({{ $employee->id }})" title="Attendance">
                                        <i class="fas fa-clock"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" onclick="assignDevices({{ $employee->id }})" title="Assign Devices">
                                        <i class="fas fa-mobile-alt"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteEmployee({{ $employee->id }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No employees found</p>
                                <a href="{{ route('employees.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add First Employee
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} employees
                </div>
                <div>
                    {{ $employees->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Employee Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="attendanceContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading attendance data...</p>
                </div>
                <div class="modal-body">
                    <div id="attendanceContent">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading attendance data...</p>
            <div class="modal-body">
                <div id="deviceContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading devices...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function viewAttendance(employeeId) {
    const modal = new bootstrap.Modal(document.getElementById('attendanceModal'));
    const content = document.getElementById('attendanceContent');
    
    fetch(`/employees/${employeeId}/attendance`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                content.innerHTML = generateAttendanceHTML(data.data);
                modal.show();
            } else {
                content.innerHTML = '<div class="alert alert-danger">Failed to load attendance data</div>';
                modal.show();
            }
        })
        .catch(error => {
            content.innerHTML = '<div class="alert alert-danger">Error loading attendance data</div>';
            modal.show();
        });
}

function assignDevices(employeeId) {
    const modal = new bootstrap.Modal(document.getElementById('deviceModal'));
    const content = document.getElementById('deviceContent');
    
    fetch('/devices')
        .then(response => response.text())
        .then(html => {
            // Parse devices from the HTML (simplified approach)
            content.innerHTML = `
                <form id="deviceAssignForm">
                    <div class="mb-3">
                        <label class="form-label">Select Devices</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="device1">
                            <label class="form-check-label" for="device1">Main Entrance Terminal</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="2" id="device2">
                            <label class="form-check-label" for="device2">Server Room Terminal</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Assign Devices</button>
                </form>
            `;
            modal.show();
        });
}

function deleteEmployee(employeeId) {
    if (confirm('Are you sure you want to delete this employee? This action cannot be undone.')) {
        fetch(`/employees/${employeeId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                location.reload();
            } else {
                alert('Failed to delete employee: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error deleting employee');
        });
    }
}

function generateAttendanceHTML(attendances) {
    if (attendances.data.length === 0) {
        return '<div class="alert alert-info">No attendance records found</div>';
    }
    
    let html = '<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th>Time</th><th>Type</th><th>Device</th><th>Method</th></tr></thead><tbody>';
    
    attendances.data.forEach(record => {
        html += `
            <tr>
                <td>${new Date(record.punch_time).toLocaleDateString()}</td>
                <td>${new Date(record.punch_time).toLocaleTimeString()}</td>
                <td><span class="badge bg-primary">${record.punch_type.replace('_', ' ')}</span></td>
                <td>${record.device ? record.device.device_name : 'N/A'}</td>
                <td>${record.verification_type}</td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    return html;
}
</script>
@endpush
