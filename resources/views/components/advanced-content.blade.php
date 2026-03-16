@php
    $title = $title ?? 'Content Area';
    $breadcrumb = $breadcrumb ?? '';
    $actions = $actions ?? [];
    $stats = $stats ?? [];
    $showFilters = $showFilters ?? true;
    $showSearch = $showSearch ?? true;
@endphp

<!-- Advanced Content Area Component -->
<div class="space-y-6">
    
    <!-- Page Header with Gradient Background -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ $title }}</h1>
                    @if($breadcrumb)
                        <p class="text-indigo-100 text-sm mt-1">{{ $breadcrumb }}</p>
                    @endif
                </div>
                
                @if(!empty($actions))
                <div class="flex items-center space-x-3">
                    @foreach($actions as $action)
                        @if($action['type'] === 'link')
                            <a href="{{ $action['url'] ?? '#' }}" 
                               class="bg-white text-indigo-600 hover:bg-indigo-50 px-4 py-2 rounded-lg transition-colors flex items-center space-x-2 font-medium">
                                @if($action['icon'] ?? false)
                                    <i class="{{ $action['icon'] }}"></i>
                                @endif
                                <span>{{ $action['label'] }}</span>
                            </a>
                        @elseif($action['type'] === 'button')
                            <button onclick="{{ $action['onclick'] ?? 'void(0)' }}" 
                                    class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-colors flex items-center space-x-2">
                                @if($action['icon'] ?? false)
                                    <i class="{{ $action['icon'] }}"></i>
                                @endif
                                <span>{{ $action['label'] }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        
        <!-- Statistics Cards -->
        @if(!empty($stats))
        <div class="p-6 border-b border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ min(count($stats), 5) }} gap-4">
                @foreach($stats as $stat)
                    <div class="bg-gradient-to-br from-{{ $stat['color'] ?? 'gray' }}-50 to-{{ $stat['color'] ?? 'gray' }}-100 rounded-lg p-4 border border-{{ $stat['color'] ?? 'gray' }}-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-{{ $stat['color'] ?? 'gray' }}-600 text-sm font-medium">{{ $stat['label'] }}</p>
                                <p class="text-2xl font-bold text-{{ $stat['color'] ?? 'gray' }}-900">{{ $stat['value'] ?? 0 }}</p>
                                @if($stat['change'] ?? false)
                                    <p class="text-xs text-{{ $stat['color'] ?? 'gray' }}-500 mt-1">
                                        <i class="fas fa-{{ $stat['change_type'] ?? 'up' }} mr-1"></i>
                                        {{ $stat['change'] }}
                                    </p>
                                @endif
                            </div>
                            <div class="w-10 h-10 bg-{{ $stat['color'] ?? 'gray' }}-200 rounded-lg flex items-center justify-center">
                                <i class="{{ $stat['icon'] ?? 'fas fa-chart-bar' }} text-{{ $stat['color'] ?? 'gray' }}-600"></i>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Advanced Filters -->
        @if($showFilters || $showSearch)
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ request()->url() }}" class="space-y-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Filters & Search</h3>
                    @if($showFilters)
                        <button type="button" onclick="toggleAdvancedFilters('{{ $id ?? uniqid() }}')" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            <i class="fas fa-cog mr-1"></i> Advanced Filters
                        </button>
                    @endif
                </div>
                
                <!-- Basic Filters -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @if($showSearch)
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                        <div class="relative">
                            <input type="text" name="search" 
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="Search..." 
                                   value="{{ request('search') }}">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                    @endif
                    
                    {{ $slot }}
                    
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-search mr-2"></i>Search
                        </button>
                        <a href="{{ request()->url() }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Advanced Filters (Hidden by default) -->
                @if($showFilters)
                <div id="advancedFilters-{{ $id ?? uniqid() }}" class="hidden space-y-4 pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Additional filter fields can be added here -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                            <div class="flex space-x-2">
                                <input type="date" name="start_date" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="date" name="end_date" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All Categories</option>
                                <option value="general">General</option>
                                <option value="urgent">Urgent</option>
                                <option value="normal">Normal</option>
                            </select>
                        </div>
                    </div>
                </div>
                @endif
            </form>
        </div>
        @endif
    </div>
    
    <!-- Main Content Area -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @yield('advanced-content')
    </div>
</div>

<script>
function toggleAdvancedFilters(id) {
    const filters = document.getElementById('advancedFilters-' + id);
    filters.classList.toggle('hidden');
}
</script>
