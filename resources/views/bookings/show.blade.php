@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Booking Details #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</h4>
                <div class="btn-group">
                    @if($booking->status === 'confirmed')
                    <form action="{{ route('bookings.check-in', $booking) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success" 
                                onclick="return confirm('Check in this guest?')">
                            <i class="fas fa-sign-in-alt"></i> Check In
                        </button>
                    </form>
                    @endif
                    
                    @if($booking->status === 'checked_in')
                    <form action="{{ route('bookings.check-out', $booking) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-warning"
                                onclick="return confirm('Check out this guest?')">
                            <i class="fas fa-sign-out-alt"></i> Check Out
                        </button>
                    </form>
                    @endif
                    
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="border-bottom pb-2">Guest Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Name:</th>
                                <td>{{ $booking->guest->full_name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $booking->guest->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td>{{ $booking->guest->phone }}</td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td>{{ $booking->guest->address ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>ID Type/Number:</th>
                                <td>
                                    @if($booking->guest->id_type && $booking->guest->id_number)
                                    {{ $booking->guest->id_type }}: {{ $booking->guest->id_number }}
                                    @else
                                    N/A
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h5 class="border-bottom pb-2">Booking Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Status:</th>
                                <td>
                                    @php
                                        $statusColors = [
                                            'confirmed' => 'warning',
                                            'checked_in' => 'success',
                                            'checked_out' => 'info',
                                            'cancelled' => 'danger'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$booking->status] }}">
                                        {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Room:</th>
                                <td>
                                    {{ $booking->room->room_number }} ({{ $booking->room->roomType->name }})
                                </td>
                            </tr>
                            <tr>
                                <th>Check-in:</th>
                                <td>{{ $booking->check_in_date->format('F d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>Check-out:</th>
                                <td>{{ $booking->check_out_date->format('F d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>Number of Guests:</th>
                                <td>{{ $booking->number_of_guests }}</td>
                            </tr>
                            <tr>
                                <th>Nights:</th>
                                <td>{{ $booking->check_in_date->diffInDays($booking->check_out_date) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($booking->special_requests)
                <div class="row mt-3">
                    <div class="col-12">
                        <h5 class="border-bottom pb-2">Special Requests</h5>
                        <p class="text-muted">{{ $booking->special_requests }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Services Section -->
        @if($booking->services->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Additional Services</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->services as $service)
                            <tr>
                                <td>
                                    <strong>{{ $service->name }}</strong>
                                    @if($service->description)
                                    <br>
                                    <small class="text-muted">{{ $service->description }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary text-capitalize">
                                        {{ $service->type }}
                                    </span>
                                </td>
                                <td>{{ $service->pivot->quantity }}</td>
                                <td>${{ number_format($service->pivot->price, 2) }}</td>
                                <td>${{ number_format($service->pivot->price * $service->pivot->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-md-4">
        <!-- Price Summary -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Price Summary</h5>
            </div>
            <div class="card-body">
                @php
                    $nights = $booking->check_in_date->diffInDays($booking->check_out_date);
                    $roomPrice = $booking->room->roomType->price_per_night * $nights;
                    $servicesTotal = $booking->services->sum(function($service) {
                        return $service->pivot->price * $service->pivot->quantity;
                    });
                @endphp
                
                <table class="table table-borderless">
                    <tr>
                        <td>Room ({{ $nights }} nights):</td>
                        <td class="text-end">${{ number_format($roomPrice, 2) }}</td>
                    </tr>
                    @if($servicesTotal > 0)
                    <tr>
                        <td>Additional Services:</td>
                        <td class="text-end">${{ number_format($servicesTotal, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="border-top">
                        <th>Total Amount:</th>
                        <th class="text-end">${{ number_format($booking->total_amount, 2) }}</th>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="#" class="btn btn-outline-primary">
                        <i class="fas fa-print"></i> Print Invoice
                    </a>
                    <a href="#" class="btn btn-outline-info">
                        <i class="fas fa-envelope"></i> Send Confirmation
                    </a>
                    <a href="#" class="btn btn-outline-warning">
                        <i class="fas fa-edit"></i> Modify Booking
                    </a>
                    <button class="btn btn-outline-danger" 
                            onclick="confirmDelete({{ $booking->id }})">
                        <i class="fas fa-trash"></i> Cancel Booking
                    </button>
                    <form id="delete-form-{{ $booking->id }}" 
                          action="{{ route('bookings.destroy', $booking) }}" 
                          method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Room Information -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Room Information</h5>
            </div>
            <div class="card-body">
                <h6>{{ $booking->room->roomType->name }}</h6>
                <p class="text-muted small">{{ $booking->room->roomType->description }}</p>
                
                <div class="mb-2">
                    <strong>Price per night:</strong> 
                    ${{ number_format($booking->room->roomType->price_per_night, 2) }}
                </div>
                <div class="mb-2">
                    <strong>Capacity:</strong> {{ $booking->room->roomType->capacity }} guests
                </div>
                
                @if($booking->room->roomType->amenities)
                <div class="mt-3">
                    <strong>Amenities:</strong>
                    <div class="mt-1">
                        @foreach(explode(',', $booking->room->roomType->amenities) as $amenity)
                        <span class="badge bg-light text-dark me-1 mb-1">{{ trim($amenity) }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(bookingId) {
    if (confirm('Are you sure you want to cancel this booking? This action cannot be undone.')) {
        document.getElementById('delete-form-' + bookingId).submit();
    }
}
</script>
@endsection