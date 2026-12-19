@extends('auth.layout')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>
    @include('auth.error-summary')

    <form method="POST" action="{{ route('register.store') }}" data-validate="register">
        @csrf

        @php
            $fields = [
                'login' => ['Логин', 'text', 'username', 'От 6 символов, латинские буквы и цифры.'],
                'fio' => ['ФИО', 'text', 'name'],
                'phone' => ['Телефон', 'tel', 'tel', 'Формат 8(XXX)XXX-XX-XX.'],
                'email' => ['Электронная почта', 'email', 'email'],
                'password' => ['Пароль', 'password', 'new-password', 'Минимум 8 символов.'],
                'password_confirmation' => ['Подтверждение пароля', 'password', 'new-password'],
            ];
        @endphp

        @foreach ($fields as $name => $field)
            <div class="auth-field">
                <label for="{{ $name }}">{{ $field[0] }}</label>
                @isset($field[3])
                    <p class="auth-hint" id="{{ $name }}-hint">{{ $field[3] }}</p>
                @endisset
                <input id="{{ $name }}" name="{{ $name }}" type="{{ $field[1] }}"
                       autocomplete="{{ $field[2] }}" required
                       @if($field[1] !== 'password') value="{{ old($name) }}" @endif
                       aria-describedby="{{ isset($field[3]) ? $name.'-hint ' : '' }}{{ $name }}-client {{ $name }}-server"
                       @error($name) aria-invalid="true" data-server-invalid @enderror>
                <p class="field-error" id="{{ $name }}-client" aria-live="polite" hidden></p>
                @error($name)
                    <p class="field-error" id="{{ $name }}-server">{{ $message }}</p>
                @else
                    <span id="{{ $name }}-server" hidden></span>
                @enderror
            </div>
        @endforeach

        <button type="submit" class="auth-submit">Зарегистрироваться</button>
    </form>

    <p class="auth-switch">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
@endsection
