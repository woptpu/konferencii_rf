<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function cabinet(Request $request): View|RedirectResponse
    {
        $statuses = Status::BOOKING_LABELS;
        $validator = Validator::make($request->query(), [
            'status' => ['nullable', Rule::in(array_keys($statuses))],
            'sort' => ['nullable', Rule::in(['newest', 'oldest'])],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when($request->filled('from'), 'after_or_equal:from'),
            ],
        ], [
            'status.in' => 'Выберите статус из списка.',
            'sort.in' => 'Выберите порядок сортировки из списка.',
            'from.date_format' => 'Укажите корректную начальную дату.',
            'to.date_format' => 'Укажите корректную конечную дату.',
            'to.after_or_equal' => 'Конечная дата должна быть не раньше начальной.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('cabinet')->withErrors($validator);
        }

        $filters = $validator->validated();
        $user = $request->user();
        $query = $user->bookings()->with(['status', 'room', 'paymentMethod'])->withExists('review');

        if (isset($filters['status'])) {
            $query->whereHas('status', fn ($status) => $status
                ->where('name', $statuses[$filters['status']]));
        }

        if (isset($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (isset($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $direction = ($filters['sort'] ?? 'newest') === 'oldest' ? 'asc' : 'desc';
        $bookings = $query->orderBy('created_at', $direction)->orderBy('id', $direction)->get();

        return view('cabinet.bookings', compact('user', 'bookings', 'statuses', 'filters'));
    }
}
