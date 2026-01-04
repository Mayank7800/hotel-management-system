@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Create New Booking</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                    @csrf
                    
                    <!-- Guest Information -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-user me-2"></i>Guest Information
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="guest_id" class="form-label">Select Guest *</label>
                                    <select class="form-select @error('guest_id') is-invalid @enderror" 
                                            id="guest_id" name="guest_id" required>
                                        <option value="">Choose a guest...</option>
                                        @foreach($guests as $guest)
                                        <option value="{{ $guest->id }}" 
                                                {{ old('guest_id') == $guest->id ? 'selected' : '' }}>
                                            {{ $guest->full_name }} - {{ $guest->email }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('guest_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-end h-100">
                                    <div>
                                        <small class="text-muted">Can't find the guest?</small>
                                        <br>
                                        <a href="{{ route('guests.create') }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-plus"></i> Add New Guest
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Details -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-calendar me-2"></i>Booking Details
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="check_in_date" class="form-label">Check-in Date *</label>
                                    <input type="date" class="form-control @error('check_in_date') is-invalid @enderror" 
                                           id="check_in_date" name="check_in_date" 
                                           value="{{ old('check_in_date') }}" required>
                                    @error('check_in_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="check_out_date" class="form-label">Check-out Date *</label>
                                    <input type="date" class="form-control @error('check_out_date') is-invalid @enderror" 
                                           id="check_out_date" name="check_out_date" 
                                           value="{{ old('check_out_date') }}" required>
                                    @error('check_out_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="number_of_guests" class="form-label">Number of Guests *</label>
                                    <input type="number" class="form-control @error('number_of_guests') is-invalid @enderror" 
                                           id="number_of_guests" name="number_of_guests" 
                                           value="{{ old('number_of_guests', 1) }}" min="1" max="10" required>
                                    @error('number_of_guests')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="room_id" class="form-label">Select Room *</label>
                                    <select class="form-select @error('room_id') is-invalid @enderror" 
                                            id="room_id" name="room_id" required>
                                        <option value="">Choose a room...</option>
                                        @foreach($availableRooms as $room)
                                        <option value="{{ $room->id }}" 
                                                data-price="{{ $room->roomType->price_per_night }}"
                                                data-capacity="{{ $room->roomType->capacity }}"
                                                {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                            {{ $room->room_number }} - {{ $room->roomType->name }} 
                                            (${{ number_format($room->roomType->price_per_night, 2) }}/night)
                                            - Capacity: {{ $room->roomType->capacity }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('room_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Services -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-concierge-bell me-2"></i>Additional Services
                        </h5>
                        
                        <div class="row">
                            @foreach($services as $service)
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input service-checkbox" 
                                           type="checkbox" 
                                           name="services[]" 
                                           value="{{ $service->id }}" 
                                           id="service_{{ $service->id }}"
                                           data-price="{{ $service->price }}">
                                    <label class="form-check-label" for="service_{{ $service->id }}">
                                        {{ $service->name }} - ${{ number_format($service->price, 2) }}
                                        <br>
                                        <small class="text-muted">{{ $service->description }}</small>
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Special Requests -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-sticky-note me-2"></i>Special Requests
                        </h5>
                        
                        <div class="mb-3">
                            <textarea class="form-control @error('special_requests') is-invalid @enderror" 
                                      id="special_requests" name="special_requests" 
                                      rows="4" placeholder="Any special requests or notes...">{{ old('special_requests') }}</textarea>
                            @error('special_requests')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Price Summary -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-receipt me-2"></i>Price Summary
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="border p-3 rounded">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Room Price:</span>
                                        <span id="roomPrice">$0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Services:</span>
                                        <span id="servicesPrice">$0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Number of Nights:</span>
                                        <span id="nightsCount">0</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total Amount:</span>
                                        <span id="totalAmount">$0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('bookings.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkInDate = document.getElementById('check_in_date');
    const checkOutDate = document.getElementById('check_out_date');
    const roomSelect = document.getElementById('room_id');
    const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
    const numberOfGuests = document.getElementById('number_of_guests');
    
    // Set minimum dates to today
    const today = new Date().toISOString().split('T')[0];
    checkInDate.min = today;
    checkOutDate.min = today;
    
    function calculatePrice() {
        const roomPrice = parseFloat(roomSelect.selectedOptions[0]?.dataset.price) || 0;
        const checkIn = new Date(checkInDate.value);
        const checkOut = new Date(checkOutDate.value);
        
        let nights = 0;
        if (checkInDate.value && checkOutDate.value && checkOut > checkIn) {
            nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
        }
        
        let servicesTotal = 0;
        serviceCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                servicesTotal += parseFloat(checkbox.dataset.price);
            }
        });
        
        const roomTotal = roomPrice * nights;
        const totalAmount = roomTotal + servicesTotal;
        
        document.getElementById('roomPrice').textContent = `$${roomTotal.toFixed(2)}`;
        document.getElementById('servicesPrice').textContent = `$${servicesTotal.toFixed(2)}`;
        document.getElementById('nightsCount').textContent = nights;
        document.getElementById('totalAmount').textContent = `$${totalAmount.toFixed(2)}`;
    }
    
    function validateGuestCapacity() {
        const selectedRoom = roomSelect.selectedOptions[0];
        if (selectedRoom) {
            const capacity = parseInt(selectedRoom.dataset.capacity);
            const guests = parseInt(numberOfGuests.value);
            
            if (guests > capacity) {
                numberOfGuests.setCustomValidity(`This room can only accommodate ${capacity} guests`);
            } else {
                numberOfGuests.setCustomValidity('');
            }
        }
    }
    
    // Event listeners
    checkInDate.addEventListener('change', calculatePrice);
    checkOutDate.addEventListener('change', calculatePrice);
    roomSelect.addEventListener('change', calculatePrice);
    roomSelect.addEventListener('change', validateGuestCapacity);
    numberOfGuests.addEventListener('change', validateGuestCapacity);
    serviceCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', calculatePrice);
    });
    
    // Initialize calculation
    calculatePrice();
});
</script>
@endsection