@extends('layouts.design')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Bookings Management</h1>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Booking
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">All Bookings</h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search bookings..." id="searchInput">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Booking ID</th>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Guests</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div>
                                <strong>{{ $booking->guest->full_name }}</strong>
                                <br>
                                <small class="text-muted">{{ $booking->guest->email }}</small>
                            </div>
                        </td>
                        <td>
                            {{ $booking->room->room_number }}
                            <br>
                            <small class="text-muted">{{ $booking->room->roomType->name }}</small>
                        </td>
                        <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                        <td>{{ $booking->check_out_date->format('M d, Y') }}</td>
                        <td>{{ $booking->number_of_guests }}</td>
                        <td>${{ number_format($booking->total_amount, 2) }}</td>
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
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                @if($booking->status === 'confirmed')
                                <form action="{{ route('bookings.check-in', $booking) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" 
                                            onclick="return confirm('Check in this guest?')">
                                        <i class="fas fa-sign-in-alt"></i>
                                    </button>
                                </form>
                                @endif
                                
                                @if($booking->status === 'checked_in')
                                <form action="{{ route('bookings.check-out', $booking) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning"
                                            onclick="return confirm('Check out this guest?')">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </button>
                                </form>
                                @endif
                                
                                <button type="button" class="btn btn-sm btn-danger"
                                        onclick="confirmDelete({{ $booking->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $booking->id }}" 
                                      action="{{ route('bookings.destroy', $booking) }}" 
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                            <br>
                            No bookings found. <a href="{{ route('bookings.create') }}">Create your first booking</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        
    </div>
</div>


<script>
function confirmDelete(bookingId) {
    if (confirm('Are you sure you want to delete this booking?')) {
        document.getElementById('delete-form-' + bookingId).submit();
    }
}

// Simple search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>
@endsection
