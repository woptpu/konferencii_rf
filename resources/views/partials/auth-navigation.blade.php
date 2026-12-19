<nav class="auth-nav" aria-label="Учётная запись">
    @auth
        <a class="desktop-account-action" href="{{ route('cabinet') }}" @if(request()->routeIs('cabinet')) aria-current="page" @endif>Личный кабинет</a>
        @if (auth()->user()->is_admin)
            <a href="{{ route('admin.bookings.index') }}" @if(request()->routeIs('admin.*')) aria-current="page" @endif>Админ-панель</a>
        @endif
        <form class="desktop-account-action" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Выход</button>
        </form>
    @else
        <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Вход</a>
        <a href="{{ route('register') }}" @if(request()->routeIs('register')) aria-current="page" @endif>Регистрация</a>
    @endauth
</nav>
