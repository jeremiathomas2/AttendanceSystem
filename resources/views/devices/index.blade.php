@extends('layouts.app')

@section('page-title', 'Devices Management')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">Devices Management</h1>
            <p class="text-muted mb-0">Manage attendance devices and monitor their status</p>
        </div>
        <div>
            <a href="{{ route('devices.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Device
            </a>
        </div>
    </div>
</div>

    <!-- Filters -->
<div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('devices.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Name, Serial, IP..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="online" {{ request('status') == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="offline" {{ request('status') == 'offline' ? 'selected' : '' }}>Offline</option>
                            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="error" {{ request('status') == 'error' ? 'selected' : '' }}>Error</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Device Type</label>
                        <select name="device_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="fingerprint" {{ request('device_type') == 'fingerprint' ? 'selected' : '' }}>Fingerprint</option>
                            <option value="face" {{ request('device_type') == 'face' ? 'selected' : '' }}>Face Recognition</option>
                            <option value="multi_biometric" {{ request('device_type') == 'multi_biometric' ? 'selected' : '' }}>Multi-Biometric</option>
                            <option value="rfid" {{ request('device_type') == 'rfid' ? 'selected' : '' }}>RFID</option>
                            <option value="mobile" {{ request('device_type') == 'mobile' ? 'selected' : '' }}>Mobile</option>
                            <option value="web" {{ request('device_type') == 'web' ? 'selected' : '' }}>Web</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="{{ route('devices.index') }}" class="btn btn-outline-secondary">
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
                            <h4 class="mb-0">{{ $devices->total() }}</h4>
                            <p class="mb-0">Total Devices</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-mobile-alt fa-2x"></i>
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
                            <h4 class="mb-0">{{ $devices->where('status', 'online')->count() }}</h4>
                            <p class="mb-0">Online</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-wifi fa-2x"></i>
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
                            <h4 class="mb-0">{{ $devices->where('status', 'offline')->count() }}</h4>
                            <p class="mb-0">Offline</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-wifi-slash fa-2x"></i>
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
                            <h4 class="mb-0">{{ $devices->sum('current_users') }}</h4>
                            <p class="mb-0">Total Users</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Devices Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Devices List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Device Name</th>
                            <th>Serial Number</th>
                            <th>IP Address</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Users</th>
                            <th>Last Activity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($devices as $device)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                        <i class="fas fa-mobile-alt text-white"></i>
                                    </div>
                                    {{ $device->device_name }}
                                </div>
                            </td>
                            <td><code>{{ $device->device_serial }}</code></td>
                            <td>{{ $device->device_ip }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $device->device_type)) }}</span>
                            </td>
                            <td>{{ $device->location }}</td>
                            <td>
                                <span class="badge bg-{{ $device->status == 'online' ? 'success' : ($device->status == 'offline' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($device->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span>{{ $device->current_users }}</span>
                                    <small class="text-muted ms-1">/ {{ $device->max_users }}</small>
                                </div>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $device->last_heartbeat ? $device->last_heartbeat->diffForHumans() : 'Never' }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('devices.show', $device) }}" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('devices.edit', $device) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-info" onclick="testConnection({{ $device->id }})" title="Test Connection">
                                        <i class="fas fa-plug"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" onclick="syncDevice({{ $device->id }})" title="Sync Device">
                                        <i class="fas fa-sync"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="configureDevice({{ $device->id }})" title="Configure">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteDevice({{ $device->id }})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-mobile-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No devices found</p>
                                <a href="{{ route('devices.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add First Device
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
                    Showing {{ $devices->firstItem() }} to {{ $devices->lastItem() }} of {{ $devices->total() }} devices
                </div>
                <div>
                    {{ $devices->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Device Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="statusContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading device status...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="configModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Device Configuration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="configForm">
                    <div class="mb-3">
                        <label class="form-label">Work Start Time</label>
                        <input type="time" name="work_start_time" class="form-control" value="09:00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Work End Time</label>
                        <input type="time" name="work_end_time" class="form-control" value="17:00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Grace Period (minutes)</label>
                        <input type="number" name="grace_period" class="form-control" value="15" min="0" max="60">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sync Interval (seconds)</label>
                        <input type="number" name="sync_interval" class="form-control" value="300" min="60" max="3600">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="auto_sync" id="autoSync" checked>
                        <label class="form-check-label" for="autoSync">Auto Sync</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Configuration</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function testConnection(deviceId) {
    fetch(`/devices/${deviceId}/test-connection`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Connection test successful! Response time: ' + data.data.response_time);
            location.reload();
        } else {
            alert('Connection test failed: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error testing connection');
    });
}

function syncDevice(deviceId) {
    if (confirm('Are you sure you want to sync this device?')) {
        fetch(`/devices/${deviceId}/sync`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Device synchronized successfully! Records synced: ' + data.data.records_synced);
                location.reload();
            } else {
                alert('Sync failed: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error syncing device');
        });
    }
}

function configureDevice(deviceId) {
    const modal = new bootstrap.Modal(document.getElementById('configModal'));
    document.getElementById('configForm').setAttribute('data-device-id', deviceId);
    modal.show();
}

function deleteDevice(deviceId) {
    if (confirm('Are you sure you want to delete this device? This action cannot be undone.')) {
        fetch(`/devices/${deviceId}`, {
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
                alert('Failed to delete device: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error deleting device');
        });
    }
}

// Configuration form submission
document.getElementById('configForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const deviceId = this.getAttribute('data-device-id');
    const formData = new FormData(this);
    
    fetch(`/devices/${deviceId}/configuration`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            work_start_time: formData.get('work_start_time') + ':00',
            work_end_time: formData.get('work_end_time') + ':00',
            grace_period: formData.get('grace_period'),
            sync_interval: formData.get('sync_interval'),
            auto_sync: formData.get('auto_sync') === 'on'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Configuration updated successfully!');
            bootstrap.Modal.getInstance(document.getElementById('configModal')).hide();
        } else {
            alert('Failed to update configuration: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error updating configuration');
    });
});
</script>
@endpush
