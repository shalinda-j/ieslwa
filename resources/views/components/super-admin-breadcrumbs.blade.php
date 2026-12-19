@props(['items' => []])

@if(count($items) > 0)
<nav class="flex items-center space-x-2 text-sm text-slate-500 mb-4" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2" role="list">
        <li>
            <a href="{{ route('super-admin.dashboard') }}" class="hover:text-red-600 transition-colors">
                <i class="fas fa-home" aria-hidden="true"></i>
                <span class="sr-only">Dashboard</span>
            </a>
        </li>
        @foreach($items as $index => $item)
            <li class="flex items-center space-x-2">
                <i class="fas fa-chevron-right text-xs text-slate-300" aria-hidden="true"></i>
                @if($loop->last)
                    <span class="font-medium text-slate-800" aria-current="page">{{ $item['title'] }}</span>
                @else
                    <a href="{{ $item['url'] ?? '#' }}" class="hover:text-red-600 transition-colors">{{ $item['title'] }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
