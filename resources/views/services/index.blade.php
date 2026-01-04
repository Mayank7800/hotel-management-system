@extends('layouts.design')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Services Management</h1>
    <div>
        <a href="{{ route('services.report') }}" class="btn btn-info me-2">
            <i class="fas fa-chart-bar"></i> Usage Report
        </a>
        <a href="{{ route('services.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Service
        </a>
    </div>
</div>

<div class="row">
    @foreach($serviceTypes as $typeKey => $typeName)
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header bg-{{ $typeKey == 'food' ? 'primary' : ($typeKey == 'spa' ? 'success' : ($typeKey == 'laundry' ? 'warning' : ($typeKey == 'transport' ? 'info' : 'secondary'))) }} text-white">
                <h5 class="mb-0">
                    <i class="fas fa-{{ $typeKey == 'food' ? 'utensils' : ($typeKey == 'spa' ? 'spa' : ($typeKey == 'laundry' ? 'tshirt' : ($typeKey == 'transport' ? 'car' : 'concierge-bell'))) }} me-2"></i>
                    {{ $typeName }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @php
                        $typeServices = $services->where('type', $typeKey);
                    @endphp
                    
                    @forelse($typeServices as $service)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 service-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title">{{ $service->name }}</h5>
                                    <span class="badge bg-{{ $service->is_available ? 'success' : 'danger' }}">
                                        {{ $service->is_available ? 'Available' : 'Unavailable' }}
                                    </span>
                                </div>
                                
                                <p class="card-text text-muted small">
                                    {{ Str::limit($service->description, 100) }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="h5 text-primary mb-0">₹{{ number_format($service->price, 2) }}</span>
                                    <small class="text-muted">Per service</small>
                                </div>
                                
                                <div class="service-stats">
                                    <small class="text-muted">
                                        <i class="fas fa-chart-line me-1"></i>
                                        Used in {{ $service->bookings_count ?? 0 }} bookings
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group w-100" role="group">
                                    <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('services.toggle-availability', $service) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-{{ $service->is_available ? 'warning' : 'success' }}"
                                                title="{{ $service->is_available ? 'Disable Service' : 'Enable Service' }}">
                                            <i class="fas fa-{{ $service->is_available ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="confirmDelete({{ $service->id }})">
                                        <i class="fas fa-trash"></i>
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
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-concierge-bell fa-3x mb-3"></i>
                            <p>No {{ strtolower($typeName) }} available.</p>
                            <a href="{{ route('services.create') }}?type={{ $typeKey }}" class="btn btn-sm btn-outline-primary">
                                Add {{ $typeName }}
                            </a>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
 
<style>
.service-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    border: 1px solid #e9ecef;
}

.service-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.service-stats {
    border-top: 1px solid #f8f9fa;
    padding-top: 10px;
    margin-top: 10px;
}
</style>
 
<script>
function confirmDelete(serviceId) {
    if (confirm('Are you sure you want to delete this service? This action cannot be undone.')) {
        document.getElementById('delete-form-' + serviceId).submit();
    }
}

// Add search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'form-control mb-3';
    searchInput.placeholder = 'Search services by name or description...';
    
    const cardHeader = document.querySelector('.card-header');
    cardHeader.parentNode.insertBefore(searchInput, cardHeader.nextSibling);
    
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const serviceCards = document.querySelectorAll('.service-card');
        
        serviceCards.forEach(card => {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
});
</script>
@endsection