<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:make-admin {login}', function () {
    $user = \App\Models\User::where('login', $this->argument('login'))->first();

    if ($user === null) {
        $this->error('Пользователь не найден. Зарегистрируйте его через форму проекта.');
        return 1;
    }

    $user->is_admin = true;
    $user->save();
    $this->info('Права администратора назначены пользователю '.$user->login.'.');

    return 0;
})->purpose('Назначить роль администратора существующему пользователю');
