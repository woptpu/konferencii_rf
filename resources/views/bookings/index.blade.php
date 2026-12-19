<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список бронирований</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f8;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #34495e;
        }

        .btn {
            display: inline-block;
            background: #2980b9;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #34495e;
            color: white;
        }

        tr:nth-child(even) {
            background: #f5f5f5;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Список бронирований</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('bookings.create') }}" class="btn">
        Добавить бронирование
    </a>

    <table>
        <thead>
            <tr>
                <th>№</th>
                <th>Номер комнаты</th>
                <th>Гость</th>
                <th>Статус</th>
                <th>Дата заезда</th>
                <th>Дата выезда</th>
                <th>Количество гостей</th>
                <th>Стоимость</th>
            </tr>
        </thead>

        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>

                    <td>
                        {{ $booking->room->room_number ?? 'Не указан' }}
                    </td>

                    <td>
                        {{ $booking->user->name ?? 'Гость' }}
                    </td>

                    <td>
                        {{ $booking->status->name ?? 'Не указан' }}
                    </td>

                    <td>{{ $booking->check_in }}</td>

                    <td>{{ $booking->check_out }}</td>

                    <td>{{ $booking->guests_count }}</td>

                    <td>{{ number_format($booking->total_price, 2, '.', ' ') }} руб.</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Бронирований пока нет</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>