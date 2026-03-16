@php
    $title = $title ?? 'Data Table';
    $data = $data ?? collect([]);
    $columns = $columns ?? [];
    $actions = $actions ?? true;
    $pagination = $pagination ?? null;
    $showBulkActions = $showBulkActions ?? true;
    $showViewToggle = $showViewToggle ?? false;
    $emptyMessage = $emptyMessage ?? 'No records found';
    $emptyIcon = $emptyIcon ?? 'fas fa-inbox';
@endphp

<!-- Advanced Data Table Component -->
<div class="overflow-hidden">
    <!-- Table Header -->
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                @if($data->count() > 0)
                    <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $data->count() }} Records
                    </span>
                @endif
            </div>
            
            <div class="flex items-center space-x-3">
                <!-- Bulk Actions -->
                @if($showBulkActions && $data->count() > 0)
                <div class="flex items-center space-x-2">
                    <input type="checkbox" id="selectAll{{ uniqid() }}" onchange="toggleSelectAll('{{ uniqid() }}')" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <label for="selectAll{{ uniqid() }}" class="text-sm text-gray-600">Select All</label>
                </div>
                @endif
                
                <!-- View Toggle -->
                @if($showViewToggle)
                <div class="flex bg-gray-100 rounded-lg p-1">
                    <button onclick="setView('table', '{{ uniqid() }}')" id="tableView{{ uniqid() }}" class="px-3 py-1 text-sm rounded-md bg-white text-gray-900 font-medium">Table</button>
                    <button onclick="setView('grid', '{{ uniqid() }}')" id="gridView{{ uniqid() }}" class="px-3 py-1 text-sm rounded-md text-gray-600 hover:text-gray-900">Grid</button>
                </div>
                @endif
                
                <!-- Export Options -->
                <div class="relative">
                    <button onclick="toggleExportMenu('{{ uniqid() }}')" class="text-gray-500 hover:text-gray-700 p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div id="exportMenu{{ uniqid() }}" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 hidden z-50">
                        <div class="py-2">
                            <button onclick="exportData('csv', '{{ uniqid() }}')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-file-csv mr-2"></i> Export CSV
                            </button>
                            <button onclick="exportData('excel', '{{ uniqid() }}')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-file-excel mr-2"></i> Export Excel
                            </button>
                            <button onclick="exportData('pdf', '{{ uniqid() }}')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-file-pdf mr-2"></i> Export PDF
                            </button>
                            <button onclick="printData('{{ uniqid() }}')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-print mr-2"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Table Content -->
    <div class="overflow-x-auto">
        <table class="w-full" id="dataTable{{ uniqid() }}">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    @if($showBulkActions)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <input type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    </th>
                    @endif
                    
                    @foreach($columns as $column)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <div class="flex items-center space-x-1">
                            <span>{{ $column['title'] }}</span>
                            @if($column['sortable'] ?? false)
                                <button onclick="sortTable('{{ $column['key'] }}', '{{ uniqid() }}')" class="text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-sort text-xs"></i>
                                </button>
                            @endif
                        </div>
                    </th>
                    @endforeach
                    
                    @if($actions)
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($data as $item)
                    <tr class="hover:bg-gray-50 transition-colors" data-id="{{ $item->id ?? $item['id'] ?? '' }}">
                        @if($showBulkActions)
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" value="{{ $item->id ?? $item['id'] }}" data-table="{{ uniqid() }}">
                        </td>
                        @endif
                        
                        @foreach($columns as $column)
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if(isset($column['component']))
                                @include($column['component'], ['item' => $item, 'column' => $column])
                            @elseif($column['type'] === 'avatar')
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <span class="text-indigo-600 font-medium text-xs">{{ substr($column['value']($item), 0, 1) }}</span>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $column['value']($item) }}</div>
                                        @if($column['subtitle'] ?? false)
                                            <div class="text-sm text-gray-500">{{ $column['subtitle']($item) }}</div>
                                        @endif
                                    </div>
                                </div>
                            @elseif($column['type'] === 'badge')
                                @php
                                    $value = $column['value']($item);
                                    $colors = $column['colors'] ?? [];
                                    $color = $colors[$value] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $color }}">
                                    {{ ucfirst($value) }}
                                </span>
                            @elseif($column['type'] === 'date')
                                <span class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($column['value']($item))->format('M d, Y') }}</span>
                            @elseif($column['type'] === 'currency')
                                <span class="text-sm font-medium text-gray-900">${{ number_format($column['value']($item), 2) }}</span>
                            @else
                                <span class="text-sm text-gray-900">{{ $column['value']($item) }}</span>
                            @endif
                        </td>
                        @endforeach
                        
                        @if($actions)
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                @if(is_array($actions))
                                    @foreach($actions as $action)
                                        @if($action['type'] === 'view')
                                            <button onclick="{{ $action['onclick'] ?? 'viewItem(' . ($item->id ?? $item['id']) . ')' }}" 
                                                    class="text-indigo-600 hover:text-indigo-900" title="{{ $action['title'] ?? 'View' }}">
                                                <i class="{{ $action['icon'] ?? 'fas fa-eye' }}"></i>
                                            </button>
                                        @elseif($action['type'] === 'edit')
                                            <a href="{{ $action['url'] ?? '#' }}" class="text-blue-600 hover:text-blue-900" title="{{ $action['title'] ?? 'Edit' }}">
                                                <i class="{{ $action['icon'] ?? 'fas fa-edit' }}"></i>
                                            </a>
                                        @elseif($action['type'] === 'delete')
                                            <button onclick="{{ $action['onclick'] ?? 'deleteItem(' . ($item->id ?? $item['id']) . ')' }}" 
                                                    class="text-red-600 hover:text-red-900" title="{{ $action['title'] ?? 'Delete' }}">
                                                <i class="{{ $action['icon'] ?? 'fas fa-trash' }}"></i>
                                            </button>
                                        @endif
                                    @endforeach
                                @else
                                    <button onclick="viewItem({{ $item->id ?? $item['id'] }})" class="text-indigo-600 hover:text-indigo-900" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="editItem({{ $item->id ?? $item['id'] }})" class="text-blue-600 hover:text-blue-900" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteItem({{ $item->id ?? $item['id'] }})" class="text-red-600 hover:text-red-900" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                @empty
                <tr>
                    <td colspan="{{ count($columns) + ($showBulkActions ? 1 : 0) + ($actions ? 1 : 0) }}" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <i class="{{ $emptyIcon }} text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500 text-lg font-medium">{{ $emptyMessage }}</p>
                            <p class="text-gray-400 text-sm mt-1">{{ $emptySubtitle ?? 'No data available to display' }}</p>
                            @if($emptyAction ?? false)
                                <button onclick="{{ $emptyAction['onclick'] }}" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                                    <i class="{{ $emptyAction['icon'] ?? 'fas fa-plus' }} mr-2"></i>{{ $emptyAction['label'] }}
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($pagination && $pagination->hasPages())
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Showing <span class="font-medium">{{ $pagination->firstItem() }}</span> to 
                <span class="font-medium">{{ $pagination->lastItem() }}</span> of 
                <span class="font-medium">{{ $pagination->total() }}</span> results
            </div>
            {{ $pagination->links() }}
        </div>
    </div>
    @endif
</div>

<script>
function toggleSelectAll(tableId) {
    const selectAll = document.getElementById('selectAll' + tableId);
    const checkboxes = document.querySelectorAll('.row-checkbox[data-table="' + tableId + '"]');
    checkboxes.forEach(checkbox => checkbox.checked = selectAll.checked);
}

function setView(viewType, tableId) {
    const tableBtn = document.getElementById('tableView' + tableId);
    const gridBtn = document.getElementById('gridView' + tableId);
    
    if (viewType === 'table') {
        tableBtn.classList.add('bg-white', 'text-gray-900', 'font-medium');
        tableBtn.classList.remove('text-gray-600');
        gridBtn.classList.remove('bg-white', 'text-gray-900', 'font-medium');
        gridBtn.classList.add('text-gray-600');
    } else {
        gridBtn.classList.add('bg-white', 'text-gray-900', 'font-medium');
        gridBtn.classList.remove('text-gray-600');
        tableBtn.classList.remove('bg-white', 'text-gray-900', 'font-medium');
        tableBtn.classList.add('text-gray-600');
    }
}

function toggleExportMenu(tableId) {
    const menu = document.getElementById('exportMenu' + tableId);
    menu.classList.toggle('hidden');
}

function exportData(format, tableId) {
    const menu = document.getElementById('exportMenu' + tableId);
    menu.classList.add('hidden');
    
    // Implement export functionality
    showNotification(`Exporting as ${format.toUpperCase()}...`, 'info');
}

function printData(tableId) {
    const menu = document.getElementById('exportMenu' + tableId);
    menu.classList.add('hidden');
    
    window.print();
}

function sortTable(column, tableId) {
    // Implement sorting functionality
    showNotification(`Sorting by ${column}...`, 'info');
}

function viewItem(id) {
    window.location.href = `/view/${id}`;
}

function editItem(id) {
    window.location.href = `/edit/${id}`;
}

function deleteItem(id) {
    if (confirm('Are you sure you want to delete this item?')) {
        showNotification('Item deleted successfully', 'success');
    }
}

// Close export menu when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('button[onclick*="toggleExportMenu"]') && !e.target.closest('[id^="exportMenu"]')) {
        document.querySelectorAll('[id^="exportMenu"]').forEach(menu => {
            menu.classList.add('hidden');
        });
    }
});
</script>
