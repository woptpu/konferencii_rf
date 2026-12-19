<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => [
                'required',
                'string',
                'min:6',
                'regex:/^[A-Za-z0-9]+$/',
                'unique:users,login'
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],

            'fio' => [
                'required',
                'string',
                'regex:/^[А-Яа-яЁё ]+$/u'
            ],

            'phone' => [
                'required',
                'regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/'
            ],

            'email' => [
                'required',
                'email',
                'unique:users,email'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Введите логин.',
            'login.min' => 'Логин должен содержать не менее 6 символов.',
            'login.regex' => 'В логине допускаются латинские буквы и цифры.',
            'login.unique' => 'Этот логин уже занят.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
            'password.confirmed' => 'Пароли должны совпадать.',
            'fio.required' => 'Введите ФИО.',
            'fio.regex' => 'Введите ФИО кириллицей, через пробелы.',
            'phone.required' => 'Введите телефон.',
            'phone.regex' => 'Введите телефон в формате 8(XXX)XXX-XX-XX.',
            'email.required' => 'Введите электронную почту.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.unique' => 'Этот адрес электронной почты уже зарегистрирован.',
        ];
    }
}
