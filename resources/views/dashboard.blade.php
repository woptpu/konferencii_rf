
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
</head>
<body>

    <h2>Личный кабинет</h2>

    <p>Вы успешно вошли в систему.</p>

    <p>Добро пожаловать!</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Выйти из аккаунта</button>
    </form>

</body>
</html>
