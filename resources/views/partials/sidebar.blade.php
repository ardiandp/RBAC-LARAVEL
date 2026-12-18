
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

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false">

                {{-- DASHBOARD --}}
                <li class="nav-item">

                    <a href="{{ route('dashboard') }}"
                       class="nav-link active">

                        <span class="nav-icon">
                            <i class="bi bi-speedometer2"></i>
                        </span>

                        <p>Dashboard</p>

                    </a>

                </li>


                {{-- SYSTEM MANAGEMENT --}}
                <li class="nav-header">
                    SYSTEM MANAGEMENT
                </li>


                {{-- USER MANAGEMENT --}}
                <li class="nav-item">

                    <a href="#"
                       class="nav-link">

                        <i class="nav-icon bi bi-people"></i>

                        <p>
                            User Management
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">

                            <a href="#"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>

                                <p>Data User</p>

                            </a>

                        </li>

                    </ul>

                </li>


                {{-- ROLE MANAGEMENT --}}
                <li class="nav-item">

                    <a href="#"
                       class="nav-link">

                        <i class="nav-icon bi bi-shield-lock"></i>

                        <p>
                            Role & Permission
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">

                            <a href="#"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>

                                <p>Roles</p>

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="#"
                               class="nav-link">

                                <i class="nav-icon bi bi-circle"></i>

                                <p>Permissions</p>

                            </a>

                        </li>

                    </ul>

                </li>


                {{-- MENU MANAGEMENT --}}
                <li class="nav-item">

                    <a href="#"
                       class="nav-link">

                        <i class="nav-icon bi bi-list-ul"></i>

                        <p>Menu Management</p>

                    </a>

                </li>


                {{-- SYSTEM --}}
                <li class="nav-header">
                    SYSTEM
                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link">

                        <i class="nav-icon bi bi-gear"></i>

                        <p>Settings</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>
