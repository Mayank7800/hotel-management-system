@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Service Details</h4>
                    <div class="btn-group">
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('services.toggle-availability', $service) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-{{ $service->is_available ? 'secondary' : 'success' }}">
                                <i class="fas fa-{{ $service->is_available ? 'pause' : 'play' }}"></i>
                                {{ $service->is_available ? 'Disable' : 'Enable' }}
                            </button>
                        </form>
                        <a href="{{ route('services.index') }}" class="btn btn-info">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h2 class="text-primary">{{ $service->name }}</h2>
                        <p class="lead">{{ $service->description }}</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="border rounded p-3 text-center mb-3">
                                    <h3 class="text-success mb-1">₹{{ number_format($service->price, 2) }}</h3>
                                    <small class="text-muted">Price per service</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 text-center mb-3">
                                    <h3 class="text-info mb-1">{{ $totalUsage }}</h3>
                                    <small class="text-muted">Total Times Used</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="border rounded p-3 text-center bg-light">
                                    <h4 class="text-primary mb-1">₹{{ number_format($totalRevenue, 2) }}</h4>
                                    <small class="text-muted">Total Revenue Generated</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="text-center">
                            @php
                                $typeIcons = [
                                    'food' => ['icon' => 'utensils', 'color' => 'primary'],
                                    'spa' => ['icon' => 'spa', 'color' => 'success'],
                                    'laundry' => ['icon' => 'tshirt', 'color' => 'warning'],
                                    'transport' => ['icon' => 'car', 'color' => 'info'],
                                    'other' => ['icon' => 'concierge-bell', 'color' => 'secondary']
                                ];
                                $icon = $typeIcons[$service->type] ?? $typeIcons['other'];
                            @endphp
                            
                            <div class="bg-{{ $icon['color'] }} rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 100px; height: 100px;">
                                <i class="fas fa-{{ $icon['icon'] }} text-white fa-3x"></i>
                            </div>
                            
                            <div>
                                <span class="badge bg-{{ $icon['color'] }} fs-6">
                                    {{ $serviceTypes[$service->type] ?? 'Other Service' }}
                                </span>
                            </div>
                            
                            <div class="mt-3">
                                <span class="badge bg-{{ $service->is_available ? 'success' : 'danger' }} fs-6">
                                    <i class="fas fa-{{ $service->is_available ? 'check' : 'times' }} me-1"></i>
                                    {{ $service->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Usage -->
        @if($recentBookings->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Usage</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Date</th>
                                <th>Quantity</th>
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
                                <td>{{ $booking->room->room_number }}</td>
                                <td>{{ $booking->created_at->format('M d, Y') }}</td>
                                <td>{{ $booking->pivot->quantity }}</td>
                                <td>₹{{ number_format($booking->pivot->price * $booking->pivot->quantity, 2) }}</td>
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
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Service
                    </a>
                    <form action="{{ route('services.toggle-availability', $service) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-{{ $service->is_available ? 'secondary' : 'success' }} w-100">
                            <i class="fas fa-{{ $service->is_available ? 'pause' : 'play' }}"></i>
                            {{ $service->is_available ? 'Disable Service' : 'Enable Service' }}
                        </button>
                    </form>
                    <button class="btn btn-outline-danger" 
                            onclick="confirmDelete({{ $service->id }})">
                        <i class="fas fa-trash"></i> Delete Service
                    </button>
                    <form id="delete-form-{{ $service->id }}" 
                          action="{{ route('services.destroy', $service) }}" 
                          method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Service Statistics -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Service Statistics</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Created:</strong> 
                    {{ $service->created_at->format('M d, Y') }}
                </div>
                <div class="mb-3">
                    <strong>Last Updated:</strong> 
                    {{ $service->updated_at->format('M d, Y') }}
                </div>
                <div class="mb-3">
                    <strong>Total Usage:</strong> 
                    <span class="badge bg-info">{{ $totalUsage }} times</span>
                </div>
                <div class="mb-3">
                    <strong>Total Revenue:</strong> 
                    <span class="badge bg-success">₹{{ number_format($totalRevenue, 2) }}</span>
                </div>
                <div class="mb-3">
                    <strong>Average per Booking:</strong> 
                    <span class="badge bg-primary">
                        ₹{{ $totalUsage > 0 ? number_format($totalRevenue / $totalUsage, 2) : '0.00' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
 
<script>
function confirmDelete(serviceId) {
    if (confirm('Are you sure you want to delete this service? This action cannot be undone.')) {
        document.getElementById('delete-form-' + serviceId).submit();
    }
}
</script>
@endsection