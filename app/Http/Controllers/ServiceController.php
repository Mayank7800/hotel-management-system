<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount('bookings')->latest()->get();
        
        // Group services by type for the view
        $serviceTypes = [
            'food' => 'Food & Dining',
            'spa' => 'Spa & Wellness',
            'laundry' => 'Laundry Service',
            'transport' => 'Transportation',
            'other' => 'Other Services'
        ];

        return view('services.index', compact('services', 'serviceTypes'));
    }

    public function create()
    {
        $serviceTypes = [
            'food' => 'Food & Dining',
            'spa' => 'Spa & Wellness',
            'laundry' => 'Laundry Service',
            'transport' => 'Transportation',
            'other' => 'Other Services'
        ];

        return view('services.create', compact('serviceTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:food,spa,laundry,transport,other',
            'is_available' => 'boolean',
        ]);

        // Set default value for is_available if not provided
        $validated['is_available'] = $request->has('is_available');

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Service created successfully!');
    }

    public function show(Service $service)
    {
        // Load recent bookings that used this service
        $recentBookings = $service->bookings()
            ->with(['guest', 'room.roomType'])
            ->latest()
            ->take(10)
            ->get();

        // Calculate total usage and revenue manually
        $totalUsage = $service->bookings()->count();
        $totalRevenue = $service->bookings()->get()->sum(function($booking) {
            return $booking->pivot->price * $booking->pivot->quantity;
        });

        return view('services.show', compact('service', 'recentBookings', 'totalUsage', 'totalRevenue'));
    }

    public function edit(Service $service)
    {
        $serviceTypes = [
            'food' => 'Food & Dining',
            'spa' => 'Spa & Wellness',
            'laundry' => 'Laundry Service',
            'transport' => 'Transportation',
            'other' => 'Other Services'
        ];

        return view('services.edit', compact('service', 'serviceTypes'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:food,spa,laundry,transport,other',
            'is_available' => 'boolean',
        ]);

        $validated['is_available'] = $request->has('is_available');

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        // Check if service is used in any bookings
        if ($service->bookings()->exists()) {
            return redirect()->route('services.index')
                ->with('error', 'Cannot delete service that has been used in bookings!');
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Service deleted successfully!');
    }

    public function toggleAvailability(Service $service)
    {
        $service->update([
            'is_available' => !$service->is_available
        ]);

        $status = $service->is_available ? 'enabled' : 'disabled';

        return redirect()->back()
            ->with('success', "Service {$status} successfully!");
    }

    public function usageReport()
    {
        // Fixed withSum usage and added proper revenue calculation
        $services = Service::withCount('bookings as usage_count')
            ->get()
            ->map(function ($service) {
                $service->total_revenue = $service->bookings->sum(function ($booking) {
                    return $booking->pivot->price * $booking->pivot->quantity;
                });
                return $service;
            })
            ->sortByDesc('total_revenue');

        $serviceTypes = [
            'food' => 'Food & Dining',
            'spa' => 'Spa & Wellness',
            'laundry' => 'Laundry Service',
            'transport' => 'Transportation',
            'other' => 'Other Services'
        ];

        return view('services.report', compact('services', 'serviceTypes'));
    }

    // Alternative method using raw query for better performance
    public function usageReportRaw()
    {
        $services = Service::select([
                'services.*',
                DB::raw('COUNT(booking_service.booking_id) as usage_count'),
                DB::raw('COALESCE(SUM(booking_service.price * booking_service.quantity), 0) as total_revenue')
            ])
            ->leftJoin('booking_service', 'services.id', '=', 'booking_service.service_id')
            ->groupBy('services.id')
            ->orderBy('total_revenue', 'desc')
            ->get();

        $serviceTypes = [
            'food' => 'Food & Dining',
            'spa' => 'Spa & Wellness',
            'laundry' => 'Laundry Service',
            'transport' => 'Transportation',
            'other' => 'Other Services'
        ];

        return view('services.report', compact('services', 'serviceTypes'));
    }
}