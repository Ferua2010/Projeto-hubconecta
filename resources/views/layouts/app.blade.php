<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HubConecta') — HubConecta Coworking</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @auth @include('partials.navbar') @endauth
    <main class="container">
        @include('partials.alerts')
        @yield('content')
    </main>
</body>
</html>
