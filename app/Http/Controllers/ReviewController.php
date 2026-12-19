<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function create(Request $request, int $booking): View
    {
        $booking = $request->user()->bookings()
            ->with(['status', 'room'])->withExists('review')->findOrFail($booking);

        abort_unless($booking->status?->name === Status::COMPLETED, 403, 'Отзыв доступен только после завершения мероприятия.');
        abort_if($booking->review_exists, 409, 'Отзыв уже оставлен.');

        return view('reviews.create', compact('booking'));
    }

    public function store(Request $request, int $booking): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $booking) {
                $booking = $request->user()->bookings()
                    ->with('status')->lockForUpdate()->findOrFail($booking);

                abort_unless($booking->status?->name === Status::COMPLETED, 403,
                    'Отзыв доступен только после завершения мероприятия.');
                abort_if($booking->review()->exists(), 409, 'Отзыв уже оставлен.');

                $data = $request->validate([
                    'rating' => ['bail', 'required', 'integer', 'min:1', 'max:5'],
                    'text' => ['bail', 'required', 'string', 'min:10', 'max:500'],
                ], [
                    'rating.required' => 'Выберите оценку.',
                    'rating.integer' => 'Оценка должна быть целым числом.',
                    'rating.min' => 'Оценка должна быть от 1 до 5.',
                    'rating.max' => 'Оценка должна быть от 1 до 5.',
                    'text.required' => 'Введите текст отзыва.',
                    'text.string' => 'Введите отзыв в виде текста.',
                    'text.min' => 'Отзыв должен содержать не менее 10 символов.',
                    'text.max' => 'Отзыв должен содержать не более 500 символов.',
                ]);

                $booking->review()->create($data + [
                    'user_id' => $booking->user_id,
                    'room_id' => $booking->room_id,
                ]);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            abort(409, 'Отзыв уже оставлен.');
        }

        return redirect()->route('cabinet')->with('success', 'Спасибо, отзыв сохранён.');
    }
}
