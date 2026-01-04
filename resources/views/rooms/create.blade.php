@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Add New Room</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('rooms.store') }}" method="POST">
                    @csrf
                    
                    <!-- Room Information -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-door-open me-2"></i>Room Information
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="room_number" class="form-label">Room Number *</label>
                                    <input type="text" class="form-control @error('room_number') is-invalid @enderror" 
                                           id="room_number" name="room_number" 
                                           value="{{ old('room_number') }}" 
                                           placeholder="e.g., 101, 201A" required>
                                    @error('room_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="room_type_id" class="form-label">Room Type *</label>
                                    <select class="form-select @error('room_type_id') is-invalid @enderror" 
                                            id="room_type_id" name="room_type_id" required>
                                        <option value="">Select Room Type</option>
                                        @foreach($roomTypes as $roomType)
                                        <option value="{{ $roomType->id }}" {{ old('room_type_id') == $roomType->id ? 'selected' : '' }}>
                                            {{ $roomType->name }} - ₹{{ number_format($roomType->price_per_night, 2) }}/night
                                            - Capacity: {{ $roomType->capacity }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('room_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Notes -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-info-circle me-2"></i>Status & Notes
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Room Status *</label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="occupied" {{ old('status') == 'occupied' ? 'selected' : '' }}>Occupied</option>
                                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="cleaning" {{ old('status') == 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" 
                                      rows="3" placeholder="Any special notes about this room...">{{ old('notes') }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Selected Room Type Preview -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-eye me-2"></i>Selected Room Type Preview
                        </h5>
                        <div id="roomTypePreview" class="border rounded p-3 bg-light" style="display: none;">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 id="previewName" class="text-primary"></h5>
                                    <p id="previewDescription" class="text-muted mb-2"></p>
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Price:</strong> $<span id="previewPrice">0.00</span>/night
                                        </div>
                                        <div class="col-6">
                                            <strong>Capacity:</strong> <span id="previewCapacity">0</span> guests
                                        </div>
                                    </div>
                                    <div class="mt-2" id="previewAmenities"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('rooms.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Room
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roomTypeSelect = document.getElementById('room_type_id');
    const roomTypes = @json($roomTypes->keyBy('id'));
    
    function updateRoomTypePreview() {
        const selectedRoomTypeId = roomTypeSelect.value;
        const preview = document.getElementById('roomTypePreview');
        
        if (selectedRoomTypeId && roomTypes[selectedRoomTypeId]) {
            const roomType = roomTypes[selectedRoomTypeId];
            
            document.getElementById('previewName').textContent = roomType.name;
            document.getElementById('previewDescription').textContent = roomType.description || 'No description available';
            document.getElementById('previewPrice').textContent = roomType.price_per_night.toFixed(2);
            document.getElementById('previewCapacity').textContent = roomType.capacity;
            
            // Display amenities
            const amenitiesElement = document.getElementById('previewAmenities');
            if (roomType.amenities) {
                amenitiesElement.innerHTML = '<strong>Amenities:</strong><br>' + 
                    roomType.amenities.split(',').map(amenity => 
                        `<span class="badge bg-light text-dark me-1 mb-1">${amenity.trim()}</span>`
                    ).join('');
            } else {
                amenitiesElement.innerHTML = '<span class="text-muted">No amenities listed</span>';
            }
            
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }
    
    roomTypeSelect.addEventListener('change', updateRoomTypePreview);
    
    // Initialize preview if there's a selected value
    updateRoomTypePreview();
});
</script>
@endsection