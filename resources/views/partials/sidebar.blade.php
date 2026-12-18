<aside class="app-sidebar bg-body-secondary shadow"
       data-bs-theme="dark">

    <div class="sidebar-brand">

        <a href="{{ route('dashboard') }}"
           class="brand-link">

            <span class="brand-text fw-light">
                IRNIS RBAC
            </span>

        </a>

    </div>

    <div class="sidebar-wrapper">

        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="menu"
                data-accordion="false">

                <li class="nav-item">

                    <a href="{{ route('dashboard') }}"
                       class="nav-link active">

                        <i class="nav-icon bi bi-speedometer"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                <li class="nav-header">
                    SYSTEM MANAGEMENT
                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link">

                        <i class="nav-icon bi bi-people"></i>

                        <p>
                            User Management
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link">

                        <i class="nav-icon bi bi-shield-lock"></i>

                        <p>
                            Role & Permission
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="#"
                       class="nav-link">

                        <i class="nav-icon bi bi-list-ul"></i>

                        <p>Menu Management</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>