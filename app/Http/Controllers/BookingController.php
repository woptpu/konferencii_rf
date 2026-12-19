<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\Room;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    // Показать все бронирования
    public function index()
    {
        $bookings = Booking::with(['user', 'room', 'status'])
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create(): View
    {
        $rooms = Room::where('is_available', true)->orderBy('room_number')->get();

        $paymentMethods = PaymentMethod::whereIn('code', ['cash', 'sbp'])->orderBy('code')->get();

        return view('booking.create', compact('rooms', 'paymentMethods'));
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $paymentCode = $data['payment'];
        unset($data['payment']);

        DB::transaction(function () use ($request, $data, $paymentCode) {
            $room = Room::lockForUpdate()->find($data['room_id']);
            if ($room === null || !$room->is_available) {
                throw ValidationException::withMessages([
                    'room_id' => 'Этот номер недоступен.',
                ]);
            }

            if ($data['guests_count'] > $room->capacity) {
                throw ValidationException::withMessages([
                    'guests_count' => 'Количество гостей превышает вместимость номера.',
                ]);
            }

            $conflict = $room->bookings()
                ->where('check_in', '<', $data['check_out'])
                ->where('check_out', '>', $data['check_in'])
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'room_id' => 'Этот номер уже забронирован на выбранные даты.',
                ]);
            }

            $nights = Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));
            $totalPrice = round($nights * $room->price_per_night, 2);
            if ($totalPrice > 99999999.99) {
                throw ValidationException::withMessages([
                    'check_out' => 'Стоимость за этот период слишком велика. Сократите срок проживания.',
                ]);
            }

            $paymentMethod = PaymentMethod::where('code', $paymentCode)->first();
            if ($paymentMethod === null) {
                throw ValidationException::withMessages([
                    'payment' => 'Выберите доступный способ оплаты.',
                ]);
            }

            $status = Status::firstOrCreate(['name' => 'Новая']);
            $request->user()->bookings()->create($data + [
                'status_id' => $status->id,
                'payment_method_id' => $paymentMethod->id,
                'total_price' => $totalPrice,
            ]);
        }, 3);

        return redirect()->route('cabinet')
            ->with('success', 'Заявка отправлена на рассмотрение администратору.');
    }

    // Показать бронирование
    public function show(Booking $booking)
    {
        $booking->load(['user', 'room', 'status']);

        return view('bookings.show', compact('booking'));
    }

    // Форма редактирования
    public function edit(Booking $booking)
    {
        $rooms = Room::all();
        $statuses = Status::all();

        return view('bookings.edit', compact(
            'booking',
            'rooms',
            'statuses'
        ));
    }

    // Обновить бронирование
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'status_id' => 'required|exists:statuses,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests_count' => 'required|integer|min:1',
            'comment' => 'nullable|string|max:1000',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // Проверка доступности номера
        if (!$room->is_available && $booking->room_id != $room->id) {
            return back()->withErrors([
                'room_id' => 'Этот номер недоступен.'
            ])->withInput();
        }

        // Проверка вместимости
        if ($validated['guests_count'] > $room->capacity) {
            return back()->withErrors([
                'guests_count' => 'Количество гостей превышает вместимость номера.'
            ])->withInput();
        }

        // Проверка пересечения дат, исключая текущее бронирование
        $conflict = Booking::where('room_id', $room->id)
            ->where('id', '!=', $booking->id)
            ->where('check_in', '<', $validated['check_out'])
            ->where('check_out', '>', $validated['check_in'])
            ->exists();

        if ($conflict) {
            return back()->withErrors([
                'room_id' => 'Этот номер уже забронирован на выбранные даты.'
            ])->withInput();
        }

        // Пересчёт стоимости
        $days = Carbon::parse($validated['check_in'])
            ->diffInDays(Carbon::parse($validated['check_out']));

        $validated['total_price'] = $days * $room->price_per_night;

        $booking->update($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Бронирование успешно обновлено!');
    }

    // Удалить бронирование
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Бронирование удалено!');
    }
}
