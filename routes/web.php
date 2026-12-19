<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;

// Главная страница
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Регистрация
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

// Авторизация
Route::get('/login', [LoginController::class, 'show'])
    ->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.authenticate');

// Личный кабинет и защищённые страницы
Route::middleware('auth')->group(function () {

    Route::resource('rooms', RoomController::class)->only(['index', 'create', 'store']);
    Route::resource('bookings', BookingController::class)->only(['create', 'store']);

    Route::get('/bookings/{booking}/review/create', [ReviewController::class, 'create'])
        ->whereNumber('booking')->name('reviews.create');
    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])
        ->whereNumber('booking')->name('reviews.store');

    Route::get('/cabinet', [UserController::class, 'cabinet'])->name('cabinet');

    Route::get('/dashboard', function () {
        return redirect()->route('cabinet');
    })->name('dashboard');

    // Выход из аккаунта
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/bookings')->name('home');
    Route::get('/bookings', [AdminController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminController::class, 'show'])->whereNumber('booking')->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [AdminController::class, 'updateStatus'])
        ->whereNumber('booking')->name('bookings.status');
    Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
});
