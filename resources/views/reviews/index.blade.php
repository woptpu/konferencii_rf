<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f8;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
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
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Отзывы гостей</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('reviews.create') }}" class="btn">
        Добавить отзыв
    </a>

    <table>
        <thead>
            <tr>
                <th>№</th>
                <th>Гость</th>
                <th>Номер</th>
                <th>Оценка</th>
                <th>Комментарий</th>
            </tr>
        </thead>

        <tbody>
            @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->id }}</td>
                    <td>{{ $review->user->name ?? 'Гость' }}</td>
                    <td>{{ $review->room->room_number ?? 'Не указан' }}</td>
                    <td>{{ $review->rating }} / 5</td>
                    <td>{{ $review->comment ?? 'Без комментария' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Отзывов пока нет</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>