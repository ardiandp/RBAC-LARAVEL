
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Dashboard') | IRNIS RBAC
    </title>

    <link rel="stylesheet"
          href="{{ asset('theme/dist/css/adminlte.css') }}">

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="app-wrapper">

    @include('partials.navbar')

    @include('partials.sidebar')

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

    @include('partials.footer')

</div>

<script src="{{ asset('theme/dist/js/adminlte.js') }}"></script>

@stack('scripts')

</body>
</html>
