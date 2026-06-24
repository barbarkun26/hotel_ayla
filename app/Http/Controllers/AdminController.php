<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Role;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display Admin dashboard.
     *
     * @param  Request  $request
     * @return View
     */
    public function index(Request $request): View
    {
        $users = User::with('role')->get();
        $roles = Role::all();
        $rooms = Room::with('roomType')->orderBy('room_number')->get();
        $roomTypes = RoomType::all();

        return view('admin.dashboard', compact('users', 'roles', 'rooms', 'roomTypes'));
    }

    /**
     * Create new staff user.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Staff account created successfully!');
    }

    /**
     * Update staff user.
     *
     * @param  Request  $request
     * @param  User  $user
     * @return RedirectResponse
     */
    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|string|min:8',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('admin.dashboard')->with('success', 'Staff account updated successfully!');
    }

    /**
     * Create a room.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function storeRoom(Request $request): RedirectResponse
    {
        $request->validate([
            'room_number' => 'required|string|max:10|unique:rooms',
            'room_type_id' => 'required|exists:room_types,id',
            'floor' => 'required|integer|min:1',
            'status' => 'required|in:available,dirty,maintenance',
        ]);

        Room::create([
            'room_number' => $request->room_number,
            'room_type_id' => $request->room_type_id,
            'floor' => $request->floor,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Room added successfully!');
    }

    /**
     * Update room details.
     *
     * @param  Request  $request
     * @param  Room  $room
     * @return RedirectResponse
     */
    public function updateRoom(Request $request, Room $room): RedirectResponse
    {
        $request->validate([
            'room_number' => 'required|string|max:10|unique:rooms,room_number,' . $room->id,
            'room_type_id' => 'required|exists:room_types,id',
            'floor' => 'required|integer|min:1',
            'status' => 'required|in:available,dirty,maintenance,occupied,reserved,cleaning',
        ]);

        $room->update([
            'room_number' => $request->room_number,
            'room_type_id' => $request->room_type_id,
            'floor' => $request->floor,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Room updated successfully!');
    }

    /**
     * Delete room.
     *
     * @param  Room  $room
     * @return RedirectResponse
     */
    public function destroyRoom(Room $room): RedirectResponse
    {
        $room->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Room deleted successfully!');
    }

    /**
     * Update Room Type details & pricing.
     *
     * @param  Request  $request
     * @param  RoomType  $type
     * @return RedirectResponse
     */
    public function updateRoomType(Request $request, RoomType $type): RedirectResponse
    {
        $request->validate([
            'capacity' => 'required|integer|min:1',
            'base_price' => 'required|numeric|min:0',
            'breakfast_included' => 'required|boolean',
        ]);

        $type->update([
            'capacity' => $request->capacity,
            'base_price' => $request->base_price,
            'breakfast_included' => $request->breakfast_included,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Room type configurations updated successfully!');
    }
}
