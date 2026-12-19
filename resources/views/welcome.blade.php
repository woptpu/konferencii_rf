@extends('auth.layout')

@section('title', 'Конференции.РФ')
@section('panel-class', 'site-home')

@section('content')
    <section class="site-hero" aria-labelledby="home-title">
        <div class="site-hero-copy">
            <h1 id="home-title">Помещения для встреч и мероприятий</h1>
            <p>Выбери помещение и отправь заявку на нужную дату.</p>
            <a class="auth-submit site-button" href="{{ auth()->check() ? route('bookings.create') : route('register') }}">
                {{ auth()->check() ? 'Подать заявку' : 'Зарегистрироваться' }}
            </a>
        </div>
    </section>

    <section class="site-section" aria-labelledby="rooms-title">
        <h2 id="rooms-title">Варианты помещений</h2>
        <div class="site-cards">
            <article class="site-photo-card">
                <img src="{{ asset('images/pomescheniya/kabinet.png') }}" alt="Кабинет со столом и экраном" width="960" height="540">
                <div>
                    <h3>Кабинет</h3>
                    <p>Для небольших встреч и работы в группе.</p>
                </div>
            </article>
            <article class="site-photo-card">
                <img src="{{ asset('images/pomescheniya/auditoriya.png') }}" alt="Аудитория с рядами кресел и экраном" width="960" height="540">
                <div>
                    <h3>Аудитория</h3>
                    <p>Для лекций, докладов и семинаров.</p>
                </div>
            </article>
            <article class="site-photo-card">
                <img src="{{ asset('images/pomescheniya/kovorking.png') }}" alt="Коворкинг с отдельными рабочими местами" width="960" height="540">
                <div>
                    <h3>Коворкинг</h3>
                    <p>Для совместной работы и групповых занятий.</p>
                </div>
            </article>
            <article class="site-photo-card">
                <img src="{{ asset('images/pomescheniya/kinozal.png') }}" alt="Кинозал с экраном и рядами кресел" width="960" height="540">
                <div>
                    <h3>Кинозал</h3>
                    <p>Для показов и презентаций на большом экране.</p>
                </div>
            </article>
        </div>
        @auth
            <a class="site-section-link" href="{{ route('rooms.index') }}">Открыть список номеров</a>
        @endauth
    </section>

    <section class="site-contact" aria-labelledby="contact-title">
        <img src="{{ asset('images/ikony/building.png') }}" alt="" width="40" height="40">
        <div>
            <h2 id="contact-title">Контакты</h2>
            <p>По вопросам бронирования обращайся к администратору площадки.</p>
        </div>
    </section>
@endsection
