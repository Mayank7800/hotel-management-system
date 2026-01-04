@extends('layouts.design')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Room Availability</h1>
        <p class="text-muted mb-0">Real-time overview of room status and availability</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Rooms
        </a>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> New Booking
        </a>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-0 bg-primary text-white">
            <div class="card-body text-center p-3">
                <h4 class="mb-1">{{ $roomStats['total'] }}</h4>
                <small>Total Rooms</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-0 bg-success text-white">
            <div class="card-body text-center p-3">
                <h4 class="mb-1">{{ $roomStats['available'] }}</h4>
                <small>Available</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-0 bg-warning text-white">
            <div class="card-body text-center p-3">
                <h4 class="mb-1">{{ $roomStats['occupied'] }}</h4>
                <small>Occupied</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-0 bg-info text-white">
            <div class="card-body text-center p-3">
                <h4 class="mb-1">{{ $roomStats['cleaning'] }}</h4>
                <small>Cleaning</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-0 bg-danger text-white">
            <div class="card-body text-center p-3">
                <h4 class="mb-1">{{ $roomStats['maintenance'] }}</h4>
                <small>Maintenance</small>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card border-0 bg-secondary text-white">
            <div class="card-body text-center p-3">
                <h4 class="mb-1">{{ number_format($occupancyRate, 1) }}%</h4>
                <small>Occupancy Rate</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Available Rooms by Type -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bed text-primary me-2"></i>
                    Available Rooms by Type
                </h5>
            </div>
            <div class="card-body">
                @forelse($roomTypes as $roomType)
                <div class="room-type-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-1">{{ $roomType->name }}</h6>
                            <p class="text-muted mb-0 small">{{ $roomType->description }}</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary fs-6">
                                {{ $roomType->rooms->count() }} available
                            </span>
                            <div class="text-muted small">
                                ${{ number_format($roomType->price_per_night, 2) }}/night
                            </div>
                        </div>
                    </div>

                    @if($roomType->rooms->count() > 0)
                    <div class="row g-2">
                        @foreach($roomType->rooms as $room)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="room-card border rounded p-3 text-center position-relative">
                                <div class="room-number h5 mb-2 text-primary">{{ $room->room_number }}</div>
                                
                                @if($room->active_bookings > 0)
                                <span class="position-absolute top-0 start-0 translate-middle badge bg-warning">
                                    {{ $room->active_bookings }}
                                </span>
                                @endif

                                <div class="room-status">
                                    <span class="badge bg-success">Available</span>
                                </div>
                                
                                @if($room->notes)
                                <div class="room-notes mt-2">
                                    <small class="text-muted" title="{{ $room->notes }}">
                                        <i class="fas fa-sticky-note me-1"></i>
                                        {{ Str::limit($room->notes, 20) }}
                                    </small>
                                </div>
                                @endif

                                <div class="room-actions mt-3">
                                    <a href="{{ route('bookings.create') }}?room_id={{ $room->id }}" 
                                       class="btn btn-sm btn-primary w-100">
                                        <i class="fas fa-calendar-plus me-1"></i> Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4 bg-light rounded">
                        <i class="fas fa-bed fa-2x text-muted mb-3"></i>
                        <p class="text-muted mb-0">No available rooms of this type</p>
                    </div>
                    @endif

                    @if($roomType->amenities)
                    <div class="amenities mt-2">
                        <small class="text-muted">
                            <strong>Amenities:</strong>
                            @foreach(explode(',', $roomType->amenities) as $amenity)
                            <span class="badge bg-light text-dark ms-1">{{ trim($amenity) }}</span>
                            @endforeach
                        </small>
                    </div>
                    @endif
                </div>
                @if(!$loop->last)
                <hr>
                @endif
                @empty
                <div class="text-center py-5">
                    <i class="fas fa-bed fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Room Types Found</h5>
                    <p class="text-muted">Start by creating your first room type.</p>
                    <a href="{{ route('room-types.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Room Type
                    </a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions & Filters -->
    <div class="col-lg-4">
        <!-- Quick Booking -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt text-warning me-2"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                        <i class="fas fa-calendar-plus me-2"></i> New Booking
                    </a>
                    <a href="{{ route('rooms.create') }}" class="btn btn-outline-primary">
                        <i class="fas fa-door-open me-2"></i> Add New Room
                    </a>
                    <a href="{{ route('rooms.maintenance') }}" class="btn btn-outline-warning">
                        <i class="fas fa-tools me-2"></i> Maintenance Rooms
                    </a>
                </div>
            </div>
        </div>

        <!-- Room Status Overview -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie text-info me-2"></i>
                    Room Status Overview
                </h5>
            </div>
            <div class="card-body">
                <div class="status-overview">
                    @php
                        $statuses = [
                            'available' => ['count' => $roomStats['available'], 'color' => 'success', 'icon' => 'bed'],
                            'occupied' => ['count' => $roomStats['occupied'], 'color' => 'warning', 'icon' => 'users'],
                            'cleaning' => ['count' => $roomStats['cleaning'], 'color' => 'info', 'icon' => 'broom'],
                            'maintenance' => ['count' => $roomStats['maintenance'], 'color' => 'danger', 'icon' => 'tools'],
                        ];
                    @endphp
                    
                    @foreach($statuses as $status => $data)
                    <div class="status-item d-flex justify-content-between align-items-center mb-3 p-2 rounded">
                        <div class="d-flex align-items-center">
                            <div class="status-icon bg-{{ $data['color'] }} text-white rounded-circle me-3">
                                <i class="fas fa-{{ $data['icon'] }}"></i>
                            </div>
                            <div>
                                <span class="text-capitalize">{{ $status }}</span>
                                <div class="text-muted small">
                                    {{ number_format(($data['count'] / $roomStats['total']) * 100, 1) }}% of total
                                </div>
                            </div>
                        </div>
                        <span class="badge bg-{{ $data['color'] }} fs-6">{{ $data['count'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Available Room Types Summary -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list text-success me-2"></i>
                    Room Types Summary
                </h5>
            </div>
            <div class="card-body">
                <div class="room-types-summary">
                    @foreach($roomTypes as $roomType)
                    <div class="room-type-summary d-flex justify-content-between align-items-center mb-2 p-2 rounded">
                        <div>
                            <strong class="d-block">{{ $roomType->name }}</strong>
                            <small class="text-muted">
                                {{ $roomType->rooms->count() }} available
                            </small>
                        </div>
                        <div class="text-end">
                            <div class="text-success fw-bold">
                                ${{ number_format($roomType->price_per_night, 2) }}
                            </div>
                            <small class="text-muted">per night</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.room-card {
    transition: all 0.3s ease;
    background: white;
    border: 1px solid #e9ecef !important;
}

.room-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-color: #007bff !important;
}

.room-type-card {
    padding: 1rem;
    border-radius: 10px;
    background: #f8f9fa;
}

.status-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.room-type-summary {
    transition: background-color 0.2s ease;
}

.room-type-summary:hover {
    background-color: #f8f9fa;
}

.status-item {
    transition: background-color 0.2s ease;
}

.status-item:hover {
    background-color: #f8f9fa;
}

.amenities .badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
}

.room-notes {
    font-size: 0.8rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .room-card {
        margin-bottom: 1rem;
    }
    
    .room-type-card {
        padding: 0.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add click animation to room cards
    const roomCards = document.querySelectorAll('.room-card');
    roomCards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    // Auto-refresh availability every 30 seconds
    setInterval(() => {
        console.log('Refreshing room availability...');
        // You can implement AJAX refresh here if needed
    }, 30000);
});
</script>
@endpush