<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['guest', 'room.roomType'])->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = Guest::all();
        $availableRooms = Room::where('status', 'available')->with('roomType')->get();
        $services = Service::where('is_available', true)->get();
        
        return view('bookings.create', compact('guests', 'availableRooms', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'services' => 'array',
            'services.*' => 'exists:services,id',
            'special_requests' => 'nullable|string'
        ]);

        $room = Room::findOrFail($validated['room_id']);
        
        // Create booking
        $booking = Booking::create([
            'guest_id' => $validated['guest_id'],
            'room_id' => $validated['room_id'],
            'check_in_date' => $validated['check_in_date'],
            'check_out_date' => $validated['check_out_date'],
            'number_of_guests' => $validated['number_of_guests'],
            'special_requests' => $validated['special_requests'],
            'total_amount' => 0, // Will be calculated
        ]);

        // Attach services
        if (isset($validated['services'])) {
            foreach ($validated['services'] as $serviceId) {
                $service = Service::find($serviceId);
                $booking->services()->attach($serviceId, [
                    'price' => $service->price,
                    'quantity' => 1
                ]);
            }
        }

        // Calculate total amount
        $booking->total_amount = $booking->calculateTotalAmount();
        $booking->save();

        // Update room status
        $room->update(['status' => 'occupied']);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully!');
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'room.roomType', 'services']);
        return view('bookings.show', compact('booking'));
    }

    public function checkIn(Booking $booking)
    {
        $booking->update(['status' => 'checked_in']);
        return redirect()->back()->with('success', 'Guest checked in successfully!');
    }

    public function checkOut(Booking $booking)
    {
        $booking->update(['status' => 'checked_out']);
        $booking->room->update(['status' => 'cleaning']);
        return redirect()->back()->with('success', 'Guest checked out successfully!');
    }


   

public function edit(Booking $booking)
{
    // If booking is checked in, only show currently available rooms and the current room
    if ($booking->status === 'checked_in') {
        $availableRooms = Room::where(function($query) use ($booking) {
            $query->where('status', 'available')
                  ->orWhere('id', $booking->room_id); // Include current room
        })->with('roomType')->get();
    } else {
        $availableRooms = Room::where('status', 'available')
            ->orWhere('id', $booking->room_id) // Include current room even if not available
            ->with('roomType')
            ->get();
    }
    
    $guests = Guest::all();
    $services = Service::where('is_available', true)->get();

    return view('bookings.edit', compact('booking', 'guests', 'availableRooms', 'services'));
}
public function update(Request $request, Booking $booking)
{
    $validationRules = [
        'guest_id' => 'required|exists:guests,id',
        'number_of_guests' => 'required|integer|min:1',
        'services' => 'array',
        'services.*' => 'exists:services,id',
        'special_requests' => 'nullable|string'
    ];

    // If booking is not checked in, allow room and date changes
    if ($booking->status !== 'checked_in') {
        $validationRules['room_id'] = 'required|exists:rooms,id';
        $validationRules['check_in_date'] = 'required|date';
        $validationRules['check_out_date'] = 'required|date|after:check_in_date';
    }

    $validated = $request->validate($validationRules);

    // For checked-in bookings, preserve original room and dates
    if ($booking->status === 'checked_in') {
        $validated['room_id'] = $booking->room_id;
        $validated['check_in_date'] = $booking->check_in_date->format('Y-m-d');
        $validated['check_out_date'] = $booking->check_out_date->format('Y-m-d');
    }

    // Store old room to update its status later if needed
    $oldRoomId = $booking->room_id;
    $newRoomId = $validated['room_id'];

    // Update booking
    $booking->update([
        'guest_id' => $validated['guest_id'],
        'room_id' => $validated['room_id'],
        'check_in_date' => $validated['check_in_date'],
        'check_out_date' => $validated['check_out_date'],
        'number_of_guests' => $validated['number_of_guests'],
        'special_requests' => $validated['special_requests'],
    ]);

    // Sync services
    if (isset($validated['services'])) {
        $servicesData = [];
        foreach ($validated['services'] as $serviceId) {
            $service = Service::find($serviceId);
            $servicesData[$serviceId] = [
                'price' => $service->price,
                'quantity' => 1
            ];
        }
        $booking->services()->sync($servicesData);
    } else {
        $booking->services()->detach();
    }

    // Recalculate total amount
    $booking->total_amount = $booking->calculateTotalAmount();
    $booking->save();

    // Update room statuses if room was changed and booking is not checked out
    if ($oldRoomId != $newRoomId && $booking->status !== 'checked_out') {
        // Free up the old room
        Room::where('id', $oldRoomId)->update(['status' => 'available']);
        
        // Occupy the new room
        Room::where('id', $newRoomId)->update(['status' => 'occupied']);
    }

    return redirect()->route('bookings.show', $booking)->with('success', 'Booking updated successfully!');
}
public function destroy(Booking $booking)
{
    // Free up the room if booking is cancelled
    if (in_array($booking->status, ['confirmed', 'checked_in'])) {
        $booking->room->update(['status' => 'available']);
    }
    
    $booking->delete();
    
    return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully!');
}
}