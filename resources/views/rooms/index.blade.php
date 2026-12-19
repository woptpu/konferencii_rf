@extends('auth.layout')

@section('title', 'Помещения для бронирования')
@section('panel-class', 'site-catalog')

@section('content')
    <header class="site-catalog-header">
        <h1>Помещения для бронирования</h1>
        <a href="{{ route('rooms.create') }}">Добавить номер</a>
    </header>
    <div class="site-cards">
        @forelse ($rooms as $room)
            <article class="site-photo-card">
                @include('partials.room-image', ['room' => $room])
                <div>
                    <h2>№ {{ $room->room_number }} · {{ $room->type }}</h2>
                    <p>{{ $room->capacity }} чел. · {{ number_format((float) $room->price_per_night, 2, ',', ' ') }} ₽ за ночь</p>
                    <p>{{ $room->is_available ? 'Свободен' : 'Занят' }}</p>
                </div>
            </article>
        @empty
            <p>Номеров пока нет.</p>
        @endforelse
    </div>
@endsection
