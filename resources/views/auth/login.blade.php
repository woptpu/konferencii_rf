@extends('auth.layout')

@section('title', 'Вход')

@section('content')
    <h1>Вход в систему</h1>

    @include('auth.error-summary')

    <form method="POST" action="{{ route('login.authenticate') }}" data-validate="login">
        @csrf

        <div class="auth-field">
            <label for="login">Логин</label>
            <input id="login" name="login" type="text" autocomplete="username" required
                   value="{{ old('login') }}" aria-describedby="login-client login-server"
                   @error('login') aria-invalid="true" data-server-invalid @enderror>
            <p class="field-error" id="login-client" aria-live="polite" hidden></p>
            @error('login')
                <p class="field-error" id="login-server">{{ $message }}</p>
            @else
                <span id="login-server" hidden></span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   aria-describedby="password-client password-server"
                   @error('password') aria-invalid="true" data-server-invalid @enderror>
            <p class="field-error" id="password-client" aria-live="polite" hidden></p>
            @error('password')
                <p class="field-error" id="password-server">{{ $message }}</p>
            @else
                <span id="password-server" hidden></span>
            @enderror
        </div>

        <button type="submit" class="auth-submit">Войти</button>
    </form>

    <p class="auth-switch">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
@endsection
