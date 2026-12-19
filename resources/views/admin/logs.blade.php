@extends('admin.layout')

@section('title', 'Журнал действий')

@section('admin-content')
    @if ($logs->isEmpty())
        <p>Записей пока нет.</p>
    @else
        <div class="admin-table" tabindex="0" role="region" aria-label="Таблица журнала">
            <table>
                <thead>
                    <tr>
                        <th scope="col">№ записи</th>
                        <th scope="col">Администратор (admin_id)</th>
                        <th scope="col">Заявка (booking_id)</th>
                        <th scope="col">Действие (action)</th>
                        <th scope="col">Дата и время (created_at)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td data-label="№ записи">{{ $log->id }}</td>
                            <td data-label="Администратор">{{ $log->admin_id }} · {{ $log->admin?->login ?? '—' }}</td>
                            <td data-label="Заявка"><a href="{{ route('admin.bookings.show', $log->booking_id) }}">№ {{ $log->booking_id }}</a></td>
                            <td data-label="Действие">{{ \App\Models\Status::BOOKING_LABELS[$log->action] ?? $log->action }} ({{ $log->action }})</td>
                            <td data-label="Дата и время">{{ $log->created_at?->format('d.m.Y, H:i:s') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
