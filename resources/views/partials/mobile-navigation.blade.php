<nav class="mobile-navigation" aria-label="Основные разделы">
    <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
        <img src="{{ asset('images/ikony/home.png') }}" width="22" height="22" alt="">
        Главная
    </a>
    <a href="{{ route('cabinet') }}" @if(request()->routeIs('cabinet') && request('status') !== 'completed') aria-current="page" @endif>
        <img src="{{ asset('images/ikony/calendar.png') }}" width="22" height="22" alt="">
        Заявки
    </a>
    <a href="{{ route('cabinet', ['status' => 'completed']) }}" @if(request()->routeIs('reviews.*') || (request()->routeIs('cabinet') && request('status') === 'completed')) aria-current="page" @endif>
        <img src="{{ asset('images/ikony/status.png') }}" width="22" height="22" alt="">
        Отзывы
    </a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">
            <img src="{{ asset('images/ikony/exit.png') }}" width="22" height="22" alt="">
            Выход
        </button>
    </form>
</nav>
