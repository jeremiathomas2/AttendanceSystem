@extends('layouts.app')

@section('page-title', 'Edit Employee')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">Edit Employee</h1>
        <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Employee
        </a>
    </div>
</div>

    <div class="card">
    <div class="card-body">
            <form id="employeeForm">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- Personal Information -->
                    <div class="col-md-12 mb-4">
                        <h5 class="border-bottom pb-2">Personal Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Employee ID *</label>
                                <input type="text" name="employee_id" class="form-control" required
                                       value="{{ $employee->employee_id }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required
                                       value="{{ $employee->email }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control" required
                                       value="{{ $employee->first_name }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" required
                                       value="{{ $employee->last_name }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control"
                                       value="{{ $employee->phone }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">RFID Card</label>
                                <input type="text" name="rfid_card" class="form-control"
                                       value="{{ $employee->rfid_card }}">
                            </div>
                        </div>
                    </div>

                    <!-- Job Information -->
                    <div class="col-md-12 mb-4">
                        <h5 class="border-bottom pb-2">Job Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Department *</label>
                                <select name="department" class="form-select" required>
                                    <option value="">Select Department</option>
                                    <option value="Information Technology" {{ $employee->department == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                    <option value="Human Resources" {{ $employee->department == 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
                                    <option value="Finance" {{ $employee->department == 'Finance' ? 'selected' : '' }}>Finance</option>
                                    <option value="Operations" {{ $employee->department == 'Operations' ? 'selected' : '' }}>Operations</option>
                                    <option value="Marketing" {{ $employee->department == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Position *</label>
                                <input type="text" name="position" class="form-control" required
                                       value="{{ $employee->position }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Salary</label>
                                <input type="number" name="salary" class="form-control" step="0.01"
                                       value="{{ $employee->salary }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hire Date *</label>
                                <input type="date" name="hire_date" class="form-control" required
                                       value="{{ $employee->hire_date->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Employment Status *</label>
                                <select name="employment_status" class="form-select" required>
                                    <option value="active" {{ $employee->employment_status == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="terminated" {{ $employee->employment_status == 'terminated' ? 'selected' : '' }}>Terminated</option>
                                    <option value="suspended" {{ $employee->employment_status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    <option value="on_leave" {{ $employee->employment_status == 'on_leave' ? 'selected' : '' }}>On Leave</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Work Schedule *</label>
                                <select name="work_schedule" class="form-select" required>
                                    <option value="regular" {{ $employee->work_schedule == 'regular' ? 'selected' : '' }}>Regular</option>
                                    <option value="flexible" {{ $employee->work_schedule == 'flexible' ? 'selected' : '' }}>Flexible</option>
                                    <option value="shift" {{ $employee->work_schedule == 'shift' ? 'selected' : '' }}>Shift</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Device Information -->
                    <div class="col-md-12 mb-4">
                        <h5 class="border-bottom pb-2">Device Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Device User ID</label>
                                <input type="text" name="device_user_id" class="form-control"
                                       value="{{ $employee->device_user_id }}">
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" 
                                           {{ $employee->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive">
                                        Active Employee
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Biometric Templates (Advanced) -->
                    <div class="col-md-12 mb-4">
                        <h5 class="border-bottom pb-2">Biometric Templates</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Fingerprint Template</label>
                                <textarea name="fingerprint_template" class="form-control" rows="3"
                                          placeholder="JSON format fingerprint template data">{{ $employee->fingerprint_template }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Face Template</label>
                                <textarea name="face_template" class="form-control" rows="3"
                                          placeholder="JSON format face template data">{{ $employee->face_template }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Employee
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('employeeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Handle checkbox
    data.is_active = document.getElementById('isActive').checked;
    
    fetch('{{ route("employees.update", $employee) }}', {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Employee updated successfully!');
            window.location.href = '{{ route("employees.show", $employee) }}';
        } else {
            alert('Failed to update employee: ' + data.message);
            if (data.errors) {
                console.log('Validation errors:', data.errors);
            }
        }
    })
    .catch(error => {
        alert('Error updating employee');
        console.error('Error:', error);
    });
});
</script>
@endpush
