<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'room_id' => ['bail', 'required', 'integer', 'exists:rooms,id'],
            'check_in' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['bail', 'required', 'date_format:Y-m-d', 'after:check_in'],
            'guests_count' => ['bail', 'required', 'integer', 'min:1'],
            'payment' => ['bail', 'required', 'string', 'in:cash,sbp', 'exists:payment_methods,code'],
            'comment' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'room_id.required' => 'Выберите номер.',
            'room_id.integer' => 'Выберите номер из списка.',
            'room_id.exists' => 'Выбранный номер не найден.',
            'check_in.required' => 'Укажите дату заезда.',
            'check_in.date_format' => 'Введите корректную дату заезда.',
            'check_in.after_or_equal' => 'Дата заезда не может быть в прошлом.',
            'check_out.required' => 'Укажите дату выезда.',
            'check_out.date_format' => 'Введите корректную дату выезда.',
            'check_out.after' => 'Дата выезда должна быть позже даты заезда.',
            'guests_count.required' => 'Укажите количество гостей.',
            'guests_count.integer' => 'Введите целое число гостей.',
            'guests_count.min' => 'Укажите хотя бы одного гостя.',
            'payment.required' => 'Выберите способ оплаты.',
            'payment.string' => 'Выберите оплату очно или через СБП.',
            'payment.in' => 'Выберите оплату очно или через СБП.',
            'payment.exists' => 'Выберите доступный способ оплаты.',
            'comment.string' => 'Введите комментарий текстом.',
            'comment.max' => 'Комментарий должен содержать не более 500 символов.',
        ];
    }
}
