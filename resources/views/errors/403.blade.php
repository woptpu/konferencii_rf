@extends('auth.layout')

@section('title', '403 — Доступ запрещён')

@section('content')
    <h1>403 — Доступ запрещён</h1>
    <p>{{ $exception->getMessage() ?: 'У этой учётной записи нет доступа к странице.' }}</p>
    <p class="auth-switch"><a href="{{ route('cabinet') }}">Вернуться в личный кабинет</a></p>
@endsection
