@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <!-- Navigation -->
            <div class="mb-3">
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Requests
                </a>
            </div>

            <!-- Main Detail Card -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <span class="text-muted small">Ticket Reference</span>
                        <h5 class="card-title mb-0 fw-bold">#REQ-{{ str_pad($maintenanceRequest->id, 4, '0', STR_PAD_LEFT) }}</h5>
                    </div>
                    <div>
                        @if($maintenanceRequest->status === 'Pending')
                            <span class="badge bg-warning text-dark px-3 py-2 fs-6"><i class="bi bi-clock me-1"></i>Status: Pending</span>
                        @elseif($maintenanceRequest->status === 'In Progress')
                            <span class="badge bg-info text-dark px-3 py-2 fs-6"><i class="bi bi-gear-fill me-1"></i>Status: In Progress</span>
                        @elseif($maintenanceRequest->status === 'Solved')
                            <span class="badge bg-success px-3 py-2 fs-6"><i class="bi bi-check-circle-fill me-1"></i>Status: Solved</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">{{ $maintenanceRequest->title }}</h4>

                    <!-- Metadata Grid -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small d-block">Category</span>
                                <strong class="text-dark">{{ $maintenanceRequest->category }}</strong>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small d-block">Urgency</span>
                                @if($maintenanceRequest->urgency === 'Very High')
                                    <span class="badge bg-danger">Very High</span>
                                @elseif($maintenanceRequest->urgency === 'High')
                                    <span class="badge bg-warning text-dark">High</span>
                                @else
                                    <span class="badge bg-secondary">Low</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small d-block">Submitted At</span>
                                <strong class="text-dark">{{ $maintenanceRequest->created_at->format('M d, Y h:i A') }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Problem Description -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-uppercase text-secondary small">Problem Description</h6>
                        <div class="p-3 border rounded-3 bg-light text-dark" style="white-space: pre-wrap;">{{ $maintenanceRequest->description }}</div>
                    </div>

                    <!-- Uploaded Image -->
                    @if($maintenanceRequest->image_path)
                        <div class="mb-4">
                            <h6 class="fw-bold text-uppercase text-secondary small">Uploaded Attachment</h6>
                            <div>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#imageZoomModal">
                                    <img src="{{ asset('storage/' . $maintenanceRequest->image_path) }}" 
                                         alt="Attachment" 
                                         class="img-thumbnail rounded shadow-sm" 
                                         style="max-height: 250px; cursor: pointer;">
                                </a>
                                <p class="text-muted small mt-1"><i class="bi bi-zoom-in me-1"></i>Click to view full image</p>
                            </div>
                        </div>

                        <!-- Image Zoom Modal -->
                        <div class="modal fade" id="imageZoomModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title" id="imageModalLabel">Attachment Full View</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center p-2">
                                        <img src="{{ asset('storage/' . $maintenanceRequest->image_path) }}" class="img-fluid rounded" alt="Full Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Admin Remarks / Resolution Section -->
                    <div class="mt-4">
                        <h6 class="fw-bold text-uppercase text-secondary small">Admin Remarks / Resolution Details</h6>
                        @if($maintenanceRequest->admin_remarks)
                            <div class="alert alert-success border-0 shadow-sm p-3 rounded-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-chat-left-dots-fill me-2 fs-5"></i>
                                    <strong>Authority Response:</strong>
                                </div>
                                <p class="mb-0" style="white-space: pre-wrap;">{{ $maintenanceRequest->admin_remarks }}</p>
                            </div>
                        @else
                            <div class="alert alert-light border text-muted p-3 rounded-3">
                                <i class="bi bi-hourglass-split me-1"></i> No remarks or updates have been added by the admin yet. You will see notes and updates here as action is taken.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection