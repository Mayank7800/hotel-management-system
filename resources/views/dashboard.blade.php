@extends('layouts.design')

@section('content')
<!-- Welcome Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="welcome-card bg-gradient-primary text-white rounded-3 p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-1">Welcome to Hotel Management System</h2>
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-calendar-day me-2"></i>
                        Today is {{ now()->format('l, F j, Y') }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="current-time display-6 fw-bold">
                        {{ now()->format('h:i A') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-muted text-uppercase small">Total Rooms</h6>
                        <h3 class="mb-0 fw-bold text-primary">{{ $totalRooms }}</h3>
                        <small class="text-muted">
                            <span class="text-success">
                                <i class="fas fa-arrow-up me-1"></i>
                                {{ $availableRooms }} available
                            </span>
                        </small>
                    </div>
                    <div class="icon-circle bg-primary text-white">
                        <i class="fas fa-door-open fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-muted text-uppercase small">Available Rooms</h6>
                        <h3 class="mb-0 fw-bold text-success">{{ $availableRooms }}</h3>
                        <small class="text-muted">
                            @if($totalRooms > 0)
                                {{ number_format(($availableRooms / $totalRooms) * 100, 1) }}% of total
                            @else
                                0% of total
                            @endif
                        </small>
                    </div>
                    <div class="icon-circle bg-success text-white">
                        <i class="fas fa-bed fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-muted text-uppercase small">Occupied Rooms</h6>
                        <h3 class="mb-0 fw-bold text-warning">{{ $occupiedRooms }}</h3>
                        <small class="text-muted">
                            @if($totalRooms > 0)
                                Occupancy rate: {{ number_format(($occupiedRooms / $totalRooms) * 100, 1) }}%
                            @else
                                Occupancy rate: 0%
                            @endif
                        </small>
                    </div>
                    <div class="icon-circle bg-warning text-white">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-muted text-uppercase small">Total Guests</h6>
                        <h3 class="mb-0 fw-bold text-info">{{ $totalGuests }}</h3>
                        <small class="text-muted">
                            <i class="fas fa-user-check me-1"></i>
                            {{ $todayCheckIns }} checked in today
                        </small>
                    </div>
                    <div class="icon-circle bg-info text-white">
                        <i class="fas fa-user-friends fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Row -->
<div class="row">
    <!-- Recent Bookings Section -->
    <div class="col-xl-8 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-check text-primary me-2"></i>
                        Recent Bookings
                    </h5>
                    <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-primary">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 ps-4">Guest</th>
                                <th class="border-0">Room</th>
                                <th class="border-0">Check In</th>
                                <th class="border-0">Check Out</th>
                                <th class="border-0">Status</th>
                                <th class="border-0 pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBookings as $booking)
                            <tr class="booking-row">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle-sm bg-light text-dark me-3">
                                            {{ substr($booking->guest->first_name, 0, 1) }}{{ substr($booking->guest->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <strong>{{ $booking->guest->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $booking->guest->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $booking->room->room_number }}
                                    </span>
                                    <br>
                                    <small class="text-muted">{{ $booking->room->roomType->name }}</small>
                                </td>
                                <td>
                                    <strong>{{ $booking->check_in_date->format('M d, Y') }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $booking->check_in_date->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <strong>{{ $booking->check_out_date->format('M d, Y') }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $booking->check_out_date->diffForHumans() }}</small>
                                </td>
                                <td>
                                    @php
                                        $statusConfig = [
                                            'confirmed' => ['color' => 'warning', 'icon' => 'clock'],
                                            'checked_in' => ['color' => 'success', 'icon' => 'check-circle'],
                                            'checked_out' => ['color' => 'info', 'icon' => 'sign-out-alt'],
                                            'cancelled' => ['color' => 'danger', 'icon' => 'times-circle']
                                        ];
                                        $config = $statusConfig[$booking->status] ?? $statusConfig['confirmed'];
                                    @endphp
                                    <span class="badge bg-{{ $config['color'] }} d-flex align-items-center w-fit">
                                        <i class="fas fa-{{ $config['icon'] }} me-1"></i>
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td class="pe-4">
                                    <a href="{{ route('bookings.show', $booking) }}" 
                                       class="btn btn-sm btn-outline-primary rounded-pill">
                                        View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Recent Bookings</h5>
                                        <p class="text-muted mb-3">No bookings have been made recently.</p>
                                        <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>Create First Booking
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sidebar -->
    <div class="col-xl-4">
        <!-- Today's Activities -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-day text-success me-2"></i>
                    Today's Activities
                </h5>
            </div>
            <div class="card-body">
                <div class="activity-list">
                    <div class="activity-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="activity-icon bg-success text-white rounded-circle me-3">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Check-ins</h6>
                            <p class="mb-0 text-muted">{{ $todayCheckIns }} scheduled for today</p>
                        </div>
                        <div class="activity-count bg-success text-white rounded-pill px-3 py-1">
                            {{ $todayCheckIns }}
                        </div>
                    </div>
                    
                    <div class="activity-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="activity-icon bg-info text-white rounded-circle me-3">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Check-outs</h6>
                            <p class="mb-0 text-muted">{{ $todayCheckOuts }} scheduled for today</p>
                        </div>
                        <div class="activity-count bg-info text-white rounded-pill px-3 py-1">
                            {{ $todayCheckOuts }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt text-warning me-2"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('bookings.create') }}" class="btn btn-primary w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center">
                            <i class="fas fa-plus-circle fa-2x mb-2"></i>
                            <span>New Booking</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('guests.create') }}" class="btn btn-success w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center">
                            <i class="fas fa-user-plus fa-2x mb-2"></i>
                            <span>Add Guest</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('rooms.create') }}" class="btn btn-info w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center">
                            <i class="fas fa-door-closed fa-2x mb-2"></i>
                            <span>Add Room</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('rooms.availability') }}" class="btn btn-warning w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center">
                            <i class="fas fa-bed fa-2x mb-2"></i>
                            <span>Availability</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-heartbeat text-danger me-2"></i>
                    System Status
                </h5>
            </div>
            <div class="card-body">
                <div class="system-status">
                    @php
                        $maintenanceRooms = \App\Models\Room::where('status', 'maintenance')->count();
                        $cleaningRooms = \App\Models\Room::where('status', 'cleaning')->count();
                    @endphp
                    <div class="status-item d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Maintenance Rooms</span>
                        <span class="badge bg-{{ $maintenanceRooms > 0 ? 'danger' : 'success' }}">
                            {{ $maintenanceRooms }}
                        </span>
                    </div>
                    <div class="status-item d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Cleaning Rooms</span>
                        <span class="badge bg-{{ $cleaningRooms > 0 ? 'warning' : 'success' }}">
                            {{ $cleaningRooms }}
                        </span>
                    </div>
                    <div class="status-item d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Active Services</span>
                        <span class="badge bg-success">
                            {{ \App\Models\Service::where('is_available', true)->count() }}
                        </span>
                    </div>
                    <div class="status-item d-flex justify-content-between align-items-center">
                        <span class="text-muted">System Uptime</span>
                        <span class="badge bg-success">100%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


 
<style>
/* Custom CSS for enhanced dashboard */

.welcome-card {
    background: linear-gradient(135deg, #3357fcff 0%, #8929e9ff 100%);
}

.stat-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    border-left: 4px solid transparent;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
}

.stat-card:nth-child(1) { border-left-color: #007bff; }
.stat-card:nth-child(2) { border-left-color: #28a745; }
.stat-card:nth-child(3) { border-left-color: #ffc107; }
.stat-card:nth-child(4) { border-left-color: #17a2b8; }

.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar-circle-sm {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}

.booking-row:hover {
    background-color: #f8f9fa;
}

.activity-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.activity-count {
    font-weight: bold;
    font-size: 14px;
}

.w-fit {
    width: fit-content;
}

.empty-state {
    padding: 2rem 1rem;
}

.system-status .status-item {
    padding: 8px 0;
    border-bottom: 1px solid #f8f9fa;
}

.system-status .status-item:last-child {
    border-bottom: none;
}

/* Custom badge styles */
.badge {
    font-size: 0.75em;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .welcome-card .display-6 {
        font-size: 1.5rem;
    }
    
    .icon-circle {
        width: 50px;
        height: 50px;
    }
    
    .icon-circle i {
        font-size: 1rem !important;
    }
}

/* Animation for current time */
.current-time {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.8; }
    100% { opacity: 1; }
}

/* Smooth transitions */
.card, .btn, .badge {
    transition: all 0.3s ease;
}

/* Custom button styles */
.btn-outline-primary.rounded-pill {
    border-radius: 50px !important;
    padding: 0.25rem 1rem;
}

/* Table enhancements */
.table > :not(caption) > * > * {
    padding: 0.75rem 0.5rem;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}
</style>
 
<script>
// Update current time every minute
function updateCurrentTime() {
    const now = new Date();
    const timeString = now.toLocaleString('en-US', {
        hour: 'numeric',
        minute: 'numeric',
        hour12: true
    });
    document.querySelector('.current-time').textContent = timeString;
}

// Initial call
updateCurrentTime();

// Update every minute
setInterval(updateCurrentTime, 60000);

// Add hover effects to cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.stat-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endsection