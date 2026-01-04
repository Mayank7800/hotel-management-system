<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{

     public function availability()
{
   
    // Get all room types with their available rooms
    $roomTypes = RoomType::with(['rooms' => function($query) {
        $query->where('status', 'available')
              ->withCount(['bookings as active_bookings' => function($query) {
                  $query->whereIn('status', ['confirmed', 'checked_in']);
              }]);
    }])->get();

    // Get all available rooms with details
    $availableRooms = Room::with(['roomType', 'bookings' => function($query) {
        $query->whereIn('status', ['confirmed', 'checked_in']);
    }])->where('status', 'available')->get();

    // Get rooms by status for statistics
    $roomStats = [
        'total' => Room::count(),
        'available' => Room::where('status', 'available')->count(),
        'occupied' => Room::where('status', 'occupied')->count(),
        'maintenance' => Room::where('status', 'maintenance')->count(),
        'cleaning' => Room::where('status', 'cleaning')->count(),
    ];

    // Calculate occupancy rate
    $occupancyRate = $roomStats['total'] > 0 ? 
        ($roomStats['occupied'] / $roomStats['total']) * 100 : 0;

    return view('rooms.availability', compact(
        'roomTypes', 
        'availableRooms', 
        'roomStats', 
        'occupancyRate'
    ));
}
    public function index()
    {
        $rooms = Room::with('roomType', 'bookings')
            ->withCount(['bookings as active_bookings' => function($query) {
                $query->whereIn('status', ['confirmed', 'checked_in']);
            }])
            ->latest()
            ->get();

        $roomTypes = RoomType::withCount('rooms')->get();
        
        $roomStats = [
            'total' => Room::count(),
            'available' => Room::where('status', 'available')->count(),
            'occupied' => Room::where('status', 'occupied')->count(),
            'maintenance' => Room::where('status', 'maintenance')->count(),
            'cleaning' => Room::where('status', 'cleaning')->count(),
        ];

        return view('rooms.index', compact('rooms', 'roomTypes', 'roomStats'));
    }

    public function create()
    {
        $roomTypes = RoomType::where('is_active', true)->get();
        return view('rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:10|unique:rooms,room_number',
            'status' => 'required|in:available,occupied,maintenance,cleaning',
            'notes' => 'nullable|string|max:500',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Room created successfully!');
    }

    public function show(Room $room)
    {
        $room->load(['roomType', 'bookings.guest', 'bookings.services']);
        
        $currentBooking = $room->bookings()
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->with('guest')
            ->first();

        $recentBookings = $room->bookings()
            ->with('guest')
            ->latest()
            ->take(5)
            ->get();

        $bookingStats = [
            'total' => $room->bookings()->count(),
            'active' => $room->bookings()->whereIn('status', ['confirmed', 'checked_in'])->count(),
            'completed' => $room->bookings()->where('status', 'checked_out')->count(),
        ];

        return view('rooms.show', compact(
            'room', 
            'currentBooking', 
            'recentBookings', 
            'bookingStats'
        ));
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::where('is_active', true)->get();
        return view('rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => [
                'required',
                'string',
                'max:10',
                Rule::unique('rooms')->ignore($room->id),
            ],
            'status' => 'required|in:available,occupied,maintenance,cleaning',
            'notes' => 'nullable|string|max:500',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.show', $room)
            ->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room)
    {
        // Check if room has active bookings
        $activeBookings = $room->bookings()
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->exists();

        if ($activeBookings) {
            return redirect()->route('rooms.index')
                ->with('error', 'Cannot delete room with active bookings!');
        }

        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Room deleted successfully!');
    }

    public function updateStatus(Request $request, Room $room)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,occupied,maintenance,cleaning',
            'notes' => 'nullable|string|max:500',
        ]);

        $room->update($validated);

        return redirect()->back()
            ->with('success', 'Room status updated successfully!');
    }

 

    public function maintenance()
    {
        $maintenanceRooms = Room::with('roomType')
            ->where('status', 'maintenance')
            ->latest()
            ->get();

        return view('rooms.maintenance', compact('maintenanceRooms'));
    }
}