@extends('layouts.app')

@section('title', 'Notifications - Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Notifications</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('settings.index') }}" class="text-decoration-none">Settings</a></li>
                        <li class="breadcrumb-item active">Notifications</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Notification Settings -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Notification Preferences</h5>
                    <p class="text-muted mb-0">Choose how you want to receive notifications</p>
                </div>
                <div class="card-body">
                    <form id="notificationForm" method="POST" action="{{ route('settings.notifications.update') }}">
                        @csrf
                        @method('PUT')
                        
                        <h6 class="mb-3">Email Notifications</h6>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="email_login_alerts" name="email_login_alerts" checked>
                                <label class="form-check-label" for="email_login_alerts">
                                    Login alerts
                                </label>
                            </div>
                            <small class="text-muted">Get notified when someone logs into your account</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="email_employee_updates" name="email_employee_updates" checked>
                                <label class="form-check-label" for="email_employee_updates">
                                    Employee updates
                                </label>
                            </div>
                            <small class="text-muted">Notifications about new employees or changes</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="email_attendance_alerts" name="email_attendance_alerts" checked>
                                <label class="form-check-label" for="email_attendance_alerts">
                                    Attendance alerts
                                </label>
                            </div>
                            <small class="text-muted">Daily attendance summaries and anomalies</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="email_system_updates" name="email_system_updates" checked>
                                <label class="form-check-label" for="email_system_updates">
                                    System updates
                                </label>
                            </div>
                            <small class="text-muted">Important system notifications and maintenance</small>
                        </div>

                        <hr>

                        <h6 class="mb-3">In-App Notifications</h6>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="app_device_status" name="app_device_status" checked>
                                <label class="form-check-label" for="app_device_status">
                                    Device status changes
                                </label>
                            </div>
                            <small class="text-muted">When devices go offline or come online</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="app_reports_ready" name="app_reports_ready" checked>
                                <label class="form-check-label" for="app_reports_ready">
                                    Reports ready
                                </label>
                            </div>
                            <small class="text-muted">When scheduled reports are ready for download</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="app_security_alerts" name="app_security_alerts" checked>
                                <label class="form-check-label" for="app_security_alerts">
                                    Security alerts
                                </label>
                            </div>
                            <small class="text-muted">Suspicious activities and security events</small>
                        </div>

                        <hr>

                        <h6 class="mb-3">Notification Frequency</h6>
                        
                        <div class="mb-3">
                            <label for="frequency" class="form-label">Email Digest Frequency</label>
                            <select class="form-select" id="frequency" name="frequency">
                                <option value="immediate">Immediate</option>
                                <option value="hourly">Hourly Digest</option>
                                <option value="daily" selected>Daily Digest</option>
                                <option value="weekly">Weekly Digest</option>
                                <option value="never">Never</option>
                            </select>
                            <small class="text-muted">How often to receive email notifications</small>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" id="saveBtn">
                                <i class="fas fa-save me-2"></i>Save Preferences
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Recent Notifications -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Recent Notifications</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="markAllRead()">
                        Mark All Read
                    </button>
                </div>
                <div class="card-body p-0">
                    <div id="notificationsList" class="list-group list-group-flush">
                        <!-- Notifications will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Notification Stats</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-primary" id="unreadCount">0</h4>
                            <small class="text-muted">Unread</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success" id="todayCount">0</h4>
                            <small class="text-muted">Today</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Load notifications on page load
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
    updateNotificationCount();
});

// Form submission
document.getElementById('notificationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const saveBtn = document.getElementById('saveBtn');
    const originalText = saveBtn.innerHTML;
    
    // Show loading state
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    
    const formData = new FormData(this);
    
    fetch('{{ route("settings.notifications.update") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showAlert('success', data.message);
        } else {
            showAlert('error', data.message || 'An error occurred');
        }
    })
    .catch(error => {
        showAlert('error', 'Network error. Please try again.');
    })
    .finally(() => {
        // Reset button state
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalText;
    });
});

// Load notifications
function loadNotifications() {
    fetch('/api/notifications')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                displayNotifications(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading notifications:', error);
        });
}

// Display notifications
function displayNotifications(notifications) {
    const container = document.getElementById('notificationsList');
    
    if (notifications.length === 0) {
        container.innerHTML = `
            <div class="list-group-item text-center text-muted py-4">
                <i class="fas fa-bell-slash fa-2x mb-2"></i>
                <p>No notifications yet</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = notifications.map(notification => `
        <div class="list-group-item ${notification.read_at ? '' : 'bg-light'}">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <h6 class="mb-1 ${notification.read_at ? 'text-muted' : 'fw-bold'}">
                        ${notification.title}
                    </h6>
                    <p class="mb-1 small ${notification.read_at ? 'text-muted' : ''}">
                        ${notification.message}
                    </p>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        ${formatTime(notification.created_at)}
                    </small>
                </div>
                <div class="ms-2">
                    ${!notification.read_at ? `
                        <span class="badge bg-primary rounded-pill">New</span>
                    ` : ''}
                </div>
            </div>
        </div>
    `).join('');
}

// Update notification count
function updateNotificationCount() {
    fetch('{{ route("settings.notifications.count") }}')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('unreadCount').textContent = data.count;
                // Update today's count (mock data for demo)
                document.getElementById('todayCount').textContent = Math.floor(Math.random() * 10) + 1;
            }
        })
        .catch(error => {
            console.error('Error fetching notification count:', error);
        });
}

// Mark all notifications as read
function markAllRead() {
    fetch('{{ route("settings.notifications.mark-read") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showAlert('success', data.message);
            loadNotifications();
            updateNotificationCount();
        } else {
            showAlert('error', data.message || 'An error occurred');
        }
    })
    .catch(error => {
        showAlert('error', 'Network error. Please try again.');
    });
}

// Format time
function formatTime(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    
    if (diff < 60000) { // Less than 1 minute
        return 'Just now';
    } else if (diff < 3600000) { // Less than 1 hour
        return Math.floor(diff / 60000) + ' minutes ago';
    } else if (diff < 86400000) { // Less than 1 day
        return Math.floor(diff / 3600000) + ' hours ago';
    } else {
        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
    }
}

// Show alert
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-fluid');
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>
@endpush
