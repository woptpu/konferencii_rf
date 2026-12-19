@php($next = $transitions[$booking->status?->badgeCode()] ?? null)
@if ($next !== null)
    <form method="POST" action="{{ route('admin.bookings.status', ['booking' => $booking, 'filters' => $filters ?? []]) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="{{ $next }}">
        <button type="submit" class="auth-submit admin-submit">
            {{ $next === 'assigned' ? 'Назначить мероприятие' : 'Завершено' }}
        </button>
    </form>
@endif
