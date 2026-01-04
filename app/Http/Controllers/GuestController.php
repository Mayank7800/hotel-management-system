<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::withCount(['bookings as active_bookings' => function($query) {
            $query->whereIn('status', ['confirmed', 'checked_in']);
        }])->latest()->get();

        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:guests,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'id_type' => 'nullable|string|max:50',
            'id_number' => 'nullable|string|max:100',
        ]);

        $guest = Guest::create($validated);

        return redirect()->route('guests.show', $guest)
            ->with('success', 'Guest created successfully!');
    }

    public function show(Guest $guest)
    {
        $guest->load(['bookings.room.roomType', 'bookings.services']);
        
        $activeBookings = $guest->bookings()
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->with(['room.roomType', 'services'])
            ->get();

        $pastBookings = $guest->bookings()
            ->where('status', 'checked_out')
            ->with(['room.roomType', 'services'])
            ->get();

        $totalSpent = $guest->bookings()
            ->where('status', 'checked_out')
            ->sum('total_amount');

        return view('guests.show', compact(
            'guest', 
            'activeBookings', 
            'pastBookings', 
            'totalSpent'
        ));
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                Rule::unique('guests')->ignore($guest->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'id_type' => 'nullable|string|max:50',
            'id_number' => 'nullable|string|max:100',
        ]);

        $guest->update($validated);

        return redirect()->route('guests.show', $guest)
            ->with('success', 'Guest updated successfully!');
    }

    public function destroy(Guest $guest)
    {
        // Check if guest has active bookings
        $activeBookings = $guest->bookings()
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->exists();

        if ($activeBookings) {
            return redirect()->route('guests.index')
                ->with('error', 'Cannot delete guest with active bookings!');
        }

        $guest->delete();

        return redirect()->route('guests.index')
            ->with('success', 'Guest deleted successfully!');
    }

    public function search(Request $request)
    {
        $search = $request->get('search');

        $guests = Guest::where('first_name', 'like', "%{$search}%")
            ->orWhere('last_name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%")
            ->get();

        return response()->json($guests);
    }
}