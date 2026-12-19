@php
    $type = mb_strtolower($room->type);
    $filename = match ($type) {
        'аудитория', 'люкс' => 'auditoriya.png',
        'коворкинг' => 'kovorking.png',
        'кинозал' => 'kinozal.png',
        default => 'kabinet.png',
    };
@endphp
<img class="room-illustration" src="{{ asset('images/pomescheniya/'.$filename) }}"
     width="960" height="540" loading="lazy" alt="">
