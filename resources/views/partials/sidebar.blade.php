
<aside class="app-sidebar bg-body-secondary shadow"
       data-bs-theme="dark">

    {{-- BRAND --}}
    <div class="sidebar-brand">

        <a href="{{ route('dashboard') }}"
           class="brand-link">

            <span class="brand-text fw-bold">
                IRNIS RBAC
            </span>

        </a>

    </div>

    {{-- SIDEBAR WRAPPER --}}
    <div class="sidebar-wrapper">


<nav class="mt-2">
    <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        role="menu"
        data-accordion="false"
    >
        @forelse($menus as $menu)
            @include('partials.menu-item', ['menu' => $menu])
        @empty
            <li class="nav-item">
                <span class="nav-link text-muted">
                    <i class="nav-icon bi bi-info-circle"></i>
                    <p>Tidak ada menu tersedia</p>
                </span>
            </li>
        @endforelse
    </ul>
</nav>


    </div>

</aside>
