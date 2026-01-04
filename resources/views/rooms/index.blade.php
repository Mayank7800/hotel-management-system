@extends('layouts.design')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Rooms Management</h1>
    <div>
        <a href="{{ route('rooms.availability') }}" class="btn btn-info me-2">
            <i class="fas fa-bed"></i> Room Availability
        </a>
        <a href="{{ route('rooms.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Room
        </a>
    </div>
</div>

<!-- Room Statistics -->
<div class="row mb-4">
    <div class="col-md-2 col-6">
        <div class="card text-white bg-primary">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">{{ $roomStats['total'] }}</h4>
                <small>Total Rooms</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card text-white bg-success">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">{{ $roomStats['available'] }}</h4>
                <small>Available</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card text-white bg-warning">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">{{ $roomStats['occupied'] }}</h4>
                <small>Occupied</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card text-white bg-info">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">{{ $roomStats['cleaning'] }}</h4>
                <small>Cleaning</small>
            </div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card text-white bg-danger">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">{{ $roomStats['maintenance'] }}</h4>
                <small>Maintenance</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">All Rooms</h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search rooms..." id="searchInput">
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
                        <th>Room Number</th>
                        <th>Room Type</th>
                        <th>Price/Night</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Active Bookings</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rooms as $room)
                    <tr>
                        <td>
                            <strong>{{ $room->room_number }}</strong>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $room->roomType->name }}</strong>
                                @if($room->roomType->amenities)
                                <br>
                                <small class="text-muted">
                                    {{ Str::limit($room->roomType->amenities, 50) }}
                                </small>
                                @endif
                            </div>
                        </td>
                        <td>₹{{ number_format($room->roomType->price_per_night, 2) }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $room->roomType->capacity }} guests</span>
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'available' => 'success',
                                    'occupied' => 'warning',
                                    'maintenance' => 'danger',
                                    'cleaning' => 'info'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$room->status] }}">
                                {{ ucfirst($room->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $room->active_bookings > 0 ? 'primary' : 'secondary' }}">
                                {{ $room->active_bookings }} active
                            </span>
                        </td>
                        <td>
                            @if($room->notes)
                            <small class="text-muted" title="{{ $room->notes }}">
                                {{ Str::limit($room->notes, 30) }}
                            </small>
                            @else
                            <span class="text-muted">No notes</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-info" 
                                   title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-warning"
                                   title="Edit Room">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete({{ $room->id }})"
                                        title="Delete Room">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $room->id }}" 
                                      action="{{ route('rooms.destroy', $room) }}" 
                                      method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-door-open fa-3x mb-3"></i>
                            <br>
                            No rooms found. <a href="{{ route('rooms.create') }}">Add your first room</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Room Types Summary -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0 float-start">Room Types Summary</h5>
        <a href="{{ route('room-types.create') }}" class="btn btn-primary float-end">
            <i class="fas fa-plus"></i> Add New Room Type
        </a>
        <div class="clearfix"></div>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($roomTypes as $roomType)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">{{ $roomType->name }}</h6>
                        <p class="card-text text-muted small">{{ $roomType->description }}</p>
                        <div class="d-flex justify-content-between">
                            <span class="text-primary">₹{{ number_format($roomType->price_per_night, 2) }}/night</span>
                            <span class="badge bg-secondary">{{ $roomType->capacity }} guests</span>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">{{ $roomType->rooms_count }} rooms</small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
function confirmDelete(roomId) {
    if (confirm('Are you sure you want to delete this room? This action cannot be undone.')) {
        document.getElementById('delete-form-' + roomId).submit();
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
</script>
@endsection