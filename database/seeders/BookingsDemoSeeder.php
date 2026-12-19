<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use App\Models\Room;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $login = getenv('CABINET_DEMO_LOGIN') ?: $this->command->ask('Логин учебного пользователя');
        $user = User::where('login', $login)->first();

        if ($user === null) {
            $this->command->error('Сначала зарегистрируйте учебного пользователя.');
            return;
        }

        $rooms = Room::whereIn('room_number', ['101', '102'])->get()->keyBy('room_number');
        $methods = PaymentMethod::whereIn('code', ['cash', 'sbp'])->pluck('id', 'code');

        if ($rooms->count() !== 2 || $methods->count() !== 2) {
            $this->command->error('Сначала выполните php artisan migrate --seed.');
            return;
        }

        $examples = [
            ['new', '101', 'sbp', 'Нужен стол у окна.'],
            ['review', '102', 'cash', 'Просьба подготовить проектор.'],
            ['approved', '101', 'cash', 'Приеду после обеда.'],
            ['rejected', '102', 'sbp', 'Встреча учебной группы.'],
            ['completed', '101', 'sbp', 'Семинар успешно завершён.'],
        ];

        DB::transaction(function () use ($examples, $user, $rooms, $methods) {
            foreach ($examples as $index => [$code, $roomNumber, $method, $comment]) {
                $room = $rooms[$roomNumber];
                $status = Status::firstOrCreate(['name' => Status::BOOKING_LABELS[$code]]);
                $createdAt = today()->subDays($index + 4)->setTime(15 - $index, 20);
                $checkIn = $createdAt->copy()->addDay();

                $booking = $user->bookings()->firstOrNew([
                    'room_id' => $room->id,
                    'comment' => 'Учебная заявка. '.$comment,
                ]);
                if (!$booking->exists) {
                    $booking->fill([
                        'status_id' => $status->id,
                        'payment_method_id' => $methods[$method],
                        'check_in' => $checkIn->toDateString(),
                        'check_out' => $checkIn->copy()->addDay()->toDateString(),
                        'guests_count' => 1,
                        'total_price' => $room->price_per_night,
                    ]);
                    $booking->created_at = $createdAt;
                    $booking->save();
                }
            }
        });

        $this->command->info('Учебные заявки доступны в личном кабинете.');
    }
}
