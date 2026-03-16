@php
    $data = $data ?? collect([]);
    $columns = $columns ?? 3;
    $cardClass = $cardClass ?? '';
    $showActions = $showActions ?? true;
    $emptyMessage = $emptyMessage ?? 'No records found';
    $emptyIcon = $emptyIcon ?? 'fas fa-inbox';
@endphp

<!-- Advanced Card Grid Component -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ $columns }} gap-6">
    @forelse($data as $item)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200 overflow-hidden {{ $cardClass }}">
            <!-- Card Header -->
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-start justify-between">
                    <div class="flex items-center space-x-3">
                        @if($item['avatar'] ?? false)
                            <img src="{{ $item['avatar'] }}" alt="{{ $item['name'] ?? 'Avatar' }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white font-bold text-lg">{{ substr($item['name'] ?? 'X', 0, 1) }}</span>
                            </div>
                        @endif
                        
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $item['name'] ?? 'Unknown' }}</h3>
                            @if($item['subtitle'] ?? false)
                                <p class="text-sm text-gray-500">{{ $item['subtitle'] }}</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($item['status'] ?? false)
                        @php
                            $statusColors = [
                                'active' => 'bg-green-100 text-green-800',
                                'inactive' => 'bg-gray-100 text-gray-800',
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'suspended' => 'bg-red-100 text-red-800',
                                'online' => 'bg-green-100 text-green-800',
                                'offline' => 'bg-red-100 text-red-800'
                            ];
                            $color = $statusColors[$item['status']] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $color }}">
                            {{ ucfirst(str_replace('_', ' ', $item['status'])) }}
                        </span>
                    @endif
                </div>
            </div>
            
            <!-- Card Body -->
            <div class="p-6">
                <!-- Main Content -->
                <div class="space-y-4">
                    @if($item['description'] ?? false)
                        <p class="text-sm text-gray-600 line-clamp-3">{{ $item['description'] }}</p>
                    @endif
                    
                    <!-- Details Grid -->
                    @if($item['details'] ?? false)
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($item['details'] as $detail)
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider">{{ $detail['label'] }}</p>
                                    <p class="text-sm font-medium text-gray-900">{{ $detail['value'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    
                    <!-- Stats -->
                    @if($item['stats'] ?? false)
                        <div class="flex items-center justify-between pt-2">
                            @foreach($item['stats'] as $stat)
                                <div class="text-center">
                                    <p class="text-lg font-bold text-gray-900">{{ $stat['value'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $stat['label'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    
                    <!-- Progress Bar -->
                    @if($item['progress'] ?? false)
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs text-gray-500">{{ $item['progress']['label'] ?? 'Progress' }}</span>
                                <span class="text-xs font-medium text-gray-900">{{ $item['progress']['value'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2 rounded-full" style="width: {{ $item['progress']['value'] }}%"></div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Tags -->
                    @if($item['tags'] ?? false)
                        <div class="flex flex-wrap gap-2">
                            @foreach($item['tags'] as $tag)
                                <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Card Footer -->
            @if($showActions && ($item['actions'] ?? true))
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            @if($item['actions'] ?? false)
                                @foreach($item['actions'] as $action)
                                    @if($action['type'] === 'link')
                                        <a href="{{ $action['url'] }}" 
                                           class="text-{{ $action['color'] ?? 'indigo' }}-600 hover:text-{{ $action['color'] ?? 'indigo' }}-800 text-sm font-medium">
                                            <i class="{{ $action['icon'] ?? 'fas fa-arrow-right' }} mr-1"></i>
                                            {{ $action['label'] }}
                                        </a>
                                    @elseif($action['type'] === 'button')
                                        <button onclick="{{ $action['onclick'] }}" 
                                                class="text-{{ $action['color'] ?? 'indigo' }}-600 hover:text-{{ $action['color'] ?? 'indigo' }}-800 text-sm font-medium">
                                            <i class="{{ $action['icon'] ?? 'fas fa-arrow-right' }} mr-1"></i>
                                            {{ $action['label'] }}
                                        </button>
                                    @endif
                                @endforeach
                            @else
                                <button onclick="viewItem({{ $item['id'] }})" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                    <i class="fas fa-eye mr-1"></i>View
                                </button>
                                <button onclick="editItem({{ $item['id'] }})" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </button>
                            @endif
                        </div>
                        
                        @if($item['menu'] ?? false)
                            <div class="relative">
                                <button onclick="toggleCardMenu({{ $item['id'] }})" class="text-gray-400 hover:text-gray-600 p-1">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div id="cardMenu{{ $item['id'] }}" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 hidden z-10">
                                    <div class="py-2">
                                        @foreach($item['menu'] as $menuItem)
                                            <button onclick="{{ $menuItem['onclick'] }}" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                <i class="{{ $menuItem['icon'] }} mr-2"></i>{{ $menuItem['label'] }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    @empty
        <div class="col-span-full">
            <div class="text-center py-12">
                <i class="{{ $emptyIcon }} text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg font-medium">{{ $emptyMessage }}</p>
                <p class="text-gray-400 text-sm mt-1">{{ $emptySubtitle ?? 'No data available to display' }}</p>
                @if($emptyAction ?? false)
                    <button onclick="{{ $emptyAction['onclick'] }}" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                        <i class="{{ $emptyAction['icon'] ?? 'fas fa-plus' }} mr-2"></i>{{ $emptyAction['label'] }}
                    </button>
                @endif
            </div>
        </div>
    @endforelse
</div>

<script>
function toggleCardMenu(id) {
    const menu = document.getElementById('cardMenu' + id);
    
    // Close all other menus
    document.querySelectorAll('[id^="cardMenu"]').forEach(m => {
        if (m.id !== 'cardMenu' + id) {
            m.classList.add('hidden');
        }
    });
    
    menu.classList.toggle('hidden');
}

// Close card menus when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('button[onclick*="toggleCardMenu"]') && !e.target.closest('[id^="cardMenu"]')) {
        document.querySelectorAll('[id^="cardMenu"]').forEach(menu => {
            menu.classList.add('hidden');
        });
    }
});
</script>
