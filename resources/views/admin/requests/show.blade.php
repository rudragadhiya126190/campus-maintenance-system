@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm mb-2">
                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
            </a>
            <h3 class="fw-bold mb-0">Review Ticket #{{ $ticket->id }}</h3>
        </div>
        <div>
            @php
                $statusColor = match($ticket->status) {
                    'Solved'      => 'bg-success',
                    'In Progress' => 'bg-info text-dark',
                    default       => 'bg-warning text-dark',
                };
            @endphp
            <span class="badge {{ $statusColor }} fs-6 px-3 py-2">
                Current Status: {{ $ticket->status }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Left Column: Ticket Details & Image --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title fw-bold mb-0">Student & Complaint Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <span class="text-muted small">Student Name</span>
                            <p class="fw-semibold mb-0">{{ $ticket->user->name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small">Email Address</span>
                            <p class="fw-semibold mb-0">{{ $ticket->user->email ?? 'N/A' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small">Category</span>
                            <div>
                                <span class="badge bg-light text-dark border">{{ $ticket->category }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small">Urgency</span>
                            <div>
                                <span class="badge bg-secondary">{{ ucfirst($ticket->urgency ?? 'Low') }}</span>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted my-3">

                    <div class="mb-3">
                        <span class="text-muted small">Issue Title</span>
                        <h6 class="fw-bold mt-1 text-dark">{{ $ticket->title }}</h6>
                    </div>

                    <div>
                        <span class="text-muted small">Description</span>
                        <div class="p-3 bg-light rounded mt-1 text-secondary" style="white-space: pre-wrap;">{{ $ticket->description }}</div>
                    </div>
                </div>
            </div>

            {{-- Attachment --}}
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title fw-bold mb-0">Attached Photo</h5>
                </div>
                <div class="card-body text-center">
                    @if($ticket->image_path)
                        <img src="{{ asset('storage/' . $ticket->image_path) }}" 
                             alt="Complaint Image" 
                             class="img-fluid rounded border shadow-sm" 
                             style="max-height: 350px;">
                    @else
                        <p class="text-muted my-3">कोई फोटो संलग्न नहीं है।</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Take Action --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 position-sticky" style="top: 2rem;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title fw-bold mb-0">Take Action</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.requests.update', $ticket->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-bold">Update Status <span class="text-danger">*</span></label>
                            <div class="d-flex flex-column gap-2">
                                <div class="form-check p-2 border rounded">
                                    <input class="form-check-input" type="radio" name="status" id="statusPending" value="Pending" {{ old('status', $ticket->status) === 'Pending' ? 'checked' : '' }} required>
                                    <label class="form-check-label fw-semibold text-warning" for="statusPending">Pending</label>
                                </div>
                                <div class="form-check p-2 border rounded">
                                    <input class="form-check-input" type="radio" name="status" id="statusInProgress" value="In Progress" {{ old('status', $ticket->status) === 'In Progress' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-info" for="statusInProgress">In Progress</label>
                                </div>
                                <div class="form-check p-2 border rounded">
                                    <input class="form-check-input" type="radio" name="status" id="statusSolved" value="Solved" {{ old('status', $ticket->status) === 'Solved' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-success" for="statusSolved">Solved</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="admin_remarks" class="form-label fw-bold">Admin Remarks</label>
                            <textarea name="admin_remarks" id="admin_remarks" rows="4" class="form-control" placeholder="समाधान विवरण या रिमार्क यहाँ लिखें...">{{ old('admin_remarks', $ticket->admin_remarks) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            Update Ticket
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection