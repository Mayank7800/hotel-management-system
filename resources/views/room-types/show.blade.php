@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Room Type: {{ $roomType->name }}</h4>
                    <div class="btn-group">
                        <a href="{{ route('room-types.edit', $roomType) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('rooms.create') }}?room_type_id={{ $roomType->id }}" 
                           class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Room
                        </a>
                        <a href="{{ route('room-types.index') }}" class="btn btn-info">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h2 class="text-primary">{{ $roomType->name }}</h2>
                        <p class="lead">{{ $roomType->description }}</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="border rounded p-3 text-center mb-3">
                                    <h3 class="text-success mb-1">₹{{ number_format($roomType->price_per_night, 2) }}</h3>
                                    <small class="text-muted">Price per night</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 text-center mb-3">
                                    <h3 class="text-info mb-1">{{ $roomType->capacity }}</h3>
                                    <small class="text-muted">Guest capacity</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Amenities -->
                        @if($roomType->amenities)
                        <div class="mt-4">
                            <h5>Amenities & Features</h5>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(explode(',', $roomType->amenities) as $amenity)
                                <span class="badge bg-primary text-white p-2">{{ trim($amenity) }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 100px; height: 100px;">
                                <i class="fas fa-bed text-white fa-3x"></i>
                            </div>
                            
                            <div class="mb-3">
                                <span class="badge bg-{{ $roomType->is_active ? 'success' : 'danger' }} fs-6">
                                    <i class="fas fa-{{ $roomType->is_active ? 'check' : 'times' }} me-1"></i>
                                    {{ $roomType->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            
                            <div class="mb-3">
                                <span class="badge bg-info fs-6">
                                    {{ $roomType->rooms_count }} rooms
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rooms of this Type -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Rooms of This Type ({{ $roomType->rooms_count }})</h5>
            </div>
            <div class="card-body">
                @if($roomType->rooms->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Room Number</th>
                                <th>Status</th>
                                <th>Active Bookings</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roomType->rooms as $room)
                            <tr>
                                <td>
                                    <strong>{{ $room->room_number }}</strong>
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
                                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center text-muted py-4">
                    <i class="fas fa-door-open fa-3x mb-3"></i>
                    <p>No rooms of this type yet.</p>
                    <a href="{{ route('rooms.create') }}?room_type_id={{ $roomType->id }}" 
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Room
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Quick Stats -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Room Type Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-primary mb-1">{{ $roomType->rooms_count }}</h4>
                            <small class="text-muted">Total Rooms</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <h4 class="text-success mb-1">{{ $availableRooms }}</h4>
                            <small class="text-muted">Available</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h4 class="text-warning mb-1">{{ $occupiedRooms }}</h4>
                            <small class="text-muted">Occupied</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h4 class="text-info mb-1">
                                {{ $roomType->rooms_count - $availableRooms - $occupiedRooms }}
                            </h4>
                            <small class="text-muted">Other Status</small>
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
                    <a href="{{ route('room-types.edit', $roomType) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Room Type
                    </a>
                    <a href="{{ route('rooms.create') }}?room_type_id={{ $roomType->id }}" 
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Room
                    </a>
                    <form action="{{ route('room-types.toggle-status', $roomType) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-{{ $roomType->is_active ? 'secondary' : 'success' }} w-100">
                            <i class="fas fa-{{ $roomType->is_active ? 'pause' : 'play' }}"></i>
                            {{ $roomType->is_active ? 'Deactivate' : 'Activate' }} Type
                        </button>
                    </form>
                    <button class="btn btn-outline-danger" 
                            onclick="confirmDelete({{ $roomType->id }})">
                        <i class="fas fa-trash"></i> Delete Room Type
                    </button>
                    <form id="delete-form-{{ $roomType->id }}" 
                          action="{{ route('room-types.destroy', $roomType) }}" 
                          method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

        <!-- Room Type Details -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Room Type Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Created:</th>
                        <td>{{ $roomType->created_at->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td>{{ $roomType->updated_at->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Base Price:</th>
                        <td>₹{{ number_format($roomType->price_per_night, 2) }}/night</td>
                    </tr>
                    <tr>
                        <th>Capacity:</th>
                        <td>{{ $roomType->capacity }} guests</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-{{ $roomType->is_active ? 'success' : 'danger' }}">
                                {{ $roomType->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

 
<script>
function confirmDelete(roomTypeId) {
    if (confirm('Are you sure you want to delete this room type? This action cannot be undone.')) {
        document.getElementById('delete-form-' + roomTypeId).submit();
    }
}
</script>
@endsection