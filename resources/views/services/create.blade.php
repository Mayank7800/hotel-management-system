@extends('layouts.design')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Add New Service</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('services.store') }}" method="POST">
                    @csrf
                    
                    <!-- Service Information -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-info-circle me-2"></i>Service Information
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Service Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" 
                                           value="{{ old('name') }}" 
                                           placeholder="Enter service name" required>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Service Type *</label>
                                    <select class="form-select @error('type') is-invalid @enderror" 
                                            id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        @foreach($serviceTypes as $key => $label)
                                        <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" 
                                      rows="3" placeholder="Describe the service...">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Pricing & Availability -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-tag me-2"></i>Pricing & Availability
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" 
                                               value="{{ old('price') }}" 
                                               min="0" step="0.01" 
                                               placeholder="0.00" required>
                                        @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="text-muted">Enter the price for this service</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Availability</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" 
                                               id="is_available" name="is_available" 
                                               value="1" {{ old('is_available', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_available">
                                            Service is available for booking
                                        </label>
                                    </div>
                                    <small class="text-muted">Toggle to enable/disable this service</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Service Type Icons Preview -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-palette me-2"></i>Service Type Preview
                        </h5>
                        <div class="row">
                            @foreach($serviceTypes as $key => $label)
                            <div class="col-md-4 col-6 mb-2">
                                <div class="border rounded p-3 text-center type-preview 
                                            {{ old('type') == $key ? 'border-primary bg-light' : '' }}" 
                                     data-type="{{ $key }}">
                                    <i class="fas fa-{{ $key == 'food' ? 'utensils' : ($key == 'spa' ? 'spa' : ($key == 'laundry' ? 'tshirt' : ($key == 'transport' ? 'car' : 'concierge-bell'))) }} fa-2x mb-2 
                                           text-{{ $key == 'food' ? 'primary' : ($key == 'spa' ? 'success' : ($key == 'laundry' ? 'warning' : ($key == 'transport' ? 'info' : 'secondary'))) }}"></i>
                                    <div class="small">{{ $label }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('services.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Service
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.type-preview {
    cursor: pointer;
    transition: all 0.2s ease-in-out;
}

.type-preview:hover {
    transform: scale(1.05);
    border-color: #007bff !important;
}

.type-preview.selected {
    border-color: #007bff !important;
    background-color: #e3f2fd !important;
}
</style>
 
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const typePreviews = document.querySelectorAll('.type-preview');
    
    // Update preview when select changes
    typeSelect.addEventListener('change', function() {
        updatePreviews(this.value);
    });
    
    // Click on preview to select type
    typePreviews.forEach(preview => {
        preview.addEventListener('click', function() {
            const type = this.getAttribute('data-type');
            typeSelect.value = type;
            updatePreviews(type);
        });
    });
    
    function updatePreviews(selectedType) {
        typePreviews.forEach(preview => {
            if (preview.getAttribute('data-type') === selectedType) {
                preview.classList.add('border-primary', 'bg-light');
                preview.classList.remove('border', 'bg-white');
            } else {
                preview.classList.remove('border-primary', 'bg-light');
                preview.classList.add('border', 'bg-white');
            }
        });
    }
    
    // Initialize previews
    updatePreviews(typeSelect.value);
});
</script>
@endsection