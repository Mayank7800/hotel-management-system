@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit Room: {{ $room->room_number }}</h4>
                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-arrow-left"></i> Back to Room
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('rooms.update', $room) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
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
                                           value="{{ old('room_number', $room->room_number) }}" 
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
                                        <option value="{{ $roomType->id }}" 
                                                {{ old('room_type_id', $room->room_type_id) == $roomType->id ? 'selected' : '' }}
                                                data-price="{{ $roomType->price_per_night }}"
                                                data-capacity="{{ $roomType->capacity }}"
                                                data-amenities="{{ $roomType->amenities }}"
                                                data-description="{{ $roomType->description }}">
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
                                        <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="occupied" {{ old('status', $room->status) == 'occupied' ? 'selected' : '' }}>Occupied</option>
                                        <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="cleaning" {{ old('status', $room->status) == 'cleaning' ? 'selected' : '' }}>Cleaning</option>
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
                                      rows="3" placeholder="Any special notes about this room...">{{ old('notes', $room->notes) }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Current Room Information -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-info-circle me-2"></i>Current Room Information
                        </h5>
                        <div class="border rounded p-3 bg-light">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Current Room Type:</strong> {{ $room->roomType->name }}<br>
                                    <strong>Current Price:</strong> ₹{{ number_format($room->roomType->price_per_night, 2) }}/night<br>
                                    <strong>Current Capacity:</strong> {{ $room->roomType->capacity }} guests
                                </div>
                                <div class="col-md-6">
                                    <strong>Current Status:</strong> 
                                    <span class="badge bg-{{ $room->status == 'available' ? 'success' : ($room->status == 'occupied' ? 'warning' : ($room->status == 'maintenance' ? 'danger' : 'info')) }}">
                                        {{ ucfirst($room->status) }}
                                    </span><br>
                                    <strong>Active Bookings:</strong> 
                                    <span class="badge bg-{{ $room->active_bookings > 0 ? 'primary' : 'secondary' }}">
                                        {{ $room->active_bookings ?? 0 }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Selected Room Type Preview -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-eye me-2"></i>Selected Room Type Preview
                        </h5>
                        <div id="roomTypePreview" class="border rounded p-3 bg-light">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 id="previewName" class="text-primary">{{ $room->roomType->name }}</h5>
                                    <p id="previewDescription" class="text-muted mb-2">{{ $room->roomType->description }}</p>
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Price:</strong> ₹<span id="previewPrice">{{ number_format($room->roomType->price_per_night, 2) }}</span>/night
                                        </div>
                                        <div class="col-6">
                                            <strong>Capacity:</strong> <span id="previewCapacity">{{ $room->roomType->capacity }}</span> guests
                                        </div>
                                    </div>
                                    <div class="mt-2" id="previewAmenities">
                                        @if($room->roomType->amenities)
                                        <strong>Amenities:</strong><br>
                                        @foreach(explode(',', $room->roomType->amenities) as $amenity)
                                        <span class="badge bg-light text-dark me-1 mb-1">{{ trim($amenity) }}</span>
                                        @endforeach
                                        @else
                                        <span class="text-muted">No amenities listed</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Room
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
    
    // Initialize preview
    updateRoomTypePreview();
});
</script>
@endsection