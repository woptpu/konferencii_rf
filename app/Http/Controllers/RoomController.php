<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    // Показать все номера
    public function index()
    {
        $rooms = Room::orderBy('room_number')->get();

        return view('rooms.index', compact('rooms'));
    }

    // Форма добавления номера
    public function create()
    {
        return view('rooms.create');
    }

    // Сохранить новый номер
    public function store(Request $request)
    {
        $request->merge([
            'is_available' => $request->boolean('is_available'),
        ]);

        $validated = $request->validate([
            'room_number' => 'required|string|max:255|unique:rooms,room_number',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Номер успешно добавлен!');
    }

    // Показать один номер
    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

    // Форма редактирования
    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    // Обновить номер
    public function update(Request $request, Room $room)
    {
        $request->merge([
            'is_available' => $request->boolean('is_available'),
        ]);

        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms', 'room_number')->ignore($room->id),
            ],
            'type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Номер успешно обновлён!');
    }

    // Удалить номер
    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Номер успешно удалён!');
    }
}