@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                    <h1 class="text-xl font-semibold text-gray-900">Settings</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500">Logged in as: {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Settings Navigation -->
        <div class="mb-8">
            <nav class="flex space-x-8" aria-label="Settings navigation">
                <button onclick="showTab('profile')" id="profile-tab" class="tab-button active border-b-2 border-blue-500 text-blue-600 font-medium py-2 px-1">
                    <i class="fas fa-user mr-2"></i>Profile Settings
                </button>
                <a href="{{ route('settings.account') }}" class="tab-button border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium py-2 px-1">
                    <i class="fas fa-cog mr-2"></i>Account Settings
                </a>
                <a href="{{ route('settings.password') }}" class="tab-button border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium py-2 px-1">
                    <i class="fas fa-key mr-2"></i>Change Password
                </a>
                <a href="{{ route('settings.notifications') }}" class="tab-button border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium py-2 px-1 relative">
                    <i class="fas fa-bell mr-2"></i>Notifications
                    <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </a>
                <button onclick="showTab('devices')" id="devices-tab" class="tab-button border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium py-2 px-1">
                    <i class="fas fa-server mr-2"></i>Device Management
                </button>
                <button onclick="showTab('reports')" id="reports-tab" class="tab-button border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium py-2 px-1">
                    <i class="fas fa-chart-bar mr-2"></i>Report Customization
                </button>
            </nav>
        </div>

        <!-- Device Management Tab -->
        <div id="devices-content" class="tab-content">
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-medium text-gray-900">Device Management</h2>
                        <button onclick="openAddDeviceModal()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                            <i class="fas fa-plus mr-2"></i>Add Device
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <div class="flex items-center space-x-4">
                            <input type="text" placeholder="Search devices..." class="border rounded-md px-3 py-2 flex-1" id="deviceSearch">
                            <select class="border rounded-md px-3 py-2" id="deviceFilter">
                                <option value="">All Devices</option>
                                <option value="online">Online</option>
                                <option value="offline">Offline</option>
                                <option value="fingerprint">Fingerprint</option>
                                <option value="face">Face Recognition</option>
                            </select>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Device Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Sync</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="devicesTableBody" class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>Loading devices...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Customization Tab -->
        <div id="reports-content" class="tab-content hidden">
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Report Customization</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Report Settings -->
                        <div>
                            <h3 class="text-md font-medium text-gray-900 mb-4">Report Settings</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Default Date Range</label>
                                    <select class="w-full border rounded-md px-3 py-2">
                                        <option>Last 7 days</option>
                                        <option>Last 30 days</option>
                                        <option>This Month</option>
                                        <option>Last Quarter</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Export Format</label>
                                    <select class="w-full border rounded-md px-3 py-2">
                                        <option>PDF</option>
                                        <option>Excel</option>
                                        <option>CSV</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Include in Reports</label>
                                    <div class="space-y-2">
                                        <label class="flex items-center">
                                            <input type="checkbox" checked class="mr-2">
                                            <span class="text-sm">Employee Details</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" checked class="mr-2">
                                            <span class="text-sm">Attendance Times</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" checked class="mr-2">
                                            <span class="text-sm">Department Information</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" class="mr-2">
                                            <span class="text-sm">Device Information</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule Reports -->
                        <div>
                            <h3 class="text-md font-medium text-gray-900 mb-4">Scheduled Reports</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Daily Attendance Report</label>
                                    <div class="flex items-center space-x-2">
                                        <input type="time" value="17:00" class="border rounded-md px-3 py-2">
                                        <button class="bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700 text-sm">
                                            Schedule
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Weekly Summary Report</label>
                                    <div class="flex items-center space-x-2">
                                        <select class="border rounded-md px-3 py-2">
                                            <option>Friday</option>
                                            <option>Monday</option>
                                            <option>Sunday</option>
                                        </select>
                                        <input type="time" value="16:00" class="border rounded-md px-3 py-2">
                                        <button class="bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700 text-sm">
                                            Schedule
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Recipients</label>
                                    <textarea class="w-full border rounded-md px-3 py-2" rows="3" placeholder="Enter email addresses separated by commas"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6">
                        <button onclick="saveReportSettings()" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
                            <i class="fas fa-save mr-2"></i>Save Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Settings Tab -->
        <div id="profile-content" class="tab-content">
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Profile Settings</h2>
                </div>
                <div class="p-6 text-center">
                    <div class="mb-6">
                        <i class="fas fa-user fa-4x text-primary mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Manage Your Profile</h3>
                        <p class="text-gray-600 mb-6">Update your personal information, change password, and manage your account settings.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('settings.profile') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 text-center">
                            <i class="fas fa-user-edit mr-2"></i>Personal Information
                        </a>
                        <a href="{{ route('settings.account') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 text-center">
                            <i class="fas fa-cog mr-2"></i>Account Preferences
                        </a>
                        <a href="{{ route('settings.password') }}" class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 text-center">
                            <i class="fas fa-key mr-2"></i>Change Password
                        </a>
                        <a href="{{ route('settings.notifications') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 text-center relative">
                            <i class="fas fa-bell mr-2"></i>Notifications
                            <span class="absolute top-2 right-2 w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Device Modal -->
<div id="addDeviceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Device</h3>
            <form id="addDeviceForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Device Name</label>
                    <input type="text" name="device_name" required class="w-full border rounded-md px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Device Type</label>
                    <select name="device_type" required class="w-full border rounded-md px-3 py-2">
                        <option value="">Select Type</option>
                        <option value="fingerprint">Fingerprint Scanner</option>
                        <option value="face">Face Recognition</option>
                        <option value="rfid">RFID Card Reader</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                    <input type="text" name="location" required class="w-full border rounded-md px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">IP Address</label>
                    <input type="text" name="ip_address" placeholder="192.168.1.100" class="w-full border rounded-md px-3 py-2">
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAddDeviceModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Add Device
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Tab functionality
    function showTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.add('hidden');
        });
        
        // Remove active class from all tab buttons
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('active', 'border-blue-500', 'text-blue-600');
            button.classList.add('border-transparent', 'text-gray-500');
        });
        
        // Show selected tab
        document.getElementById(tabName + '-content').classList.remove('hidden');
        
        // Add active class to selected tab button
        const activeTab = document.getElementById(tabName + '-tab');
        activeTab.classList.add('active', 'border-blue-500', 'text-blue-600');
        activeTab.classList.remove('border-transparent', 'text-gray-500');
        
        // Load data for specific tabs
        if (tabName === 'devices') {
            loadDevices();
        }
    }

    // Device Management Functions
    function loadDevices() {
        const tbody = document.getElementById('devicesTableBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                    <i class="fas fa-spinner fa-spin mr-2"></i>Loading devices...
                </td>
            </tr>
        `;
        
        // Simulate loading devices
        setTimeout(() => {
            const devices = [
                { id: 1, name: 'Main Entrance', type: 'fingerprint', location: 'Front Door', status: 'online', lastSync: '2 mins ago' },
                { id: 2, name: 'Back Office', type: 'face', location: 'Office Area', status: 'online', lastSync: '5 mins ago' },
                { id: 3, name: 'Warehouse', type: 'rfid', location: 'Warehouse', status: 'offline', lastSync: '2 hours ago' }
            ];
            
            tbody.innerHTML = devices.map(device => `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${device.name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="px-2 py-1 text-xs rounded-full ${device.type === 'fingerprint' ? 'bg-blue-100 text-blue-800' : device.type === 'face' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800'}">
                            ${device.type}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${device.location}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full ${device.status === 'online' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                            ${device.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${device.lastSync}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="editDevice(${device.id})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                        <button onclick="deleteDevice(${device.id})" class="text-red-600 hover:text-red-900">Delete</button>
                    </td>
                </tr>
            `).join('');
        }, 1000);
    }

    function openAddDeviceModal() {
        document.getElementById('addDeviceModal').classList.remove('hidden');
    }

    function closeAddDeviceModal() {
        document.getElementById('addDeviceModal').classList.add('hidden');
        document.getElementById('addDeviceForm').reset();
    }

    function editDevice(id) {
        alert('Edit device functionality would be implemented here. Device ID: ' + id);
    }

    function deleteDevice(id) {
        if (confirm('Are you sure you want to delete this device?')) {
            alert('Device deleted successfully. Device ID: ' + id);
            loadDevices();
        }
    }

    // Report Settings Functions
    function saveReportSettings() {
        alert('Report settings saved successfully!');
    }

    // Profile Functions
    function updateProfile() {
        alert('Profile updated successfully!');
    }

    // Form submission
    document.getElementById('addDeviceForm').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Device added successfully!');
        closeAddDeviceModal();
        loadDevices();
    });

    // Search and filter functionality
    document.getElementById('deviceSearch')?.addEventListener('input', loadDevices);
    document.getElementById('deviceFilter')?.addEventListener('change', loadDevices);

    // Initialize with devices tab
    document.addEventListener('DOMContentLoaded', function() {
        loadDevices();
    });
</script>

<style>
.tab-button.active {
    border-bottom-color: #3b82f6 !important;
    color: #3b82f6 !important;
}
</style>
@endsection
