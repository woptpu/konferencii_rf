@extends('auth.layout')

@section('title', 'Мои заявки')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cabinet-bookings.css') }}">
@endpush

@section('content')
    <header class="cabinet-heading">
        <div>
            <h1>Мои заявки</h1>
            <p>Здравствуйте, {{ $user->fio ?: $user->name }}!</p>
        </div>
        <a class="auth-submit cabinet-create" href="{{ route('bookings.create') }}">Подать заявку</a>
    </header>

    @include('auth.error-summary')

    <form class="cabinet-filters" method="GET" data-loading action="{{ route('cabinet') }}" aria-label="Фильтры заявок">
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
            <label for="sort">Сортировка</label>
            <select id="sort" name="sort">
                <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Сначала новые</option>
                <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>Сначала старые</option>
            </select>
        </div>
        <div class="auth-field">
            <label for="from">Дата подачи с</label>
            <input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div class="auth-field">
            <label for="to">Дата подачи по</label>
            <input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
        </div>
        <div class="cabinet-filter-actions">
            <button type="submit" class="auth-submit">Применить</button>
            <a href="{{ route('cabinet') }}">Сбросить</a>
        </div>
    </form>

    @if ($bookings->isEmpty())
        <p class="cabinet-empty">{{ isset($filters['status']) || isset($filters['from']) || isset($filters['to'])
            ? 'По выбранным фильтрам заявок нет.'
            : 'У вас пока нет заявок.' }}</p>
    @else
        <div class="cabinet-cards">
            @foreach ($bookings as $booking)
                <article class="booking-card">
                    <div class="booking-card-heading">
                        <h2>Заявка № {{ $booking->id }}</h2>
                        <span class="badge badge--{{ $booking->status?->badgeCode() ?? 'other' }}">
                            {{ $booking->status?->name ?? 'Статус не указан' }}
                        </span>
                    </div>
                    <dl>
                        <dt>Дата подачи</dt>
                        <dd>
                            @if ($booking->created_at)
                                <time datetime="{{ $booking->created_at->toIso8601String() }}">{{ $booking->created_at->format('d.m.Y, H:i') }}</time>
                            @else
                                —
                            @endif
                        </dd>
                        <dt>Помещение</dt>
                        <dd>{{ $booking->room ? '№ '.$booking->room->room_number.' · '.$booking->room->type : '—' }}</dd>
                        <dt>Оплата</dt>
                        <dd>{{ $booking->paymentMethod?->name ?? '—' }}</dd>
                        <dt>Комментарий</dt>
                        <dd>{{ $booking->comment ?? '—' }}</dd>
                    </dl>
                    <details class="booking-details">
                        <summary>Детали заявки</summary>
                        <dl class="details-body">
                            <dt>Заезд</dt><dd>{{ $booking->check_in }}</dd>
                            <dt>Выезд</dt><dd>{{ $booking->check_out }}</dd>
                            <dt>Гости</dt><dd>{{ $booking->guests_count }}</dd>
                        </dl>
                    </details>
                    @if ($booking->status?->name === \App\Models\Status::COMPLETED)
                        <p class="booking-review">
                            @if ($booking->review_exists)
                                Отзыв оставлен
                            @else
                                <a class="auth-submit cabinet-create" href="{{ route('reviews.create', $booking) }}">Оставить отзыв</a>
                            @endif
                        </p>
                    @endif
                </article>
            @endforeach
        </div>
    @endif

    <p class="cabinet-back"><a href="{{ route('rooms.index') }}">К списку номеров</a></p>
@endsection
