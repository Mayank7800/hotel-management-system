@extends('layouts.design')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Maintenance Rooms</h1>
        <p class="text-muted mb-0">Rooms currently under maintenance</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('rooms.availability') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Availability
        </a>
        <a href="{{ route('rooms.index') }}" class="btn btn-primary">
            <i class="fas fa-door-open me-2"></i> All Rooms
        </a>
    </div>
</div>

<!-- Maintenance Stats -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-0 bg-danger text-white">
            <div class="card-body text-center p-3">
                <h4 class="mb-1">{{ $maintenanceStats['total'] }}</h4>
                <small>Total in Maintenance</small>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 bg-warning text-white">
            <div class="card-body text-center p-3">
                <h4 class="mb-1">{{ $maintenanceStats['with_bookings'] }}</h4>
                <small>With Active Bookings</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0">
            <i class="fas fa-tools text-danger me-2"></i>
            Maintenance Rooms List
        </h5>
    </div>
    <div class="card-body">
        @if($maintenanceRooms->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Room Number</th>
                        <th>Room Type</th>
                        <th>Price/Night</th>
                        <th>Active Bookings</th>
                        <th>Notes</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($maintenanceRooms as $room)
                    <tr>
                        <td>
                            <strong>{{ $room->room_number }}</strong>
                        </td>
                        <td>{{ $room->roomType->name }}</td>
                        <td>${{ number_format($room->roomType->price_per_night, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $room->bookings->count() > 0 ? 'warning' : 'success' }}">
                                {{ $room->bookings->count() }}
                            </span>
                        </td>
                        <td>
                            @if($room->notes)
                            <small class="text-muted">{{ Str::limit($room->notes, 30) }}</small>
                            @else
                            <span class="text-muted">No notes</span>
                            @endif
                        </td>
                        <td>{{ $room->updated_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-tools fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No Rooms in Maintenance</h5>
            <p class="text-muted">All rooms are currently operational.</p>
        </div>
        @endif
    </div>
</div>
@endsection