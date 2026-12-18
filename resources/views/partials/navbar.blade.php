
<nav class="app-header navbar navbar-expand bg-body">

    <div class="container-fluid">

        {{-- LEFT NAVBAR --}}
        <ul class="navbar-nav align-items-center">

            {{-- BURGER MENU --}}
            <li class="nav-item">

                <button type="button"
                        class="nav-link border-0 bg-transparent"
                        data-lte-toggle="sidebar"
                        aria-label="Toggle Sidebar"
                        title="Toggle Sidebar">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="24"
                         height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round">

                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>

                    </svg>

                </button>

            </li>

            <li class="nav-item d-none d-md-block">
                <a href="{{ route('dashboard') }}"
                   class="nav-link">
                    Home
                </a>
            </li>

        </ul>


        {{-- RIGHT NAVBAR --}}
        <ul class="navbar-nav ms-auto align-items-center">

            {{-- THEME SWITCHER --}}
            <li class="nav-item me-2">

                <button type="button"
                        id="themeToggle"
                        class="btn btn-outline-secondary btn-sm"
                        title="Change Theme"
                        aria-label="Change Theme">

                    <span id="themeIcon">☀</span>

                    <span class="d-none d-md-inline ms-1"
                          id="themeLabel">
                        Light Mode
                    </span>

                </button>

            </li>


            {{-- USER INFORMATION --}}
            <li class="nav-item d-none d-md-block">

                <span class="nav-link">
                    {{ auth()->user()->name }}
                </span>

            </li>


            {{-- LOGOUT BUTTON --}}
            <li class="nav-item">

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="btn btn-danger btn-sm">

                        <span>Logout</span>

                    </button>

                </form>

            </li>

        </ul>

    </div>

</nav>
