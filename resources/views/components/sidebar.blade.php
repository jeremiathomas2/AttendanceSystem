@php
    $currentRoute = request()->route()->getName();
    $user = auth()->user();
@endphp

<!-- Advanced Sidebar Navigation -->
<div id="advancedSidebar" class="fixed left-0 top-0 h-screen bg-white shadow-2xl transition-all duration-300 z-50 {{ isset($collapsed) && $collapsed ? 'w-20' : 'w-64' }} overflow-hidden flex flex-col">
    
    <!-- Sidebar Header -->
    <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 p-4 border-b border-indigo-700">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-lg">
                    <i class="fas fa-church text-indigo-600 text-lg"></i>
                </div>
                <div class="{{ isset($collapsed) && $collapsed ? 'hidden' : 'block' }}">
                    <h2 class="text-white font-bold text-lg">MyChurch</h2>
                    <p class="text-indigo-200 text-xs">Attendance System</p>
                </div>
            </div>
            <button onclick="toggleSidebar()" class="text-white hover:bg-indigo-700 p-2 rounded-lg transition-colors">
                <i class="fas fa-{{ isset($collapsed) && $collapsed ? 'expand' : 'compress' }}-alt"></i>
            </button>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="p-4 border-b border-gray-200">
        <div class="relative">
            <input 
                type="text" 
                id="sidebarSearch"
                placeholder="Search menu..." 
                class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}"
                onkeyup="searchMenu(this.value)"
            >
            <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}"></i>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto p-4 space-y-2">
        
        <!-- Dashboard -->
        <div class="menu-item" data-menu="dashboard">
            <a href="{{ route('dashboard') }}" class="nav-link flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 {{ $currentRoute == 'dashboard' ? 'bg-indigo-50 text-indigo-600 border-l-4 border-indigo-600' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                <i class="fas fa-tachometer-alt text-lg w-5"></i>
                <span class="{{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">Dashboard</span>
                @if($currentRoute == 'dashboard')
                    <div class="ml-auto w-2 h-2 bg-indigo-600 rounded-full {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}"></div>
                @endif
            </a>
        </div>

        <!-- Employee Management -->
        <div class="menu-item" data-menu="employees">
            <div class="nav-group">
                <button onclick="toggleSubmenu('employeesSubmenu')" class="nav-link flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 w-full text-left {{ str_contains($currentRoute, 'employees') ? 'bg-indigo-50 text-indigo-600 border-l-4 border-indigo-600' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                    <i class="fas fa-users text-lg w-5"></i>
                    <span class="{{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">Employee Management</span>
                    <i class="fas fa-chevron-down ml-auto transition-transform {{ isset($collapsed) && $collapsed ? 'hidden' : '' }} {{ str_contains($currentRoute, 'employees') ? 'rotate-180' : '' }}" id="employeesSubmenu-icon"></i>
                </button>
                <div id="employeesSubmenu" class="mt-1 space-y-1 {{ !str_contains($currentRoute, 'employees') ? 'hidden' : '' }} {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">
                    <a href="{{ route('employees.index') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'employees.index' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-list text-xs"></i>
                        <span>All Employees</span>
                    </a>
                    <a href="{{ route('employees.create') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'employees.create' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-plus text-xs"></i>
                        <span>Add Employee</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Device Management -->
        <div class="menu-item" data-menu="devices">
            <div class="nav-group">
                <button onclick="toggleSubmenu('devicesSubmenu')" class="nav-link flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 w-full text-left {{ str_contains($currentRoute, 'devices') ? 'bg-indigo-50 text-indigo-600 border-l-4 border-indigo-600' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                    <i class="fas fa-fingerprint text-lg w-5"></i>
                    <span class="{{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">Device Management</span>
                    <i class="fas fa-chevron-down ml-auto transition-transform {{ isset($collapsed) && $collapsed ? 'hidden' : '' }} {{ str_contains($currentRoute, 'devices') ? 'rotate-180' : '' }}" id="devicesSubmenu-icon"></i>
                </button>
                <div id="devicesSubmenu" class="mt-1 space-y-1 {{ !str_contains($currentRoute, 'devices') ? 'hidden' : '' }} {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">
                    <a href="{{ route('devices.index') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'devices.index' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-list text-xs"></i>
                        <span>All Devices</span>
                    </a>
                    <a href="{{ route('devices.create') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'devices.create' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-plus text-xs"></i>
                        <span>Add Device</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Attendance Management -->
        <div class="menu-item" data-menu="attendances">
            <div class="nav-group">
                <button onclick="toggleSubmenu('attendancesSubmenu')" class="nav-link flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 w-full text-left {{ str_contains($currentRoute, 'attendances') ? 'bg-indigo-50 text-indigo-600 border-l-4 border-indigo-600' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                    <i class="fas fa-clock text-lg w-5"></i>
                    <span class="{{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">Attendance</span>
                    <i class="fas fa-chevron-down ml-auto transition-transform {{ isset($collapsed) && $collapsed ? 'hidden' : '' }} {{ str_contains($currentRoute, 'attendances') ? 'rotate-180' : '' }}" id="attendancesSubmenu-icon"></i>
                </button>
                <div id="attendancesSubmenu" class="mt-1 space-y-1 {{ !str_contains($currentRoute, 'attendances') ? 'hidden' : '' }} {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">
                    <a href="{{ route('attendances.index') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'attendances.index' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-list text-xs"></i>
                        <span>All Records</span>
                    </a>
                    <a href="{{ route('attendances.create') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'attendances.create' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-plus text-xs"></i>
                        <span>Add Record</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Reports -->
        <div class="menu-item" data-menu="reports">
            <div class="nav-group">
                <button onclick="toggleSubmenu('reportsSubmenu')" class="nav-link flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 w-full text-left {{ str_contains($currentRoute, 'reports') ? 'bg-indigo-50 text-indigo-600 border-l-4 border-indigo-600' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                    <i class="fas fa-chart-bar text-lg w-5"></i>
                    <span class="{{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">Reports</span>
                    <i class="fas fa-chevron-down ml-auto transition-transform {{ isset($collapsed) && $collapsed ? 'hidden' : '' }} {{ str_contains($currentRoute, 'reports') ? 'rotate-180' : '' }}" id="reportsSubmenu-icon"></i>
                </button>
                <div id="reportsSubmenu" class="mt-1 space-y-1 {{ !str_contains($currentRoute, 'reports') ? 'hidden' : '' }} {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">
                    <a href="{{ route('reports-system.index') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'reports-system.index' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-file-alt text-xs"></i>
                        <span>Report Center</span>
                    </a>
                    <a href="#" onclick="generateQuickReport('attendance')" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-50 hover:text-indigo-600">
                        <i class="fas fa-bolt text-xs"></i>
                        <span>Quick Report</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Settings -->
        <div class="menu-item" data-menu="settings">
            <div class="nav-group">
                <button onclick="toggleSubmenu('settingsSubmenu')" class="nav-link flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 w-full text-left {{ str_contains($currentRoute, 'settings') ? 'bg-indigo-50 text-indigo-600 border-l-4 border-indigo-600' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                    <i class="fas fa-cog text-lg w-5"></i>
                    <span class="{{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">Settings</span>
                    <i class="fas fa-chevron-down ml-auto transition-transform {{ isset($collapsed) && $collapsed ? 'hidden' : '' }} {{ str_contains($currentRoute, 'settings') ? 'rotate-180' : '' }}" id="settingsSubmenu-icon"></i>
                </button>
                <div id="settingsSubmenu" class="mt-1 space-y-1 {{ !str_contains($currentRoute, 'settings') ? 'hidden' : '' }} {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">
                    <a href="{{ route('settings.profile') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'settings.profile' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-user text-xs"></i>
                        <span>Profile</span>
                    </a>
                    <a href="{{ route('settings.system') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'settings.system' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-sliders-h text-xs"></i>
                        <span>System</span>
                    </a>
                    <a href="{{ route('settings.notifications') }}" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 {{ $currentRoute == 'settings.notifications' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-indigo-600' }}">
                        <i class="fas fa-bell text-xs"></i>
                        <span>Notifications</span>
                        <span id="notificationBadge" class="ml-auto w-2 h-2 bg-red-500 rounded-full hidden"></span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="border-t border-gray-200 pt-4 mt-4">
            <div class="menu-item" data-menu="quick">
                <div class="nav-group">
                    <button onclick="toggleSubmenu('quickSubmenu')" class="nav-link flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 w-full text-left text-gray-700 hover:bg-gray-50 hover:text-indigo-600">
                        <i class="fas fa-bolt text-lg w-5"></i>
                        <span class="{{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">Quick Actions</span>
                        <i class="fas fa-chevron-down ml-auto transition-transform {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}" id="quickSubmenu-icon"></i>
                    </button>
                    <div id="quickSubmenu" class="mt-1 space-y-1 hidden {{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">
                        <button onclick="quickAction('syncDevices')" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-50 hover:text-indigo-600 w-full text-left">
                            <i class="fas fa-sync text-xs"></i>
                            <span>Sync Devices</span>
                        </button>
                        <button onclick="quickAction('exportToday')" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-50 hover:text-indigo-600 w-full text-left">
                            <i class="fas fa-download text-xs"></i>
                            <span>Export Today</span>
                        </button>
                        <button onclick="quickAction('markAllPresent')" class="nav-sublink flex items-center space-x-2 px-8 py-2 text-sm rounded-lg transition-all duration-200 text-gray-600 hover:bg-gray-50 hover:text-indigo-600 w-full text-left">
                            <i class="fas fa-check-circle text-xs"></i>
                            <span>Mark All Present</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </nav>

    <!-- Stylish Logout Button -->
    <div class="mt-auto p-4 border-t border-gray-200 bg-gray-50">
        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="w-full group relative overflow-hidden bg-red-600 text-white font-medium py-3 px-4 rounded-lg transition-all duration-300 hover:bg-red-700 transform hover:scale-[1.02] hover:shadow-lg">
                <div class="relative z-10 flex items-center justify-center space-x-2">
                    <i class="fas fa-sign-out-alt transition-transform duration-300 group-hover:translate-x-1"></i>
                    <span class="{{ isset($collapsed) && $collapsed ? 'hidden' : '' }}">Sign Out</span>
                </div>
                <div class="absolute inset-0 bg-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <!-- Subtle shine effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
            </button>
        </form>
    </div>
</div>

<!-- Overlay for mobile -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

<style>
/* Ensure sidebar fits to bottom */
#advancedSidebar {
    height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Navigation area takes remaining space */
#advancedSidebar nav {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
}

/* Sidebar Animations */
.nav-link {
    position: relative;
    overflow: hidden;
}

.nav-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 3px;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    transform: translateX(-100%);
    transition: transform 0.3s ease;
}

.nav-link:hover::before,
.nav-link.bg-indigo-50::before {
    transform: translateX(0);
}

.nav-sublink {
    position: relative;
}

.nav-sublink::after {
    content: '';
    position: absolute;
    left: 20px;
    top: 50%;
    width: 4px;
    height: 4px;
    background: #9ca3af;
    border-radius: 50%;
    transform: translateY(-50%);
    transition: all 0.2s ease;
}

.nav-sublink:hover::after {
    background: #4f46e5;
    width: 6px;
    height: 6px;
}

/* Search Highlight */
.menu-item.search-highlight .nav-link {
    background: #fef3c7 !important;
    color: #d97706 !important;
}

/* Profile Dropdown Animations */
#profileDropdown {
    animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Profile Dropdown Hover Effects */
#profileDropdown .group:hover .group-hover\\:bg-indigo-200 {
    background-color: rgb(199 210 254);
}

#profileDropdown .group:hover .group-hover\\:text-indigo-600 {
    color: rgb(79 70 229);
}

/* Mobile Responsive */
@media (max-width: 1024px) {
    #advancedSidebar {
        transform: translateX(-100%);
    }
    
    #advancedSidebar.mobile-open {
        transform: translateX(0);
    }
}

/* Collapsed State */
#advancedSidebar.w-20 .nav-link {
    justify-content: center;
}

#advancedSidebar.w-20 .nav-link i {
    margin: 0;
}
</style>

<script>
// Sidebar Functions
function toggleSidebar() {
    const sidebar = document.getElementById('advancedSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.toggle('mobile-open');
    overlay.classList.toggle('hidden');
    
    // Save preference
    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('w-20'));
}

function toggleSubmenu(submenuId) {
    const submenu = document.getElementById(submenuId);
    const icon = document.getElementById(submenuId + '-icon');
    
    submenu.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
}

function searchMenu(query) {
    const menuItems = document.querySelectorAll('.menu-item');
    const searchQuery = query.toLowerCase();
    
    menuItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchQuery) || searchQuery === '') {
            item.classList.remove('hidden');
            if (searchQuery && text.includes(searchQuery)) {
                item.classList.add('search-highlight');
            } else {
                item.classList.remove('search-highlight');
            }
        } else {
            item.classList.add('hidden');
        }
    });
}

function quickAction(action) {
    switch(action) {
        case 'syncDevices':
            if (confirm('Sync all devices? This may take a few minutes.')) {
                // Implement sync logic
                showNotification('Devices sync started...', 'info');
            }
            break;
        case 'exportToday':
            window.open('/reports/export?date=today', '_blank');
            break;
        case 'markAllPresent':
            if (confirm('Mark all employees as present for today?')) {
                // Implement mark present logic
                showNotification('All employees marked present', 'success');
            }
            break;
    }
}

function generateQuickReport(type) {
    window.open(`/reports/generate?type=${type}&quick=true`, '_blank');
}

// Show notification function
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg flex items-center space-x-2 transform transition-all duration-300 translate-x-full`;
    
    const colors = {
        success: 'bg-green-50 border border-green-200 text-green-800',
        error: 'bg-red-50 border border-red-200 text-red-800',
        warning: 'bg-yellow-50 border border-yellow-200 text-yellow-800',
        info: 'bg-blue-50 border border-blue-200 text-blue-800'
    };
    
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-info-circle'
    };
    
    notification.classList.add(...colors[type].split(' '));
    notification.innerHTML = `
        <i class="${icons[type]}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
        notification.classList.add('translate-x-0');
    }, 100);
    
    // Auto remove
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

// Load notification count
function loadNotificationCount() {
    fetch('{{ route("settings.notifications.count") }}')
        .then(response => response.json())
        .then(data => {
            if (data.count > 0) {
                document.getElementById('notificationBadge').classList.remove('hidden');
            }
        });
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Load notification count
    loadNotificationCount();
    
    // Check mobile
    if (window.innerWidth < 1024) {
        document.getElementById('advancedSidebar').classList.add('mobile-open');
    }
});
document.addEventListener('DOMContentLoaded', function() {
    // Load notification count
    loadNotificationCount();
    
    // Check mobile
    if (window.innerWidth < 1024) {
        document.getElementById('advancedSidebar').classList.add('mobile-open');
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + K for search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('sidebarSearch').focus();
    }
    
    // Escape to close sidebar on mobile
    if (e.key === 'Escape' && window.innerWidth < 1024) {
        const sidebar = document.getElementById('advancedSidebar');
        if (sidebar.classList.contains('mobile-open')) {
            toggleSidebar();
        }
    }
});
</script>
