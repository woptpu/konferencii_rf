<header class="auth-header">
    <div class="site-header">
        <a class="site-brand" aria-label="Конференции.РФ — главная" href="{{ route('home') }}">
            <picture>
                <source media="(max-width: 480px)" srcset="{{ asset('images/logo_square.png') }}">
                <img src="{{ asset('images/logo.png') }}" width="180" height="48" alt="">
            </picture>
            <span class="site-brand-name">@yield('title')</span>
        </a>
        @include('partials.auth-navigation')
    </div>
</header>
