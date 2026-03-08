@extends('layouts.app')

@section('page-title', 'Reports System')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">Reports System</h1>
            <p class="text-muted mb-0">Generate comprehensive attendance and system reports</p>
        </div>
        <div>
            <button class="btn btn-success" onclick="showScheduleModal()">
                <i class="fas fa-clock me-2"></i>Schedule Report
            </button>
        </div>
    </div>
</div>

    <!-- Report Types -->
<div class="row mb-4">
        <div class="col-md-3">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Attendance Summary</h5>
                    <p class="card-text text-muted">Employee-wise attendance reports with detailed metrics</p>
                    <button class="btn btn-primary" onclick="generateReport('attendance_summary')">
                        <i class="fas fa-chart-bar me-2"></i>Generate
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-success">
                <div class="card-body text-center">
                    <i class="fas fa-building fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Department Report</h5>
                    <p class="card-text text-muted">Department-wise attendance analysis and statistics</p>
                    <button class="btn btn-success" onclick="generateReport('department')">
                        <i class="fas fa-chart-pie me-2"></i>Generate
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-info">
                <div class="card-body text-center">
                    <i class="fas fa-mobile-alt fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Device Report</h5>
                    <p class="card-text text-muted">Device performance and usage statistics</p>
                    <button class="btn btn-info" onclick="generateReport('device')">
                        <i class="fas fa-chart-line me-2"></i>Generate
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-alt fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Monthly Trends</h5>
                    <p class="card-text text-muted">Monthly attendance trend analysis</p>
                    <button class="btn btn-warning" onclick="generateReport('monthly_trend')">
                        <i class="fas fa-chart-area me-2"></i>Generate
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ App\Models\Employee::count() }}</h4>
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
                            <h4 class="mb-0">{{ App\Models\Device::count() }}</h4>
                            <p class="mb-0">Active Devices</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-mobile-alt fa-2x"></i>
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
                            <h4 class="mb-0">{{ App\Models\Attendance::whereDate('punch_time', today())->count() }}</h4>
                            <p class="mb-0">Today's Records</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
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
                            <h4 class="mb-0">{{ App\Models\Attendance::where('is_exception', true)->whereDate('punch_time', today())->count() }}</h4>
                            <p class="mb-0">Today's Exceptions</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scheduled Reports -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Scheduled Reports</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Report Type</th>
                            <th>Schedule</th>
                            <th>Recipients</th>
                            <th>Last Sent</th>
                            <th>Next Send</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-users text-primary me-2"></i>
                                    Daily Attendance Summary
                                </div>
                            </td>
                            <td>Daily at 6:00 PM</td>
                            <td>admin@attendance.com, hr@attendance.com</td>
                            <td>Yesterday, 6:00 PM</td>
                            <td>Today, 6:00 PM</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" title="Run Now">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-building text-success me-2"></i>
                                    Weekly Department Report
                                </div>
                            </td>
                            <td>Every Monday at 9:00 AM</td>
                            <td>manager@attendance.com</td>
                            <td>Last Monday, 9:00 AM</td>
                            <td>Next Monday, 9:00 AM</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" title="Run Now">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt text-warning me-2"></i>
                                    Monthly Trend Analysis
                                </div>
                            </td>
                            <td>1st of every month at 10:00 AM</td>
                            <td>admin@attendance.com, director@attendance.com</td>
                            <td>Last month, 1st at 10:00 AM</td>
                            <td>Next month, 1st at 10:00 AM</td>
                            <td><span class="badge bg-warning">Paused</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" title="Resume">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Reports -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Recent Reports</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Report Name</th>
                            <th>Type</th>
                            <th>Period</th>
                            <th>Generated By</th>
                            <th>Generated At</th>
                            <th>Format</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Attendance Summary - March 2026</td>
                            <td><span class="badge bg-primary">Attendance Summary</span></td>
                            <td>Mar 1, 2026 - Mar 31, 2026</td>
                            <td>Admin User</td>
                            <td>2 hours ago</td>
                            <td><span class="badge bg-success">PDF</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" title="Download">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Department Performance - Q1 2026</td>
                            <td><span class="badge bg-success">Department</span></td>
                            <td>Jan 1, 2026 - Mar 31, 2026</td>
                            <td>HR Manager</td>
                            <td>Yesterday</td>
                            <td><span class="badge bg-info">Excel</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" title="Download">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Device Usage Report - March 2026</td>
                            <td><span class="badge bg-info">Device</span></td>
                            <td>Mar 1, 2026 - Mar 31, 2026</td>
                            <td>System Admin</td>
                            <td>2 days ago</td>
                            <td><span class="badge bg-warning">CSV</span></td>
                            <td>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" title="Download">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Report Generation Modal -->
<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reportModalTitle">Generate Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reportForm">
                    <input type="hidden" name="report_type" id="reportType">
                    
                    <div class="mb-3">
                        <label class="form-label">Report Period</label>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <input type="date" name="start_date" class="form-control" required
                                       value="{{ now()->subDays(30)->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="date" name="end_date" class="form-control" required
                                       value="{{ now()->format('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="departmentFilter" style="display: none;">
                        <label class="form-label">Department (Optional)</label>
                        <select name="department" class="form-select">
                            <option value="">All Departments</option>
                            <option value="Information Technology">IT</option>
                            <option value="Human Resources">HR</option>
                            <option value="Finance">Finance</option>
                            <option value="Operations">Operations</option>
                            <option value="Marketing">Marketing</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="employeeFilter" style="display: none;">
                        <label class="form-label">Employee (Optional)</label>
                        <select name="employee_id" class="form-select">
                            <option value="">All Employees</option>
                            @foreach(App\Models\Employee::orderBy('first_name')->get() as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->first_name }} {{ $employee->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3" id="yearFilter" style="display: none;">
                        <label class="form-label">Year</label>
                        <input type="number" name="year" class="form-control" 
                               value="{{ now()->year }}" min="2020" max="{{ now()->year }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Export Format</label>
                        <select name="format" class="form-select">
                            <option value="web">Web View</option>
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                            <option value="csv">CSV</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-chart-bar me-2"></i>Generate Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Schedule Report Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Schedule Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="scheduleForm">
                    <div class="mb-3">
                        <label class="form-label">Report Type</label>
                        <select name="report_type" class="form-select" required>
                            <option value="attendance_summary">Attendance Summary</option>
                            <option value="department">Department Report</option>
                            <option value="device">Device Report</option>
                            <option value="monthly_trend">Monthly Trends</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Schedule Type</label>
                        <select name="schedule_type" class="form-select" required>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Schedule Time</label>
                        <input type="time" name="schedule_time" class="form-control" value="09:00" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Recipients (comma-separated emails)</label>
                        <textarea name="recipients" class="form-control" rows="3" required
                                  placeholder="admin@attendance.com, manager@attendance.com"></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-clock me-2"></i>Schedule Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Report Results Modal -->
<div class="modal fade" id="resultsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Report Results</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="reportResults">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Generating report...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="downloadReport()">
                    <i class="fas fa-download me-2"></i>Download
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentReportData = null;

function generateReport(reportType) {
    document.getElementById('reportType').value = reportType;
    document.getElementById('reportModalTitle').textContent = 'Generate ' + reportType.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) + ' Report';
    
    // Show/hide relevant filters
    document.getElementById('departmentFilter').style.display = 
        (reportType === 'department') ? 'block' : 'none';
    document.getElementById('employeeFilter').style.display = 
        (reportType === 'attendance_summary') ? 'block' : 'none';
    document.getElementById('yearFilter').style.display = 
        (reportType === 'monthly_trend') ? 'block' : 'none';
    
    new bootstrap.Modal(document.getElementById('reportModal')).show();
}

function showScheduleModal() {
    new bootstrap.Modal(document.getElementById('scheduleModal')).show();
}

// Report form submission
document.getElementById('reportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const params = new URLSearchParams();
    
    for (let [key, value] of formData.entries()) {
        params.append(key, value);
    }
    
    // Show results modal
    bootstrap.Modal.getInstance(document.getElementById('reportModal')).hide();
    const resultsModal = new bootstrap.Modal(document.getElementById('resultsModal'));
    resultsModal.show();
    
    // Generate report
    fetch(`/reports-system/${formData.get('report_type')}?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                currentReportData = data;
                displayReportResults(data, formData.get('report_type'));
            } else {
                document.getElementById('reportResults').innerHTML = 
                    '<div class="alert alert-danger">Failed to generate report: ' + data.message + '</div>';
            }
        })
        .catch(error => {
            document.getElementById('reportResults').innerHTML = 
                '<div class="alert alert-danger">Error generating report</div>';
        });
});

function displayReportResults(data, reportType) {
    let html = '';
    
    switch(reportType) {
        case 'attendance_summary':
            html = generateAttendanceSummaryHTML(data);
            break;
        case 'department':
            html = generateDepartmentHTML(data);
            break;
        case 'device':
            html = generateDeviceHTML(data);
            break;
        case 'monthly_trend':
            html = generateMonthlyTrendHTML(data);
            break;
        default:
            html = '<div class="alert alert-info">Report generated successfully!</div>';
    }
    
    document.getElementById('reportResults').innerHTML = html;
}

function generateAttendanceSummaryHTML(data) {
    const summary = data.summary;
    let html = `
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h4>${summary.total_employees}</h4>
                        <p>Total Employees</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h4>${summary.total_present_days}</h4>
                        <p>Present Days</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h4>${summary.total_late_arrivals}</h4>
                        <p>Late Arrivals</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h4>${summary.average_attendance_rate}%</h4>
                        <p>Avg Attendance Rate</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Present Days</th>
                        <th>Absent Days</th>
                        <th>Late Arrivals</th>
                        <th>Early Checkouts</th>
                        <th>Work Hours</th>
                        <th>Attendance Rate</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    data.data.forEach(employee => {
        html += `
            <tr>
                <td>${employee.employee.first_name} ${employee.employee.last_name}</td>
                <td>${employee.employee.department}</td>
                <td>${employee.present_days}</td>
                <td>${employee.absent_days}</td>
                <td>${employee.late_arrivals}</td>
                <td>${employee.early_checkouts}</td>
                <td>${employee.total_work_hours}</td>
                <td>${employee.attendance_rate}%</td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    return html;
}

function generateDepartmentHTML(data) {
    let html = `
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Total Employees</th>
                        <th>Present Days</th>
                        <th>Absent Days</th>
                        <th>Late Arrivals</th>
                        <th>Early Checkouts</th>
                        <th>Attendance Rate</th>
                        <th>Avg Check-in</th>
                        <th>Avg Check-out</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    data.data.forEach(dept => {
        html += `
            <tr>
                <td>${dept.department}</td>
                <td>${dept.total_employees}</td>
                <td>${dept.present_employees}</td>
                <td>${dept.absent_days}</td>
                <td>${dept.late_arrivals}</td>
                <td>${dept.early_checkouts}</td>
                <td>${dept.attendance_rate}%</td>
                <td>${dept.avg_checkin_time}</td>
                <td>${dept.avg_checkout_time}</td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    return html;
}

function generateDeviceHTML(data) {
    let html = `
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Device Name</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Total Punches</th>
                        <th>Unique Employees</th>
                        <th>Active Days</th>
                        <th>Utilization Rate</th>
                        <th>Last Activity</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    data.data.forEach(device => {
        html += `
            <tr>
                <td>${device.device_name}</td>
                <td>${device.location}</td>
                <td><span class="badge bg-${device.status === 'online' ? 'success' : 'danger'}">${device.status}</span></td>
                <td>${device.total_punches}</td>
                <td>${device.unique_employees}</td>
                <td>${device.active_days}</td>
                <td>${device.utilization_rate}%</td>
                <td>${device.last_activity}</td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    return html;
}

function generateMonthlyTrendHTML(data) {
    let html = `
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Active Employees</th>
                        <th>Active Days</th>
                        <th>Late Arrivals</th>
                        <th>Early Checkouts</th>
                        <th>Total Check-ins</th>
                        <th>Total Check-outs</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    data.data.forEach(month => {
        html += `
            <tr>
                <td>${month.month_name}</td>
                <td>${month.active_employees}</td>
                <td>${month.active_days}</td>
                <td>${month.late_arrivals}</td>
                <td>${month.early_checkouts}</td>
                <td>${month.total_checkins}</td>
                <td>${month.total_checkouts}</td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    return html;
}

function downloadReport() {
    if (!currentReportData) return;
    
    // Simulate download
    alert('Download functionality coming soon!');
}

// Schedule form submission
document.getElementById('scheduleForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/reports-system/schedule', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Report scheduled successfully!');
            bootstrap.Modal.getInstance(document.getElementById('scheduleModal')).hide();
            location.reload();
        } else {
            alert('Failed to schedule report: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error scheduling report');
    });
});
</script>
@endpush
