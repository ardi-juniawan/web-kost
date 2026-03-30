<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\User;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('tenant')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $tenants = User::whereRole('tenant')->whereDoesntHave('room')->get();
        return view('admin.rooms.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|unique:rooms,room_number',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $validated['status'] = $validated['user_id'] ? 'terisi' : 'tersedia';

        Room::create($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $tenants = User::whereRole('tenant')
            ->where(function($query) use ($room) {
                $query->whereDoesntHave('room')
                      ->orWhere('id', $room->user_id);
            })->get();
        return view('admin.rooms.edit', compact('room', 'tenants'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number' => 'required|unique:rooms,room_number,' . $room->id,
            'price' => 'required|numeric',
            'description' => 'nullable',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $validated['status'] = $validated['user_id'] ? 'terisi' : 'tersedia';

        $room->update($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
