@extends('layouts.app')

@section('page-title', 'Add New Employee')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">Add New Employee</h1>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Employees
        </a>
    </div>
</div>

    <div class="card">
    <div class="card-body">
            <form id="employeeForm">
                @csrf
                <div class="row">
                    <!-- Personal Information -->
                    <div class="col-md-12 mb-4">
                        <h5 class="border-bottom pb-2">Personal Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Employee ID *</label>
                                <input type="text" name="employee_id" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">RFID Card</label>
                                <input type="text" name="rfid_card" class="form-control" placeholder="Auto-generated if empty">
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
                                    <option value="Information Technology">Information Technology</option>
                                    <option value="Human Resources">Human Resources</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Operations">Operations</option>
                                    <option value="Marketing">Marketing</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Position *</label>
                                <input type="text" name="position" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Salary</label>
                                <input type="number" name="salary" class="form-control" step="0.01">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hire Date *</label>
                                <input type="date" name="hire_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Employment Status *</label>
                                <select name="employment_status" class="form-select" required>
                                    <option value="active">Active</option>
                                    <option value="terminated">Terminated</option>
                                    <option value="suspended">Suspended</option>
                                    <option value="on_leave">On Leave</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Work Schedule *</label>
                                <select name="work_schedule" class="form-select" required>
                                    <option value="regular">Regular</option>
                                    <option value="flexible">Flexible</option>
                                    <option value="shift">Shift</option>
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
                                <input type="text" name="device_user_id" class="form-control" placeholder="Auto-generated if empty">
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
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
                                          placeholder="JSON format fingerprint template data"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Face Template</label>
                                <textarea name="face_template" class="form-control" rows="3"
                                          placeholder="JSON format face template data"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Employee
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
    
    fetch('{{ route("employees.store") }}', {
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
            alert('Employee created successfully!');
            window.location.href = '{{ route("employees.index") }}';
        } else {
            alert('Failed to create employee: ' + data.message);
            if (data.errors) {
                console.log('Validation errors:', data.errors);
            }
        }
    })
    .catch(error => {
        alert('Error creating employee');
        console.error('Error:', error);
    });
});
</script>
@endpush
