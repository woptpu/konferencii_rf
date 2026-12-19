@extends('auth.layout')

@section('title', 'Заявка на бронирование')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
@endpush

@section('content')
    <h1>Заявка на бронирование</h1>

    @include('auth.error-summary')

    @if ($rooms->isEmpty())
        <p>Сейчас нет доступных номеров для бронирования.</p>
    @else
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            <div class="auth-field">
                <label for="room_id">Помещение</label>
                <select id="room_id" name="room_id" required
                        @error('room_id') aria-invalid="true" aria-describedby="room-error" @enderror>
                    <option value="">Выберите помещение</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                            № {{ $room->room_number }} · {{ $room->type }} · {{ $room->price_per_night }} ₽ за ночь
                        </option>
                    @endforeach
                </select>
                @error('room_id')
                    <p class="field-error" id="room-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="check_in">Дата начала конференции</label>
                <input id="check_in" type="date" name="check_in" value="{{ old('check_in') }}"
                       min="{{ today()->toDateString() }}" required
                       @error('check_in') aria-invalid="true" aria-describedby="check-in-error" @enderror>
                @error('check_in')
                    <p class="field-error" id="check-in-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="check_out">Дата выезда</label>
                <input id="check_out" type="date" name="check_out" value="{{ old('check_out') }}" required
                       aria-describedby="check-out-client-error @error('check_out') check-out-error @enderror"
                       @error('check_out') aria-invalid="true" @enderror>
                <p class="field-error" id="check-out-client-error" aria-live="polite" hidden>
                    Дата выезда должна быть позже даты заезда.
                </p>
                @error('check_out')
                    <p class="field-error" id="check-out-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="guests_count">Количество гостей</label>
                <input id="guests_count" type="number" name="guests_count" min="1"
                       value="{{ old('guests_count', 1) }}" required
                       @error('guests_count') aria-invalid="true" aria-describedby="guests-error" @enderror>
                @error('guests_count')
                    <p class="field-error" id="guests-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="payment">Способ оплаты</label>
                <select id="payment" name="payment" required
                        @error('payment') aria-invalid="true" aria-describedby="payment-error" @enderror>
                    <option value="">Выберите способ оплаты</option>
                    @foreach ($paymentMethods as $method)
                        <option value="{{ $method->code }}" @selected(old('payment') === $method->code)>
                            {{ $method->name }}
                        </option>
                    @endforeach
                </select>
                @error('payment')
                    <p class="field-error" id="payment-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="comment">Комментарий (необязательно)</label>
                <p class="auth-hint" id="comment-hint">Не более 500 символов.</p>
                <textarea id="comment" name="comment" rows="3"
                          aria-describedby="comment-hint @error('comment') comment-error @enderror"
                          @error('comment') aria-invalid="true" @enderror>{{ old('comment') }}</textarea>
                @error('comment')
                    <p class="field-error" id="comment-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="auth-submit booking-submit">Отправить заявку</button>
        </form>
    @endif

    <p class="auth-switch"><a href="{{ route('cabinet') }}">Вернуться в личный кабинет</a></p>
@endsection
