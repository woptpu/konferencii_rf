<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    public const COMPLETED = 'Завершено';

    public const BOOKING_LABELS = [
        'new' => 'Новая',
        'review' => 'Рассматривается',
        'approved' => 'Одобрена',
        'rejected' => 'Отклонена',
        'assigned' => 'Мероприятие назначено',
        'completed' => self::COMPLETED,
    ];

    public function badgeCode(): string
    {
        return array_search($this->name, self::BOOKING_LABELS, true) ?: 'other';
    }

    protected $fillable = [
        'name',
        'description',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
