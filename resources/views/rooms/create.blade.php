@extends('auth.layout')

@section('title', 'Добавить номер')

@section('content')
    <h1>Добавить номер гостиницы</h1>
    @include('auth.error-summary')
    <form action="{{ route('rooms.store') }}" method="POST">
        @csrf
        <div class="auth-field">
            <label for="room_number">Номер комнаты</label>
            <input id="room_number" type="text" name="room_number" value="{{ old('room_number') }}" required>
        </div>
        <div class="auth-field">
            <label for="type">Тип номера</label>
            <input id="type" type="text" name="type" value="{{ old('type') }}" required>
        </div>
        <div class="auth-field">
            <label for="description">Описание</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>
        <div class="auth-field">
            <label for="capacity">Вместимость</label>
            <input id="capacity" type="number" name="capacity" min="1" value="{{ old('capacity', 2) }}" required>
        </div>
        <div class="auth-field">
            <label for="price_per_night">Цена за ночь</label>
            <input id="price_per_night" type="number" name="price_per_night" min="0" step="0.01"
                   value="{{ old('price_per_night') }}" required>
        </div>
        <div class="auth-field">
            <label for="is_available">Доступность</label>
            <select id="is_available" name="is_available" required>
                <option value="1" @selected(old('is_available', '1') === '1')>Доступен</option>
                <option value="0" @selected(old('is_available') === '0')>Недоступен</option>
            </select>
        </div>
        <button class="auth-submit" type="submit">Сохранить номер</button>
    </form>
    <p class="auth-switch"><a href="{{ route('rooms.index') }}">Назад к списку номеров</a></p>
@endsection
