<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->latest()->get();
        return view('room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('room-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:room_types,name',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1|max:10',
            'amenities' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        RoomType::create($validated);

        return redirect()->route('room-types.index')
            ->with('success', 'Room type created successfully!');
    }

public function show(RoomType $roomType)
{
    $roomType->load(['rooms' => function($query) {
        $query->withCount(['bookings as active_bookings' => function($query) {
            $query->whereIn('status', ['confirmed', 'checked_in']);
        }]);
    }]);

    $availableRooms = $roomType->rooms()->where('status', 'available')->count();
    $occupiedRooms = $roomType->rooms()->where('status', 'occupied')->count();

    return view('room-types.show', compact('roomType', 'availableRooms', 'occupiedRooms'));
}

    public function edit(RoomType $roomType)
    {
        return view('room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('room_types')->ignore($roomType->id),
            ],
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1|max:10',
            'amenities' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $roomType->update($validated);

        return redirect()->route('room-types.show', $roomType)
            ->with('success', 'Room type updated successfully!');
    }

    public function destroy(RoomType $roomType)
    {
        // Check if room type has rooms
        if ($roomType->rooms()->exists()) {
            return redirect()->route('room-types.index')
                ->with('error', 'Cannot delete room type that has rooms assigned!');
        }

        $roomType->delete();

        return redirect()->route('room-types.index')
            ->with('success', 'Room type deleted successfully!');
    }

    public function toggleStatus(RoomType $roomType)
    {
        $roomType->update([
            'is_active' => !$roomType->is_active
        ]);

        $status = $roomType->is_active ? 'activated' : 'deactivated';

        return redirect()->back()
            ->with('success', "Room type {$status} successfully!");
    }
}