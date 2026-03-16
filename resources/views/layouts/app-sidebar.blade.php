<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Attendance System') - MyChurch</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional styles for sidebar layout -->
    <style>
        /* Main content area with sidebar */
        .main-content {
            margin-left: 16rem; /* 256px - sidebar width */
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        
        .main-content.sidebar-collapsed {
            margin-left: 5rem; /* 80px - collapsed sidebar width */
        }
        
        /* Mobile responsive */
        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
            }
        }
        
        /* Top bar */
        .top-bar {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 30;
        }
        
        /* Content padding */
        .content-area {
            padding: 2rem;
        }
        
        @media (max-width: 768px) {
            .content-area {
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Advanced Sidebar -->
    <x-sidebar />
    
    <!-- Main Content Area -->
    <div id="mainContent" class="main-content">
        
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <!-- Mobile menu toggle -->
                    <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-gray-700">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Page Title -->
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('breadcrumb')
                            <div class="text-sm text-gray-500 mt-1">
                                @yield('breadcrumb')
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Top Bar Actions -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button onclick="toggleNotifications()" class="relative p-2 text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas fa-bell text-xl"></i>
                            <span id="topNotificationBadge" class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full hidden"></span>
                        </button>
                        
                        <!-- Notifications Dropdown -->
                        <div id="notificationsDropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 hidden z-50">
                            <div class="p-4 border-b border-gray-200">
                                <h3 class="font-semibold text-gray-900">Notifications</h3>
                            </div>
                            <div id="notificationsList" class="max-h-96 overflow-y-auto">
                                <!-- Notifications will be loaded here -->
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Menu -->
                    <div class="relative">
                        <button onclick="toggleUserMenu()" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors">
                            <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        
                        <!-- User Menu Dropdown -->
                        <div id="userMenuDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 hidden z-50">
                            <div class="py-2">
                                <a href="{{ route('settings.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-user mr-2"></i> Profile
                                </a>
                                <a href="{{ route('settings.account') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-cog mr-2"></i> Account Settings
                                </a>
                                <div class="border-t border-gray-200 my-2"></div>
                                <form action="{{ route('logout') }}" method="POST" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Page Content -->
        <div class="content-area">
            @yield('content')
        </div>
        
    </div>
    
    <!-- Flash Messages -->
    @if(session()->has('success') || session()->has('error') || session()->has('warning') || session()->has('info'))
        <div class="fixed top-4 right-4 z-50 space-y-2" id="flashMessages">
            @if(session()->has('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            
            @if(session()->has('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            
            @if(session()->has('warning'))
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif
            
            @if(session()->has('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                    <i class="fas fa-info-circle"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif
        </div>
    @endif
    
    @stack('scripts')
    
    <script>
        // Update main content margin based on sidebar state
        function updateMainContentMargin() {
            const sidebar = document.getElementById('advancedSidebar');
            const mainContent = document.getElementById('mainContent');
            
            if (sidebar.classList.contains('w-20')) {
                mainContent.classList.add('sidebar-collapsed');
            } else {
                mainContent.classList.remove('sidebar-collapsed');
            }
        }
        
        // Toggle notifications dropdown
        function toggleNotifications() {
            const dropdown = document.getElementById('notificationsDropdown');
            dropdown.classList.toggle('hidden');
            
            // Close user menu if open
            document.getElementById('userMenuDropdown').classList.add('hidden');
            
            // Load notifications if opening
            if (!dropdown.classList.contains('hidden')) {
                loadNotifications();
            }
        }
        
        // Toggle user menu dropdown
        function toggleUserMenu() {
            const dropdown = document.getElementById('userMenuDropdown');
            dropdown.classList.toggle('hidden');
            
            // Close notifications if open
            document.getElementById('notificationsDropdown').classList.add('hidden');
        }
        
        // Load notifications
        function loadNotifications() {
            fetch('{{ route("settings.notifications.api") }}')
                .then(response => response.json())
                .then(data => {
                    const list = document.getElementById('notificationsList');
                    list.innerHTML = '';
                    
                    if (data.notifications && data.notifications.length > 0) {
                        data.notifications.forEach(notification => {
                            const item = document.createElement('div');
                            item.className = 'p-4 border-b border-gray-100 hover:bg-gray-50 cursor-pointer';
                            item.innerHTML = `
                                <div class="flex items-start space-x-3">
                                    <div class="w-2 h-2 bg-${notification.type === 'success' ? 'green' : notification.type === 'warning' ? 'yellow' : 'blue'}-500 rounded-full mt-2"></div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-900">${notification.message}</p>
                                        <p class="text-xs text-gray-500 mt-1">${notification.time}</p>
                                    </div>
                                </div>
                            `;
                            list.appendChild(item);
                        });
                    } else {
                        list.innerHTML = `
                            <div class="p-4 text-center text-gray-500">
                                <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                <p class="text-sm">No notifications</p>
                            </div>
                        `;
                    }
                });
        }
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            const notificationsDropdown = document.getElementById('notificationsDropdown');
            const userMenuDropdown = document.getElementById('userMenuDropdown');
            
            if (!e.target.closest('#notificationsDropdown') && !e.target.closest('button[onclick="toggleNotifications()"]')) {
                notificationsDropdown.classList.add('hidden');
            }
            
            if (!e.target.closest('#userMenuDropdown') && !e.target.closest('button[onclick="toggleUserMenu()"]')) {
                userMenuDropdown.classList.add('hidden');
            }
        });
        
        // Auto-hide flash messages
        setTimeout(() => {
            const flashMessages = document.getElementById('flashMessages');
            if (flashMessages) {
                flashMessages.style.opacity = '0';
                flashMessages.style.transition = 'opacity 0.5s ease';
                setTimeout(() => flashMessages.remove(), 500);
            }
        }, 5000);
        
        // Watch for sidebar changes
        const observer = new MutationObserver(updateMainContentMargin);
        observer.observe(document.getElementById('advancedSidebar'), { 
            attributes: true, 
            attributeFilter: ['class'] 
        });
        
        // Initialize
        updateMainContentMargin();
    </script>
</body>
</html>
