@extends('layouts.app')

@section('page-title', 'Attendance Management')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">Attendance Management</h1>
            <p class="text-muted mb-0">View and manage attendance records</p>
        </div>
        <div>
            <a href="{{ route('attendances.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Attendance
            </a>
            <button class="btn btn-success" onclick="exportData()">
                <i class="fas fa-download me-2"></i>Export
            </button>
        </div>
    </div>
</div>

    <!-- Filters -->
<div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('attendances.index') }}">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" 
                               value="{{ request('start_date') ?? now()->subDays(7)->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" 
                               value="{{ request('end_date') ?? now()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-select">
                            <option value="">All Employees</option>
                            @foreach(App\Models\Employee::orderBy('first_name')->get() as $employee)
                            <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Punch Type</label>
                        <select name="punch_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="check_in" {{ request('punch_type') == 'check_in' ? 'selected' : '' }}>Check In</option>
                            <option value="check_out" {{ request('punch_type') == 'check_out' ? 'selected' : '' }}>Check Out</option>
                            <option value="break_in" {{ request('punch_type') == 'break_in' ? 'selected' : '' }}>Break In</option>
                            <option value="break_out" {{ request('punch_type') == 'break_out' ? 'selected' : '' }}>Break Out</option>
                            <option value="overtime_start" {{ request('punch_type') == 'overtime_start' ? 'selected' : '' }}>Overtime Start</option>
                            <option value="overtime_end" {{ request('punch_type') == 'overtime_end' ? 'selected' : '' }}>Overtime End</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Verification</label>
                        <select name="verification_type" class="form-select">
                            <option value="">All Methods</option>
                            <option value="fingerprint" {{ request('verification_type') == 'fingerprint' ? 'selected' : '' }}>Fingerprint</option>
                            <option value="face" {{ request('verification_type') == 'face' ? 'selected' : '' }}>Face</option>
                            <option value="rfid" {{ request('verification_type') == 'rfid' ? 'selected' : '' }}>RFID</option>
                            <option value="password" {{ request('verification_type') == 'password' ? 'selected' : '' }}>Password</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="{{ route('attendances.index') }}" class="btn btn-outline-secondary">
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
                            <h4 class="mb-0">{{ $attendances->total() }}</h4>
                            <p class="mb-0">Total Records</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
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
                            <h4 class="mb-0">{{ $attendances->where('punch_type', 'check_in')->count() }}</h4>
                            <p class="mb-0">Check Ins</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-sign-in-alt fa-2x"></i>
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
                            <h4 class="mb-0">{{ $attendances->where('is_exception', true)->count() }}</h4>
                            <p class="mb-0">Exceptions</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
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
                            <h4 class="mb-0">{{ $attendances->unique('employee_id')->count() }}</h4>
                            <p class="mb-0">Unique Employees</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <input type="checkbox" id="selectAll" class="form-check-input me-2">
                    <label for="selectAll" class="form-check-label">Select All</label>
                    <span id="selectedCount" class="ms-3 text-muted">0 selected</span>
                </div>
                <div>
                    <button class="btn btn-sm btn-outline-warning" onclick="bulkAction('mark_exception')" disabled id="markExceptionBtn">
                        <i class="fas fa-exclamation-triangle me-1"></i>Mark Exception
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="bulkAction('unmark_exception')" disabled id="unmarkExceptionBtn">
                        <i class="fas fa-check me-1"></i>Unmark Exception
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="bulkAction('delete')" disabled id="deleteBtn">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Attendance Records</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="headerCheckbox" class="form-check-input">
                            </th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>Method</th>
                            <th>Device</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                        <tr>
                            <td>
                                <input type="checkbox" class="attendance-checkbox form-check-input" 
                                       value="{{ $attendance->id }}" data-exception="{{ $attendance->is_exception }}">
                            </td>
                            <td>{{ $attendance->punch_time->format('M d, Y') }}</td>
                            <td>{{ $attendance->punch_time->format('h:i A') }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                        {{ substr($attendance->employee->first_name, 0, 1) }}{{ substr($attendance->employee->last_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</div>
                                        <small class="text-muted">{{ $attendance->employee->employee_id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $attendance->punch_type == 'check_in' ? 'success' : ($attendance->punch_type == 'check_out' ? 'danger' : 'info') }}">
                                    {{ ucfirst(str_replace('_', ' ', $attendance->punch_type)) }}
                                </span>
                            </td>
                            <td>
                                <i class="fas fa-{{ $attendance->verification_type == 'fingerprint' ? 'fingerprint' : ($attendance->verification_type == 'face' ? 'user' : ($attendance->verification_type == 'rfid' ? 'credit-card' : 'key')) }} me-1"></i>
                                {{ ucfirst($attendance->verification_type) }}
                            </td>
                            <td>{{ $attendance->device ? $attendance->device->device_name : 'N/A' }}</td>
                            <td>{{ $attendance->location }}</td>
                            <td>
                                @if($attendance->is_exception)
                                    <span class="badge bg-warning">{{ $attendance->exception_reason }}</span>
                                @else
                                    <span class="badge bg-success">Normal</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('attendances.show', $attendance) }}" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-{{ $attendance->is_exception ? 'success' : 'warning' }}" 
                                            onclick="toggleException({{ $attendance->id }}, {{ $attendance->is_exception ? 'false' : 'true' }})" 
                                            title="{{ $attendance->is_exception ? 'Remove Exception' : 'Mark Exception' }}">
                                        <i class="fas fa-{{ $attendance->is_exception ? 'check' : 'exclamation-triangle' }}"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteAttendance({{ $attendance->id }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No attendance records found</p>
                                <a href="{{ route('attendances.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add First Attendance Record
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
                    Showing {{ $attendances->firstItem() }} to {{ $attendances->lastItem() }} of {{ $attendances->total() }} records
                </div>
                <div>
                    {{ $attendances->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Attendance Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="exportForm">
                    <div class="mb-3">
                        <label class="form-label">Export Format</label>
                        <select name="format" class="form-select" required>
                            <option value="csv">CSV</option>
                            <option value="excel">Excel</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required
                               value="{{ request('start_date') ?? now()->subDays(7)->format('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" required
                               value="{{ request('end_date') ?? now()->format('Y-m-d') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Exception Reason Modal -->
<div class="modal fade" id="exceptionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Exception Reason</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="exceptionForm">
                    <input type="hidden" name="attendance_ids" id="attendanceIds">
                    <input type="hidden" name="operation" id="operation">
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea name="exception_reason" class="form-control" rows="3" required
                                  placeholder="Enter reason for exception..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let selectedAttendances = [];

// Checkbox handling
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.attendance-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateSelectedCount();
});

document.getElementById('headerCheckbox').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.attendance-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateSelectedCount();
});

document.querySelectorAll('.attendance-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateSelectedCount);
});

function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.attendance-checkbox:checked');
    selectedAttendances = Array.from(checkboxes).map(cb => cb.value);
    document.getElementById('selectedCount').textContent = selectedAttendances.length + ' selected';
    
    // Enable/disable bulk action buttons
    const hasSelection = selectedAttendances.length > 0;
    document.getElementById('markExceptionBtn').disabled = !hasSelection;
    document.getElementById('unmarkExceptionBtn').disabled = !hasSelection;
    document.getElementById('deleteBtn').disabled = !hasSelection;
}

function toggleException(attendanceId, isException) {
    const operation = isException ? 'unmark_exception' : 'mark_exception';
    
    if (!isException) {
        // Show exception reason modal
        document.getElementById('attendanceIds').value = attendanceId;
        document.getElementById('operation').value = operation;
        new bootstrap.Modal(document.getElementById('exceptionModal')).show();
    } else {
        // Direct unmark
        performBulkOperation(operation, [attendanceId]);
    }
}

function bulkAction(operation) {
    if (selectedAttendances.length === 0) {
        alert('Please select attendance records first');
        return;
    }
    
    if (operation === 'delete') {
        if (!confirm(`Are you sure you want to delete ${selectedAttendances.length} attendance records?`)) {
            return;
        }
        performBulkOperation(operation, selectedAttendances);
    } else if (operation === 'mark_exception') {
        document.getElementById('attendanceIds').value = selectedAttendances.join(',');
        document.getElementById('operation').value = operation;
        new bootstrap.Modal(document.getElementById('exceptionModal')).show();
    } else {
        performBulkOperation(operation, selectedAttendances);
    }
}

function performBulkOperation(operation, attendanceIds) {
    const formData = new FormData();
    formData.append('operation', operation);
    formData.append('attendance_ids', JSON.stringify(attendanceIds));
    
    if (operation === 'mark_exception') {
        const reason = prompt('Enter exception reason:');
        if (!reason) return;
        formData.append('exception_reason', reason);
    }
    
    fetch('/attendances/bulk-operations', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            location.reload();
        } else {
            alert('Operation failed: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error performing operation');
    });
}

function deleteAttendance(attendanceId) {
    if (confirm('Are you sure you want to delete this attendance record?')) {
        fetch(`/attendances/${attendanceId}`, {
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
                alert('Failed to delete attendance record: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error deleting attendance record');
        });
    }
}

function exportData() {
    new bootstrap.Modal(document.getElementById('exportModal')).show();
}

// Exception form submission
document.getElementById('exceptionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const attendanceIds = document.getElementById('attendanceIds').value;
    const operation = document.getElementById('operation').value;
    
    const bulkFormData = new FormData();
    bulkFormData.append('operation', operation);
    bulkFormData.append('attendance_ids', JSON.stringify(attendanceIds.includes(',') ? attendanceIds.split(',') : [attendanceIds]));
    bulkFormData.append('exception_reason', formData.get('exception_reason'));
    
    fetch('/attendances/bulk-operations', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: bulkFormData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('exceptionModal')).hide();
            location.reload();
        } else {
            alert('Operation failed: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error performing operation');
    });
});

// Export form submission
document.getElementById('exportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const params = new URLSearchParams();
    params.append('format', formData.get('format'));
    params.append('start_date', formData.get('start_date'));
    params.append('end_date', formData.get('end_date'));
    
    fetch('/attendances/export?' + params.toString(), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Export functionality coming soon. Records: ' + data.record_count);
        } else {
            alert('Export failed: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error exporting data');
    });
});
</script>
@endpush
