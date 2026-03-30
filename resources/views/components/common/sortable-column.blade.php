@php
    $currentSort = request('sort', 'id');
    $currentDir = strtolower(request('dir', 'desc')) === 'asc' ? 'asc' : 'desc';
    $baseParams = request()->except(['page']);
    $col = $col ?? ($column ?? 'id');
    $label = $label ?? ucfirst($col);
    $dir = ($currentSort === $col) ? ($currentDir === 'asc' ? 'desc' : 'asc') : 'asc';
    $url = route(request()->route()->getName(), array_merge($baseParams, ['sort' => $col, 'dir' => $dir]));
@endphp

<a href="{{ $url }}" class="flex items-center gap-2">
    <span class="leading-none">{{ $label }}</span>
    <span class="ml-1 flex flex-col">
        <svg class="w-3 h-3 stroke-current {{ $currentSort === $col && $currentDir === 'asc' ? 'text-blue-500' : 'text-gray-300' }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 15l7-7 7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
        <svg class="w-3 h-3 stroke-current {{ $currentSort === $col && $currentDir === 'desc' ? 'text-blue-500' : 'text-gray-300' }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </span>
</a>
