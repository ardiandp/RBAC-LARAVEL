<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Login') | IRNIS RBAC</title>

    <link rel="stylesheet"
          href="{{ asset('theme/dist/css/adminlte.css') }}">

</head>

<body class="login-page bg-body-secondary">

    @yield('content')

    <script src="{{ asset('theme/dist/js/adminlte.js') }}"></script>

</body>
</html>