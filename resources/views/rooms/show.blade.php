@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Room Details: {{ $room->room_number }}</h4>
                    <div class="btn-group">
                        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('bookings.create') }}?room_id={{ $room->id }}" 
                           class="btn btn-primary">
                            <i class="fas fa-plus"></i> New Booking
                        </a>
                        <a href="{{ route('rooms.index') }}" class="btn btn-info">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Room Number:</th>
                                <td>
                                    <h5 class="text-primary mb-0">{{ $room->room_number }}</h5>
                                </td>
                            </tr>
                            <tr>
                                <th>Room Type:</th>
                                <td>
                                    <strong>{{ $room->roomType->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $room->roomType->description }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Price per Night:</th>
                                <td>
                                    <span class="h5 text-success">₹{{ number_format($room->roomType->price_per_night, 2) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Capacity:</th>
                                <td>
                                    <span class="badge bg-secondary">{{ $room->roomType->capacity }} guests</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Status:</th>
                                <td>
                                    @php
                                        $statusColors = [
                                            'available' => 'success',
                                            'occupied' => 'warning',
                                            'maintenance' => 'danger',
                                            'cleaning' => 'info'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$room->status] }} fs-6">
                                        {{ ucfirst($room->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td>{{ $room->created_at->format('M d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated:</th>
                                <td>{{ $room->updated_at->format('M d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>Notes:</th>
                                <td>
                                    @if($room->notes)
                                    <p class="text-muted mb-0">{{ $room->notes }}</p>
                                    @else
                                    <span class="text-muted">No notes</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Amenities -->
                @if($room->roomType->amenities)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Amenities:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(explode(',', $room->roomType->amenities) as $amenity)
                            <span class="badge bg-light text-dark border">{{ trim($amenity) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Current Booking -->
        @if($currentBooking)
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0 text-white">Current Booking</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Guest:</strong> 
                        <a href="{{ route('guests.show', $currentBooking->guest) }}">
                            {{ $currentBooking->guest->full_name }}
                        </a>
                        <br>
                        <strong>Check-in:</strong> {{ $currentBooking->check_in_date->format('M d, Y') }}
                        <br>
                        <strong>Check-out:</strong> {{ $currentBooking->check_out_date->format('M d, Y') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $currentBooking->status == 'confirmed' ? 'warning' : 'success' }}">
                            {{ ucfirst($currentBooking->status) }}
                        </span>
                        <br>
                        <strong>Guests:</strong> {{ $currentBooking->number_of_guests }}
                        <br>
                        <strong>Total Amount:</strong> ₹{{ number_format($currentBooking->total_amount, 2) }}
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('bookings.show', $currentBooking) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-eye"></i> View Booking Details
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Recent Bookings -->
        @if($recentBookings->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Bookings</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Guest</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBookings as $booking)
                            <tr>
                                <td>
                                    <a href="{{ route('bookings.show', $booking) }}">
                                        #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}
                                    </a>
                                </td>
                                <td>{{ $booking->guest->full_name }}</td>
                                <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                                <td>{{ $booking->check_out_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $booking->status == 'confirmed' ? 'warning' : ($booking->status == 'checked_in' ? 'success' : 'info') }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td>₹{{ number_format($booking->total_amount, 2) }}</td>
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
        <!-- Quick Stats -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Room Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-primary mb-1">{{ $bookingStats['total'] }}</h4>
                            <small class="text-muted">Total Bookings</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-success mb-1">{{ $bookingStats['active'] }}</h4>
                            <small class="text-muted">Active</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h4 class="text-info mb-1">{{ $bookingStats['completed'] }}</h4>
                            <small class="text-muted">Completed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <!-- Status Update Form -->
                    <form action="{{ route('rooms.update-status', $room) }}" method="POST" class="mb-3">
                        @csrf
                        <label class="form-label">Update Status:</label>
                        <div class="input-group">
                            <select class="form-select" name="status" required>
                                <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="occupied" {{ $room->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                                <option value="maintenance" {{ $room->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="cleaning" {{ $room->status == 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>

                    <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Room
                    </a>
                    <a href="{{ route('bookings.create') }}?room_id={{ $room->id }}" 
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Booking
                    </a>
                    <button class="btn btn-outline-danger" 
                            onclick="confirmDelete({{ $room->id }})">
                        <i class="fas fa-trash"></i> Delete Room
                    </button>
                    <form id="delete-form-{{ $room->id }}" 
                          action="{{ route('rooms.destroy', $room) }}" 
                          method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

        <!-- Room Type Info -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Room Type Information</h5>
            </div>
            <div class="card-body">
                <h6>{{ $room->roomType->name }}</h6>
                <p class="text-muted small">{{ $room->roomType->description }}</p>
                
                <div class="mb-2">
                    <strong>Base Price:</strong> 
                    ₹{{ number_format($room->roomType->price_per_night, 2) }}/night
                </div>
                <div class="mb-2">
                    <strong>Capacity:</strong> {{ $room->roomType->capacity }} guests
                </div>
                
                @if($room->roomType->amenities)
                <div class="mt-3">
                    <strong>Amenities:</strong>
                    <div class="mt-1">
                        @foreach(explode(',', $room->roomType->amenities) as $amenity)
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
function confirmDelete(roomId) {
    if (confirm('Are you sure you want to delete this room? This action cannot be undone.')) {
        document.getElementById('delete-form-' + roomId).submit();
    }
}
</script>
@endsection