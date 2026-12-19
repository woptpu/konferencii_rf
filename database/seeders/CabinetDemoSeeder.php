<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;

class CabinetDemoSeeder extends Seeder
{
    public function run(): void
    {
        $login = getenv('CABINET_DEMO_LOGIN') ?: $this->command->ask('Логин пользователя для демонстрационной заявки');
        $user = User::where('login', $login)->first();

        if ($user === null) {
            $this->command->error('Пользователь не найден. Сначала зарегистрируйтесь.');
            return;
        }

        $room = Room::where('room_number', '101')->first();

        if ($room === null) {
            $this->command->error('Добавьте демонстрационный номер 101 командой php artisan db:seed.');
            return;
        }

        $status = Status::firstOrCreate(['name' => 'Подтверждена']);
        $checkIn = today()->addMonth();

        $user->bookings()->firstOrCreate(
            ['room_id' => $room->id, 'comment' => 'Демонстрационная заявка для Дня 6'],
            [
                'status_id' => $status->id,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkIn->copy()->addDay()->toDateString(),
                'guests_count' => 1,
                'total_price' => $room->price_per_night,
            ],
        );

        $this->command->info('Заявка доступна в личном кабинете.');
    }
}
