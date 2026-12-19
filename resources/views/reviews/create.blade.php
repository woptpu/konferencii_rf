@extends('auth.layout')

@section('title', 'Отзыв о мероприятии')

@section('content')
    <h1>Отзыв о мероприятии</h1>
    <p>Заявка № {{ $booking->id }} · Помещение № {{ $booking->room->room_number }}</p>

    @include('auth.error-summary')

    <form method="POST" action="{{ route('reviews.store', $booking) }}">
        @csrf

        <div class="auth-field">
            <label for="rating">Оценка</label>
            <select id="rating" name="rating" required
                    @error('rating') aria-invalid="true" aria-describedby="rating-error" @enderror>
                <option value="">Выберите оценку</option>
                @foreach (range(5, 1) as $rating)
                    <option value="{{ $rating }}" @selected(old('rating') == $rating)>{{ $rating }} из 5</option>
                @endforeach
            </select>
            @error('rating')
                <p class="field-error" id="rating-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-field">
            <label for="text">Текст отзыва</label>
            <p class="auth-hint" id="text-hint">От 10 до 500 символов.</p>
            <textarea id="text" name="text" rows="5" required minlength="10" maxlength="500"
                      aria-describedby="text-hint text-client-error @error('text') text-error @enderror"
                      @error('text') aria-invalid="true" @enderror>{{ is_string(old('text')) ? old('text') : '' }}</textarea>
            <p class="field-error" id="text-client-error" aria-live="polite" hidden>
                Отзыв должен содержать не менее 10 символов.
            </p>
            @error('text')
                <p class="field-error" id="text-error">{{ $message }}</p>
            @enderror
        </div>

        <button class="auth-submit" type="submit">Отправить отзыв</button>
    </form>

    <p class="auth-switch"><a href="{{ route('cabinet') }}">Вернуться к заявкам</a></p>
@endsection
