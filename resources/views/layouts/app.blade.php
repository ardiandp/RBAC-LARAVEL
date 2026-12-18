
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Dashboard') | IRNIS RBAC
    </title>

    {{-- APPLY SAVED THEME BEFORE PAGE RENDER --}}
    <script>
        (function () {
            const theme = localStorage.getItem('irnis-theme') || 'light';

            document.documentElement.setAttribute(
                'data-bs-theme',
                theme
            );
        })();
    </script>

    {{-- ADMINLTE CSS --}}
    <link rel="stylesheet"
          href="{{ asset('theme/dist/css/adminlte.css') }}">

    @stack('styles')

</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="app-wrapper">

    {{-- NAVBAR --}}
    @include('partials.navbar')

    {{-- SIDEBAR --}}
    @include('partials.sidebar')

    {{-- MAIN CONTENT --}}
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">

                        <h3 class="mb-0">
                            @yield('page-title', 'Dashboard')
                        </h3>

                    </div>

                    <div class="col-sm-6">

                        <ol class="breadcrumb float-sm-end">

                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">
                                    Home
                                </a>
                            </li>

                            <li class="breadcrumb-item active">
                                @yield('breadcrumb', 'Dashboard')
                            </li>

                        </ol>

                    </div>

                </div>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid">

                @yield('content')

            </div>

        </div>

    </main>

    {{-- FOOTER --}}
    @include('partials.footer')

</div>


{{-- ADMINLTE JS --}}
<script src="{{ asset('theme/dist/js/adminlte.js') }}"></script>


{{-- THEME SWITCHER --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const themeLabel = document.getElementById('themeLabel');

    function applyTheme(theme) {

        document.documentElement.setAttribute(
            'data-bs-theme',
            theme
        );

        localStorage.setItem('irnis-theme', theme);

        if (theme === 'dark') {

            themeIcon.textContent = '☾';
            themeLabel.textContent = 'Dark Mode';

        } else {

            themeIcon.textContent = '☀';
            themeLabel.textContent = 'Light Mode';

        }

    }

    // Load saved theme
    const savedTheme = localStorage.getItem('irnis-theme') || 'light';

    applyTheme(savedTheme);

    // Toggle theme
    themeToggle.addEventListener('click', function () {

        const currentTheme = document.documentElement
            .getAttribute('data-bs-theme');

        const newTheme = currentTheme === 'dark'
            ? 'light'
            : 'dark';

        applyTheme(newTheme);

    });

});

</script>

@stack('scripts')

</body>
</html>
