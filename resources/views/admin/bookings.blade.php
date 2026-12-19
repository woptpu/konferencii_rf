@extends('admin.layout')

@section('title', 'Все заявки')

@section('admin-content')
    <form class="admin-filters" method="GET" data-loading action="{{ route('admin.bookings.index') }}" aria-label="Фильтры заявок">
        <div class="auth-field">
            <label for="status">Статус</label>
            <select id="status" name="status">
                <option value="">Все статусы</option>
                @foreach ($statuses as $code => $name)
                    <option value="{{ $code }}" @selected(($filters['status'] ?? '') === $code)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="auth-field">
            <label for="date">Дата начала конференции</label>
            <input id="date" name="date" type="date" value="{{ $filters['date'] ?? '' }}">
        </div>
        <div class="auth-field">
            <label for="room">Помещение</label>
            <select id="room" name="room">
                <option value="">Все помещения</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(($filters['room'] ?? null) == $room->id)>
                        № {{ $room->room_number }} · {{ $room->type }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="auth-submit admin-submit">Применить</button>
            @if ($filters)
                <a href="{{ route('admin.bookings.index') }}">Сбросить</a>
            @endif
        </div>
    </form>

    @if ($bookings->isEmpty())
        <p class="admin-empty">{{ $filters ? 'По выбранным фильтрам заявок нет.' : 'Заявок пока нет.' }}</p>
    @else
        <p class="admin-count">Найдено заявок: {{ $bookings->count() }}</p>
        <div class="admin-cards">
            @foreach ($bookings as $booking)
                <article class="admin-card">
                    <header class="admin-card-heading">
                        <h2>Заявка № {{ $booking->id }}</h2>
                        <span class="badge badge--{{ $booking->status?->badgeCode() ?? 'other' }} @if(session('changed_booking_id') === $booking->id) badge--changed @endif">
                            {{ $booking->status?->name ?? 'Статус не указан' }}
                        </span>
                    </header>
                    @if ($booking->room)
                        @include('partials.room-image', ['room' => $booking->room])
                    @endif
                    <dl>
                        <dt>Пользователь</dt>
                        <dd>{{ $booking->user?->fio ?: ($booking->user?->name ?? '—') }}</dd>
                        <dt>Помещение</dt>
                        <dd>{{ $booking->room ? '№ '.$booking->room->room_number.' · '.$booking->room->type : '—' }}</dd>
                        <dt>Начало конференции</dt>
                        <dd><time datetime="{{ $booking->check_in }}">{{ \Illuminate\Support\Carbon::parse($booking->check_in)->format('d.m.Y') }}</time></dd>
                        <dt>Оплата</dt>
                        <dd>{{ $booking->paymentMethod?->name ?? '—' }}</dd>
                        <dt>Комментарий</dt>
                        <dd>{{ $booking->comment ?? '—' }}</dd>
                    </dl>
                    <footer class="admin-card-actions">
                        <a href="{{ route('admin.bookings.show', $booking) }}">Подробнее</a>
                        @include('admin.status-form')
                    </footer>
                </article>
            @endforeach
        </div>
    @endif
@endsection
