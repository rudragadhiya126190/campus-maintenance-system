@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0 fw-semibold">
                        <i class="bi bi-tools me-2"></i>Submit Maintenance Request
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong class="d-block mb-1">Please fix the following errors:</strong>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('requests.store') }}" method="POST" enctype="multipart/form-data" id="maintenanceForm">
                        @csrf

                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Issue Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title') }}" placeholder="e.g., Projector not working in Lab 3" required maxlength="150">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Urgency Selector -->
                        <div class="mb-3">
                            <label class="form-label fw-bold d-block">Urgency Level <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="urgency" id="urgencyLow" value="Low" {{ old('urgency', 'Low') == 'Low' ? 'checked' : '' }}>
                                    <label class="form-check-label badge bg-secondary text-white py-2 px-3" for="urgencyLow">
                                        Low
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="urgency" id="urgencyHigh" value="High" {{ old('urgency') == 'High' ? 'checked' : '' }}>
                                    <label class="form-check-label badge bg-warning text-dark py-2 px-3" for="urgencyHigh">
                                        High
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="urgency" id="urgencyVeryHigh" value="Very High" {{ old('urgency') == 'Very High' ? 'checked' : '' }}>
                                    <label class="form-check-label badge bg-danger text-white py-2 px-3" for="urgencyVeryHigh">
                                        Very High
                                    </label>
                                </div>
                            </div>
                            @error('urgency')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Problem Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="Describe the issue in detail (room number, equipment ID, specific problem)..." required>{{ old('description') }}</textarea>
                            <div class="form-text">Minimum 10 characters required.</div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image Upload & Preview -->
                        <div class="mb-4">
                            <label for="image" class="form-label fw-bold">Attach Photo (Optional)</label>
                            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg">
                            <div class="form-text">Supported formats: JPG, JPEG, PNG (Max: 2MB).</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <!-- Live Image Preview Container -->
                            <div id="imagePreviewContainer" class="mt-3 d-none">
                                <p class="text-muted small mb-1">Image Preview:</p>
                                <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail rounded shadow-sm" style="max-height: 220px; object-fit: contain;">
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                            </a>
                            <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                <span class="spinner-border spinner-border-sm d-none me-1" id="submitSpinner" role="status" aria-hidden="true"></span>
                                <span id="submitText"><i class="bi bi-send me-1"></i>Submit Request</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Live Image Preview Handler
    const imageInput = document.getElementById('image');
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewImage = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImage.src = e.target.result;
                previewContainer.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('d-none');
            previewImage.src = '#';
        }
    });

    // Button Loading State
    const form = document.getElementById('maintenanceForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitSpinner = document.getElementById('submitSpinner');
    const submitText = document.getElementById('submitText');

    form.addEventListener('submit', function () {
        submitBtn.setAttribute('disabled', 'disabled');
        submitSpinner.classList.remove('d-none');
        submitText.textContent = ' Submitting...';
    });
</script>
@endsection