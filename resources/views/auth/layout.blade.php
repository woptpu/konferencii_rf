<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/adaptive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/interaction.css') }}">
    <script src="{{ asset('js/validation.js') }}" defer></script>
    <script src="{{ asset('js/interaction.js') }}" defer></script>
</head>
<body class="auth-page @auth auth-page--signed-in @endauth">
    <div class="site-content">
        @include('partials.site-header')
        @include('partials.notifications')

        <main class="auth-panel @yield('panel-class')">
            @yield('content')
        </main>
    </div>
    @auth
        @include('partials.mobile-navigation')
    @endauth
</body>
</html>
