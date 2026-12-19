<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Status;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as FilterValidator;
use Illuminate\View\View;

class AdminController extends Controller
{
    private const TRANSITIONS = ['new' => 'assigned', 'assigned' => 'completed'];

    private const FILTER_STATUSES = ['new', 'assigned', 'completed'];

    public function index(Request $request): View|RedirectResponse
    {
        $validator = $this->filterValidator($request->query());

        if ($validator->fails()) {
            return redirect()->route('admin.bookings.index')->withErrors($validator);
        }

        $filters = array_filter($validator->validated(), fn ($value) => $value !== null);
        $query = Booking::with(['user', 'room', 'status', 'paymentMethod']);

        if (isset($filters['status'])) {
            $query->whereHas('status', fn ($status) => $status
                ->where('name', Status::BOOKING_LABELS[$filters['status']]));
        }

        if (isset($filters['date'])) {
            $query->whereDate('check_in', $filters['date']);
        }

        if (isset($filters['room'])) {
            $query->where('room_id', $filters['room']);
        }

        $bookings = $query->orderByDesc('created_at')->orderByDesc('id')->get();
        $rooms = Room::orderBy('room_number')->get();
        $statuses = array_intersect_key(Status::BOOKING_LABELS, array_flip(self::FILTER_STATUSES));

        return view('admin.bookings', [
            'bookings' => $bookings,
            'rooms' => $rooms,
            'statuses' => $statuses,
            'filters' => $filters,
            'transitions' => self::TRANSITIONS,
        ]);
    }

    public function updateStatus(Request $request, int $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(array_values(self::TRANSITIONS))],
        ], [
            'status.required' => 'Выберите целевой статус.',
            'status.string' => 'Выберите целевой статус.',
            'status.in' => 'Недопустимый статус.',
        ]);
        $target = $data['status'];
        $adminId = $request->user()->id;

        DB::transaction(function () use ($booking, $target, $adminId) {
            $application = Booking::with('status')->lockForUpdate()->findOrFail($booking);
            $current = $application->status?->badgeCode();

            abort_unless((self::TRANSITIONS[$current] ?? null) === $target, 422, 'Недопустимый переход статуса.');

            $status = Status::firstOrCreate(['name' => Status::BOOKING_LABELS[$target]]);
            $updated = Booking::whereKey($booking)->where('status_id', $application->status_id)
                ->update(['status_id' => $status->id]);

            abort_unless($updated === 1, 409, 'Статус уже изменился. Обновите страницу.');

            AdminLog::create(['admin_id' => $adminId, 'action' => $target, 'booking_id' => $booking]);
        }, 3);

        $returnQuery = $request->query('filters');
        $validator = $this->filterValidator(is_array($returnQuery) ? $returnQuery : []);
        $filters = $validator->fails() ? [] : array_filter($validator->validated(), fn ($value) => $value !== null);
        if (isset($filters['status'])) {
            $filters['status'] = $target;
        }

        return redirect()->route('admin.bookings.index', $filters)
            ->with('success', 'Статус заявки № '.$booking.' изменён.')
            ->with('changed_booking_id', $booking);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'room', 'status', 'paymentMethod']);

        return view('admin.show', ['booking' => $booking, 'transitions' => self::TRANSITIONS]);
    }

    public function logs(): View
    {
        $logs = AdminLog::with('admin')->orderByDesc('id')->get();

        return view('admin.logs', compact('logs'));
    }

    private function filterValidator(array $query): FilterValidator
    {
        return Validator::make($query, [
            'status' => ['bail', 'nullable', 'string', Rule::in(self::FILTER_STATUSES)],
            'date' => ['bail', 'nullable', 'date_format:Y-m-d'],
            'room' => ['bail', 'nullable', 'integer', 'exists:rooms,id'],
        ], [
            'status.string' => 'Выберите статус из списка.',
            'status.in' => 'Выберите статус из списка.',
            'date.date_format' => 'Укажите дату начала конференции.',
            'room.integer' => 'Выберите помещение из списка.',
            'room.exists' => 'Выбранное помещение не найдено.',
        ]);
    }
}
