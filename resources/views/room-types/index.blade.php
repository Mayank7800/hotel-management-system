@extends('layouts.design')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Room Types Management</h1>
    <a href="{{ route('room-types.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Room Type
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">All Room Types</h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search room types..." id="searchInput">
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
                        <th>Room Type</th>
                        <th>Description</th>
                        <th>Price/Night</th>
                        <th>Capacity</th>
                        <th>Rooms</th>
                        <th>Status</th>
                        <th>Amenities</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roomTypes as $roomType)
                    <tr>
                        <td>
                            <strong>{{ $roomType->name }}</strong>
                        </td>
                        <td>
                            @if($roomType->description)
                            <small class="text-muted">{{ Str::limit($roomType->description, 50) }}</small>
                            @else
                            <span class="text-muted">No description</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold text-success">₹{{ number_format($roomType->price_per_night, 2) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $roomType->capacity }} guests</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $roomType->rooms_count > 0 ? 'primary' : 'secondary' }}">
                                {{ $roomType->rooms_count }} rooms
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $roomType->is_active ? 'success' : 'danger' }}">
                                {{ $roomType->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            @if($roomType->amenities)
                            <small class="text-muted" title="{{ $roomType->amenities }}">
                                {{ Str::limit($roomType->amenities, 30) }}
                            </small>
                            @else
                            <span class="text-muted">No amenities</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('room-types.show', $roomType) }}" class="btn btn-sm btn-info" 
                                   title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('room-types.edit', $roomType) }}" class="btn btn-sm btn-warning"
                                   title="Edit Room Type">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('room-types.toggle-status', $roomType) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-{{ $roomType->is_active ? 'secondary' : 'success' }}"
                                            title="{{ $roomType->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="fas fa-{{ $roomType->is_active ? 'pause' : 'play' }}"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete({{ $roomType->id }})"
                                        title="Delete Room Type">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $roomType->id }}" 
                                      action="{{ route('room-types.destroy', $roomType) }}" 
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
                            <i class="fas fa-bed fa-3x mb-3"></i>
                            <br>
                            No room types found. <a href="{{ route('room-types.create') }}">Create your first room type</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
       
    </div>
</div>

<!-- Quick Stats -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">{{ $roomTypes->count() }}</h4>
                <small>Total Types</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">{{ $roomTypes->where('is_active', true)->count() }}</h4>
                <small>Active Types</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">{{ $roomTypes->sum('rooms_count') }}</h4>
                <small>Total Rooms</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body text-center p-3">
                <h4 class="mb-0">₹{{ number_format($roomTypes->avg('price_per_night'), 2) }}</h4>
                <small>Avg. Price/Night</small>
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