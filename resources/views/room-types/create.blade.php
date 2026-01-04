@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Create New Room Type</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('room-types.store') }}" method="POST">
                    @csrf
                    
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
                                           value="{{ old('name') }}" 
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
                                               value="1" {{ old('is_active', true) ? 'checked' : '' }}>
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
                                      rows="3" placeholder="Describe this room type...">{{ old('description') }}</textarea>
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
                                               value="{{ old('price_per_night') }}" 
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
                                        <option value="{{ $i }}" {{ old('capacity') == $i ? 'selected' : '' }}>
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
                                      rows="3" placeholder="List amenities separated by commas...">{{ old('amenities') }}</textarea>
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

                    <!-- Preview Section -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-eye me-2"></i>Room Type Preview
                        </h5>
                        <div class="border rounded p-4 bg-light">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4 id="previewName" class="text-primary">Room Type Name</h4>
                                    <p id="previewDescription" class="text-muted">Description will appear here...</p>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <strong>Price per Night:</strong> 
                                            ₹<span id="previewPrice">0.00</span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Capacity:</strong> 
                                            <span id="previewCapacity">0</span> guests
                                        </div>
                                    </div>
                                    
                                    <div id="previewAmenities">
                                        <strong>Amenities:</strong>
                                        <div class="mt-1">
                                            <span class="text-muted">No amenities selected</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                         style="width: 80px; height: 80px;">
                                        <i class="fas fa-bed text-white fa-2x"></i>
                                    </div>
                                    <div>
                                        <span id="previewStatus" class="badge bg-success">Active</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('room-types.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Room Type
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
        updatePreview();
    }
}

function updatePreview() {
    // Update name
    const nameInput = document.getElementById('name');
    document.getElementById('previewName').textContent = nameInput.value || 'Room Type Name';
    
    // Update description
    const descriptionInput = document.getElementById('description');
    document.getElementById('previewDescription').textContent = descriptionInput.value || 'Description will appear here...';
    
    // Update price
    const priceInput = document.getElementById('price_per_night');
    document.getElementById('previewPrice').textContent = priceInput.value ? parseFloat(priceInput.value).toFixed(2) : '0.00';
    
    // Update capacity
    const capacitySelect = document.getElementById('capacity');
    document.getElementById('previewCapacity').textContent = capacitySelect.value || '0';
    
    // Update amenities
    const amenitiesInput = document.getElementById('amenities');
    const amenitiesElement = document.getElementById('previewAmenities');
    if (amenitiesInput.value.trim()) {
        const amenities = amenitiesInput.value.split(',').map(a => a.trim()).filter(a => a);
        amenitiesElement.innerHTML = '<strong>Amenities:</strong><div class="mt-1">' +
            amenities.map(amenity => 
                `<span class="badge bg-light text-dark me-1 mb-1">${amenity}</span>`
            ).join('') + '</div>';
    } else {
        amenitiesElement.innerHTML = '<strong>Amenities:</strong><div class="mt-1"><span class="text-muted">No amenities selected</span></div>';
    }
    
    // Update status
    const statusCheckbox = document.getElementById('is_active');
    const statusElement = document.getElementById('previewStatus');
    if (statusCheckbox.checked) {
        statusElement.textContent = 'Active';
        statusElement.className = 'badge bg-success';
    } else {
        statusElement.textContent = 'Inactive';
        statusElement.className = 'badge bg-danger';
    }
}

// Add event listeners to update preview in real-time
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['name', 'description', 'price_per_night', 'amenities'];
    inputs.forEach(inputId => {
        document.getElementById(inputId).addEventListener('input', updatePreview);
    });
    
    document.getElementById('capacity').addEventListener('change', updatePreview);
    document.getElementById('is_active').addEventListener('change', updatePreview);
    
    // Initialize preview
    updatePreview();
});
</script>
@endsection