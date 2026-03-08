@extends('layouts.app')

@section('title', 'Account Settings - Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Account Settings</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('settings.index') }}" class="text-decoration-none">Settings</a></li>
                        <li class="breadcrumb-item active">Account Settings</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Preferences</h5>
                </div>
                <div class="card-body">
                    <form id="accountForm" method="POST" action="{{ route('settings.account.update') }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="language" class="form-label">Language</label>
                                <select class="form-select" id="language" name="language" required>
                                    <option value="en" {{ ($user->language ?? 'en') == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="sw" {{ ($user->language ?? 'en') == 'sw' ? 'selected' : '' }}>Swahili</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="timezone" class="form-label">Timezone</label>
                                <select class="form-select" id="timezone" name="timezone" required>
                                    <option value="Africa/Dar_es_Salaam" {{ ($user->timezone ?? 'Africa/Dar_es_Salaam') == 'Africa/Dar_es_Salaam' ? 'selected' : '' }}>East Africa Time (EAT)</option>
                                    <option value="UTC" {{ ($user->timezone ?? 'Africa/Dar_es_Salaam') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                    <option value="Africa/Nairobi" {{ ($user->timezone ?? 'Africa/Dar_es_Salaam') == 'Africa/Nairobi' ? 'selected' : '' }}>East Africa Time (Nairobi)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date_format" class="form-label">Date Format</label>
                                <select class="form-select" id="date_format" name="date_format" required>
                                    <option value="m/d/Y" {{ ($user->date_format ?? 'm/d/Y') == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                    <option value="d/m/Y" {{ ($user->date_format ?? 'm/d/Y') == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                    <option value="Y-m-d" {{ ($user->date_format ?? 'm/d/Y') == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="time_format" class="form-label">Time Format</label>
                                <select class="form-select" id="time_format" name="time_format" required>
                                    <option value="12h" {{ ($user->time_format ?? '12h') == '12h' ? 'selected' : '' }}>12-hour (AM/PM)</option>
                                    <option value="24h" {{ ($user->time_format ?? '12h') == '24h' ? 'selected' : '' }}>24-hour</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="theme" class="form-label">Theme Preference</label>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="theme" id="theme_light" 
                                               value="light" {{ ($user->theme ?? 'light') == 'light' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="theme_light">
                                            <i class="fas fa-sun me-2"></i>Light
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="theme" id="theme_dark" 
                                               value="dark" {{ ($user->theme ?? 'light') == 'dark' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="theme_dark">
                                            <i class="fas fa-moon me-2"></i>Dark
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="theme" id="theme_auto" 
                                               value="auto" {{ ($user->theme ?? 'light') == 'auto' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="theme_auto">
                                            <i class="fas fa-adjust me-2"></i>Auto
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" id="saveBtn">
                                <i class="fas fa-save me-2"></i>Save Preferences
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Privacy Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="profile_visibility" checked>
                            <label class="form-check-label" for="profile_visibility">
                                Make profile visible to other users
                            </label>
                        </div>
                        <small class="text-muted">Allow other users to see your profile information</small>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="show_online_status" checked>
                            <label class="form-check-label" for="show_online_status">
                                Show online status
                            </label>
                        </div>
                        <small class="text-muted">Let others see when you're online</small>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="activity_tracking" checked>
                            <label class="form-check-label" for="activity_tracking">
                                Track my activity
                            </label>
                        </div>
                        <small class="text-muted">Help improve the system by tracking usage patterns</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('settings.password') }}" class="btn btn-outline-primary">
                            <i class="fas fa-key me-2"></i>Change Password
                        </a>
                        <a href="{{ route('settings.notifications') }}" class="btn btn-outline-info">
                            <i class="fas fa-bell me-2"></i>Notification Settings
                        </a>
                        <a href="{{ route('settings.security') }}" class="btn btn-outline-warning">
                            <i class="fas fa-shield-alt me-2"></i>Security Settings
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Storage Usage</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Documents</span>
                            <span class="badge bg-primary">125 MB</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: 25%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Images</span>
                            <span class="badge bg-success">45 MB</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 9%"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">Total Used</span>
                        <span class="badge bg-info">170 MB / 1 GB</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-info" style="width: 17%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('accountForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const saveBtn = document.getElementById('saveBtn');
    const originalText = saveBtn.innerHTML;
    
    // Show loading state
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    
    const formData = new FormData(this);
    
    fetch('{{ route("settings.account.update") }}', {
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
            if (data.errors) {
                showValidationErrors(data.errors);
            }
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

function showValidationErrors(errors) {
    // Clear previous errors
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
    
    // Show new errors
    Object.keys(errors).forEach(field => {
        const input = document.getElementById(field);
        if (input) {
            input.classList.add('is-invalid');
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.textContent = errors[field][0];
            input.parentNode.appendChild(feedback);
        }
    });
}
</script>
@endpush
