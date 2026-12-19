@extends('auth.layout')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cabinet-bookings.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
    <header class="admin-header">
        <div>
            <p class="admin-brand">Панель администратора</p>
            <h1>@yield('title')</h1>
            <p class="admin-account">Администратор: {{ auth()->user()->fio ?: auth()->user()->name }} ({{ auth()->user()->login }})</p>
        </div>
    </header>

    <div class="admin-workspace">
        <nav class="admin-links" aria-label="Разделы панели">
            <a href="{{ route('admin.bookings.index') }}" @if(request()->routeIs('admin.bookings.*')) aria-current="page" @endif>Заявки</a>
            <a href="{{ route('admin.logs') }}" @if(request()->routeIs('admin.logs')) aria-current="page" @endif>Журнал действий</a>
        </nav>
        <div class="admin-content">
            @include('auth.error-summary')
            @yield('admin-content')
        </div>
    </div>
@endsection
