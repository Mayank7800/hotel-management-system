@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit Room Type: {{ $roomType->name }}</h4>
                    <a href="{{ route('room-types.show', $roomType) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-arrow-left"></i> Back to Room Type
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('room-types.update', $roomType) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-info-circle me-2"></i>Basic Information
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Room Type Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" 
                                           value="{{ old('name', $roomType->name) }}" 
                                           placeholder="e.g., Deluxe Suite, Standard Room" required>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" 
                                               id="is_active" name="is_active" 
                                               value="1" {{ old('is_active', $roomType->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Room Type is active
                                        </label>
                                    </div>
                                    <small class="text-muted">Inactive types won't appear in room creation</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" 
                                      rows="3" placeholder="Describe this room type...">{{ old('description', $roomType->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Pricing & Capacity -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-tag me-2"></i>Pricing & Capacity
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price_per_night" class="form-label">Price per Night *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" class="form-control @error('price_per_night') is-invalid @enderror" 
                                               id="price_per_night" name="price_per_night" 
                                               value="{{ old('price_per_night', $roomType->price_per_night) }}" 
                                               min="0" step="0.01" 
                                               placeholder="0.00" required>
                                        @error('price_per_night')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="text-muted">Base price for one night stay</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="capacity" class="form-label">Capacity *</label>
                                    <select class="form-select @error('capacity') is-invalid @enderror" 
                                            id="capacity" name="capacity" required>
                                        <option value="">Select Capacity</option>
                                        @for($i = 1; $i <= 10; $i++)
                                        <option value="{{ $i }}" {{ old('capacity', $roomType->capacity) == $i ? 'selected' : '' }}>
                                            {{ $i }} guest{{ $i > 1 ? 's' : '' }}
                                        </option>
                                        @endfor
                                    </select>
                                    @error('capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Maximum number of guests</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amenities -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-star me-2"></i>Amenities & Features
                        </h5>
                        
                        <div class="mb-3">
                            <label for="amenities" class="form-label">Amenities</label>
                            <textarea class="form-control @error('amenities') is-invalid @enderror" 
                                      id="amenities" name="amenities" 
                                      rows="3" placeholder="List amenities separated by commas...">{{ old('amenities', $roomType->amenities) }}</textarea>
                            @error('amenities')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Separate amenities with commas (e.g., WiFi, TV, Air Conditioning, Mini Bar)
                            </small>
                        </div>

                        <!-- Common Amenities Quick Select -->
                        <div class="mb-3">
                            <label class="form-label">Quick Select Common Amenities:</label>
                            <div class="d-flex flex-wrap gap-2">
                                @php
                                    $commonAmenities = ['WiFi', 'TV', 'Air Conditioning', 'Mini Bar', 'Safe', 'Hair Dryer', 'Coffee Maker', 'Iron', 'Desk', 'Balcony'];
                                    $currentAmenities = $roomType->amenities ? array_map('trim', explode(',', $roomType->amenities)) : [];
                                @endphp
                                @foreach($commonAmenities as $amenity)
                                <button type="button" class="btn btn-sm btn-outline-secondary amenity-btn" 
                                        data-amenity="{{ $amenity }}"
                                        onclick="addAmenity('{{ $amenity }}')">
                                    {{ $amenity }}
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Current Statistics -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-chart-bar me-2"></i>Current Statistics
                        </h5>
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <div class="text-primary fw-bold">{{ $roomType->rooms_count ?? 0 }}</div>
                                    <small class="text-muted">Total Rooms</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <div class="text-success fw-bold">₹{{ number_format($roomType->price_per_night, 2) }}</div>
                                    <small class="text-muted">Current Price</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <div class="text-info fw-bold">
                                        {{ $roomType->is_active ? 'Active' : 'Inactive' }}
                                    </div>
                                    <small class="text-muted">Status</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('room-types.show', $roomType) }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Room Type
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

 
<script>
function addAmenity(amenity) {
    const amenitiesTextarea = document.getElementById('amenities');
    const currentValue = amenitiesTextarea.value.trim();
    const amenities = currentValue ? currentValue.split(',').map(a => a.trim()) : [];
    
    // Check if amenity already exists
    if (!amenities.includes(amenity)) {
        if (currentValue) {
            amenitiesTextarea.value = currentValue + ', ' + amenity;
        } else {
            amenitiesTextarea.value = amenity;
        }
    }
}

// Highlight already selected amenities
document.addEventListener('DOMContentLoaded', function() {
    const currentAmenities = @json($currentAmenities);
    const amenityButtons = document.querySelectorAll('.amenity-btn');
    
    amenityButtons.forEach(button => {
        const amenity = button.getAttribute('data-amenity');
        if (currentAmenities.includes(amenity)) {
            button.classList.remove('btn-outline-secondary');
            button.classList.add('btn-primary');
        }
    });
});

// Update button styles when amenities are manually changed
document.getElementById('amenities').addEventListener('input', function() {
    const currentAmenities = this.value.split(',').map(a => a.trim()).filter(a => a);
    const amenityButtons = document.querySelectorAll('.amenity-btn');
    
    amenityButtons.forEach(button => {
        const amenity = button.getAttribute('data-amenity');
        if (currentAmenities.includes(amenity)) {
            button.classList.remove('btn-outline-secondary');
            button.classList.add('btn-primary');
        } else {
            button.classList.remove('btn-primary');
            button.classList.add('btn-outline-secondary');
        }
    });
});
</script>
@endsection