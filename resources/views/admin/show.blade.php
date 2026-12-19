@extends('admin.layout')

@section('title', 'Заявка № '.$booking->id)

@section('admin-content')
    <dl class="admin-detail">
        <dt>Пользователь</dt><dd>{{ $booking->user?->fio ?: ($booking->user?->name ?? '—') }}</dd>
        <dt>Дата подачи</dt><dd>{{ $booking->created_at?->format('d.m.Y, H:i') ?? '—' }}</dd>
        <dt>Помещение</dt><dd>{{ $booking->room?->room_number ?? '—' }}</dd>
        <dt>Период</dt><dd>{{ $booking->check_in }} — {{ $booking->check_out }}</dd>
        <dt>Оплата</dt><dd>{{ $booking->paymentMethod?->name ?? '—' }}</dd>
        <dt>Комментарий</dt><dd>{{ $booking->comment ?? '—' }}</dd>
        <dt>Статус</dt>
        <dd><span class="badge badge--{{ $booking->status?->badgeCode() ?? 'other' }}">{{ $booking->status?->name ?? '—' }}</span></dd>
        @if (isset($transitions[$booking->status?->badgeCode()]))
            <dt>Действие</dt><dd>@include('admin.status-form')</dd>
        @endif
    </dl>
    <p><a href="{{ route('admin.bookings.index') }}">К списку заявок</a></p>
@endsection
