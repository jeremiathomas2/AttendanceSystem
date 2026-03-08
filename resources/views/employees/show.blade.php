@extends('layouts.app')

@section('page-title', 'Employee Details')

@push('styles')
<style>
    /* Employee Show Page Specific Text Visibility */
    .page-header h1 {
        color: #1f2937 !important;
        font-weight: 700;
    }
    
    .card {
        background: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
    }
    
    .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%) !important;
        border-bottom: 1px solid #e5e7eb !important;
    }
    
    .card-header h5 {
        color: #1f2937 !important;
        font-weight: 600 !important;
    }
    
    .card-body {
        background: #ffffff !important;
    }
    
    .card-body .row > div {
        color: #374151 !important;
    }
    
    .card-body .fw-bold {
        color: #1f2937 !important;
        font-weight: 700 !important;
    }
    
    .badge {
        color: #ffffff !important;
        font-weight: 600 !important;
    }
    
    .table {
        background: #ffffff !important;
        color: #374151 !important;
    }
    
    .table th {
        background: #f8fafc !important;
        color: #1f2937 !important;
        font-weight: 600 !important;
        border-bottom: 2px solid #e5e7eb !important;
    }
    
    .table td {
        color: #374151 !important;
        border-bottom: 1px solid #f3f4f6 !important;
    }
    
    .btn {
        font-weight: 600 !important;
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #f59e0b, #d97706) !important;
        border: none !important;
        color: #ffffff !important;
    }
    
    .btn-secondary {
        background: linear-gradient(135deg, #6b7280, #4b5563) !important;
        border: none !important;
        color: #ffffff !important;
    }
    
    code {
        background: #f3f4f6 !important;
        color: #1f2937 !important;
        padding: 0.25rem 0.5rem !important;
        border-radius: 0.25rem !important;
        font-weight: 600 !important;
        border: 1px solid #e5e7eb !important;
    }
    
    .modal-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%) !important;
        border-bottom: 1px solid #e5e7eb !important;
    }
    
    .modal-header h5 {
        color: #1f2937 !important;
        font-weight: 600 !important;
    }
    
    .modal-body {
        background: #ffffff !important;
        color: #374151 !important;
    }
    
    .text-center {
        color: #374151 !important;
    }
    
    .spinner-border {
        color: #4f46e5 !important;
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">Employee Details</h1>
        <div>
            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit Employee
            </a>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>
    </div>
</div>

    <div class="row">
        <!-- Employee Information -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Employee ID:</div>
                        <div class="col-sm-8">{{ $employee->employee_id }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Name:</div>
                        <div class="col-sm-8">{{ $employee->first_name }} {{ $employee->last_name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Email:</div>
                        <div class="col-sm-8">{{ $employee->email }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Phone:</div>
                        <div class="col-sm-8">{{ $employee->phone ?: 'N/A' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Status:</div>
                        <div class="col-sm-8">
                            <span class="badge bg-{{ $employee->employment_status == 'active' ? 'success' : 'warning' }}">
                                {{ ucfirst($employee->employment_status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Job Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Department:</div>
                        <div class="col-sm-8">{{ $employee->department }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Position:</div>
                        <div class="col-sm-8">{{ $employee->position }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Salary:</div>
                        <div class="col-sm-8">${{ number_format($employee->salary, 2) }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Hire Date:</div>
                        <div class="col-sm-8">{{ $employee->hire_date->format('M d, Y') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Work Schedule:</div>
                        <div class="col-sm-8">{{ ucfirst($employee->work_schedule) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Device Information -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Device Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">RFID Card:</div>
                        <div class="col-sm-8"><code>{{ $employee->rfid_card }}</code></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Device User ID:</div>
                        <div class="col-sm-8">{{ $employee->device_user_id }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Assigned Devices:</div>
                        <div class="col-sm-8">
                            @if($employee->devices->count() > 0)
                                @foreach($employee->devices as $device)
                                    <span class="badge bg-primary me-1">{{ $device->device_name }}</span>
                                @endforeach
                            @else
                                <span class="text-muted">No devices assigned</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Attendance</h5>
                </div>
                <div class="card-body">
                    @if($employee->attendances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Type</th>
                                        <th>Device</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($employee->attendances->take(5) as $attendance)
                                    <tr>
                                        <td>{{ $attendance->punch_time->format('M d, Y') }}</td>
                                        <td>{{ $attendance->punch_time->format('h:i A') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $attendance->punch_type == 'check_in' ? 'success' : 'danger' }}">
                                                {{ ucfirst(str_replace('_', ' ', $attendance->punch_type)) }}
                                            </span>
                                        </td>
                                        <td>{{ $attendance->device ? $attendance->device->device_name : 'N/A' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-2">
                            <button class="btn btn-sm btn-outline-primary" onclick="viewAllAttendance({{ $employee->id }})">
                                View All Attendance
                            </button>
                        </div>
                    @else
                        <p class="text-muted text-center">No attendance records found</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Modal -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">All Attendance Records</h5>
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
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function viewAllAttendance(employeeId) {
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

function generateAttendanceHTML(attendances) {
    if (attendances.data.length === 0) {
        return '<div class="alert alert-info">No attendance records found</div>';
    }
    
    let html = '<div class="table-responsive"><table class="table table-sm"><thead><tr><th>Date</th><th>Time</th><th>Type</th><th>Device</th><th>Method</th><th>Status</th></tr></thead><tbody>';
    
    attendances.data.forEach(record => {
        html += `
            <tr>
                <td>${new Date(record.punch_time).toLocaleDateString()}</td>
                <td>${new Date(record.punch_time).toLocaleTimeString()}</td>
                <td><span class="badge bg-primary">${record.punch_type.replace('_', ' ')}</span></td>
                <td>${record.device ? record.device.device_name : 'N/A'}</td>
                <td>${record.verification_type}</td>
                <td>
                    ${record.is_exception ? 
                        '<span class="badge bg-warning">' + record.exception_reason + '</span>' : 
                        '<span class="badge bg-success">Normal</span>'}
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    return html;
}
</script>
@endpush
