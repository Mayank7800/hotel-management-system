@extends('layouts.design')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Guests Management</h1>
    <a href="{{ route('guests.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Add New Guest
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">All Guests</h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search guests..." id="searchInput">
                    <button class="btn btn-outline-secondary" type="button" id="searchButton">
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
                        <th>#</th>
                        <th>Guest Name</th>
                        <th>Contact Information</th>
                        <th>Identification</th>
                        <th>Active Bookings</th>
                        <th>Last Booking</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guests as $guest)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div>
                                <strong>{{ $guest->full_name }}</strong>
                                @if($guest->address)
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt"></i> 
                                    {{ $guest->city }}, {{ $guest->country }}
                                </small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div>
                                <i class="fas fa-envelope"></i> {{ $guest->email }}
                                <br>
                                <i class="fas fa-phone"></i> {{ $guest->phone }}
                            </div>
                        </td>
                        <td>
                            @if($guest->id_type && $guest->id_number)
                            <span class="badge bg-info">
                                {{ $guest->id_type }}: {{ $guest->id_number }}
                            </span>
                            @else
                            <span class="text-muted">Not provided</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $guest->active_bookings > 0 ? 'success' : 'secondary' }}">
                                {{ $guest->active_bookings }} active
                            </span>
                        </td>
                        <td>
                            @php
                                $lastBooking = $guest->bookings()->latest()->first();
                            @endphp
                            @if($lastBooking)
                            <small>
                                {{ $lastBooking->check_in_date->format('M d, Y') }}
                                <br>
                                <span class="badge bg-light text-dark">{{ $lastBooking->room->room_number }}</span>
                            </small>
                            @else
                            <span class="text-muted">No bookings</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('guests.show', $guest) }}" class="btn btn-sm btn-info" 
                                   title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('guests.edit', $guest) }}" class="btn btn-sm btn-warning"
                                   title="Edit Guest">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete({{ $guest->id }})"
                                        title="Delete Guest">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $guest->id }}" 
                                      action="{{ route('guests.destroy', $guest) }}" 
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <br>
                            No guests found. <a href="{{ route('guests.create') }}">Add your first guest</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
       
    </div>
</div>

<script>
function confirmDelete(guestId) {
    if (confirm('Are you sure you want to delete this guest? This action cannot be undone.')) {
        document.getElementById('delete-form-' + guestId).submit();
    }
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Quick search button
document.getElementById('searchButton').addEventListener('click', function() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>
@endsection
