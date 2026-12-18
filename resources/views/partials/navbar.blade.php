<nav class="app-header navbar navbar-expand bg-body">

    <div class="container-fluid">

        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link"
                   data-lte-toggle="sidebar"
                   href="#"
                   role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>

            <li class="nav-item d-none d-md-block">
                <a href="{{ route('dashboard') }}"
                   class="nav-link">
                    Home
                </a>
            </li>

        </ul>

        <ul class="navbar-nav ms-auto">

            <li class="nav-item dropdown">

                <a class="nav-link"
                   data-bs-toggle="dropdown"
                   href="#">

                    {{ auth()->user()->name }}

                </a>

                <div class="dropdown-menu dropdown-menu-end">

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button type="submit"
                                class="dropdown-item">
                            Logout
                        </button>

                    </form>

                </div>

            </li>

        </ul>

    </div>

</nav>