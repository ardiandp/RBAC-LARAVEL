
@php
    $hasChildren = $menu->children->isNotEmpty();

    $isActive = false;

    if ($menu->route_name && \Illuminate\Support\Facades\Route::has($menu->route_name)) {
        $isActive = request()->routeIs($menu->route_name);
    }
@endphp

<li class="nav-item {{ $hasChildren ? 'has-treeview' : '' }} {{ $isActive ? 'menu-open' : '' }}">

    <a href="{{ $hasChildren ? '#' : (
        $menu->route_name && \Illuminate\Support\Facades\Route::has($menu->route_name)
            ? route($menu->route_name)
            : ($menu->url ? url($menu->url) : '#')
    ) }}"
       class="nav-link {{ $isActive ? 'active' : '' }}">

        <i class="nav-icon {{ $menu->icon ?: 'bi bi-circle' }}"></i>

        <p>
            {{ $menu->name }}

            @if($hasChildren)
                <i class="nav-arrow bi bi-chevron-right"></i>
            @endif
        </p>
    </a>

    @if($hasChildren)
        <ul class="nav nav-treeview">
            @foreach($menu->children as $child)
                @include('partials.menu-item', ['menu' => $child])
            @endforeach
        </ul>
    @endif

</li>
