@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-4">
        <!-- Guest Information Card -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Guest Information</h5>
                    <div class="btn-group">
                        <a href="{{ route('guests.edit', $guest) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('bookings.create') }}?guest_id={{ $guest->id }}" 
                           class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> New Booking
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-user text-white fa-2x"></i>
                    </div>
                    <h4 class="mt-3">{{ $guest->full_name }}</h4>
                    <p class="text-muted">Guest since {{ $guest->created_at->format('M d, Y') }}</p>
                </div>

                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Email:</th>
                        <td>
                            <a href="mailto:{{ $guest->email }}">{{ $guest->email }}</a>
                        </td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>
                            <a href="tel:{{ $guest->phone }}">{{ $guest->phone }}</a>
                        </td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>
                            @if($guest->address)
                            {{ $guest->address }}<br>
                            {{ $guest->city }}, {{ $guest->country }}
                            @else
                            <span class="text-muted">Not provided</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Identification:</th>
                        <td>
                            @if($guest->id_type && $guest->id_number)
                            <span class="badge bg-info">{{ $guest->id_type }}: {{ $guest->id_number }}</span>
                            @else
                            <span class="text-muted">Not provided</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Guest Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-primary mb-1">{{ $activeBookings->count() }}</h4>
                            <small class="text-muted">Active Bookings</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-success mb-1">{{ $pastBookings->count() }}</h4>
                            <small class="text-muted">Past Stays</small>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="border rounded p-3">
                            <h4 class="text-info mb-1">${{ number_format($totalSpent, 2) }}</h4>
                            <small class="text-muted">Total Spent</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Active Bookings -->
        @if($activeBookings->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Active Bookings</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Room</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activeBookings as $booking)
                            <tr>
                                <td>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    {{ $booking->room->room_number }}
                                    <br>
                                    <small class="text-muted">{{ $booking->room->roomType->name }}</small>
                                </td>
                                <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                                <td>{{ $booking->check_out_date->format('M d, Y') }}</td>
                                <td>${{ number_format($booking->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $booking->status == 'confirmed' ? 'warning' : 'success' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('bookings.show', $booking) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- Past Bookings -->
        @if($pastBookings->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Booking History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Room</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Amount</th>
                                <th>Nights</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pastBookings as $booking)
                            <tr>
                                <td>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    {{ $booking->room->room_number }}
                                    <br>
                                    <small class="text-muted">{{ $booking->room->roomType->name }}</small>
                                </td>
                                <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                                <td>{{ $booking->check_out_date->format('M d, Y') }}</td>
                                <td>${{ number_format($booking->total_amount, 2) }}</td>
                                <td>{{ $booking->check_in_date->diffInDays($booking->check_out_date) }}</td>
                                <td>
                                    <a href="{{ route('bookings.show', $booking) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Booking History</h5>
                <p class="text-muted">This guest hasn't completed any stays yet.</p>
                <a href="{{ route('bookings.create') }}?guest_id={{ $guest->id }}" 
                   class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create First Booking
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection