@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Welcome Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-light">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1">Welcome back, {{ Auth::user()->name }}!</h4>
                <p class="text-muted mb-0">Track your submitted maintenance issues or report a new one quickly.</p>
            </div>
            <div>
                <a href="{{ route('requests.create') }}" class="btn btn-primary px-4 py-2 shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> New Maintenance Request
                </a>
            </div>
        </div>
    </div>

    <!-- Requests Table / List -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="card-title mb-0 fw-semibold">Your Maintenance Tickets</h5>
        </div>
        <div class="card-body p-0">
            @if($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Ticket ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Urgency</th>
                                <th>Status</th>
                                <th>Submitted On</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $req)
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary">#REQ-{{ str_pad($req->id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark text-truncate" style="max-width: 250px;">
                                            {{ $req->title }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $req->category }}</span>
                                    </td>
                                    <td>
                                        @if($req->urgency === 'Very High')
                                            <span class="badge bg-danger">Very High</span>
                                        @elseif($req->urgency === 'High')
                                            <span class="badge bg-warning text-dark">High</span>
                                        @else
                                            <span class="badge bg-secondary">Low</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($req->status === 'Pending')
                                            <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>
                                        @elseif($req->status === 'In Progress')
                                            <span class="badge bg-info text-dark"><i class="bi bi-gear-wide-connected me-1"></i>In Progress</span>
                                        @elseif($req->status === 'Solved')
                                            <span class="badge bg-success"><i class="bi bi-check-all me-1"></i>Solved</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $req->created_at->format('M d, Y h:i A') }}</td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('requests.show', $req->id) }}" class="btn btn-sm btn-outline-primary">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($requests->hasPages())
                    <div class="p-3 border-top">
                        {{ $requests->links() }}
                    </div>
                @endif
            @else
                <!-- Clean Empty State -->
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-inbox display-4 text-muted"></i>
                    </div>
                    <h5 class="fw-semibold text-secondary">No Maintenance Requests Found</h5>
                    <p class="text-muted mb-3">You haven't submitted any complaints or maintenance tickets yet.</p>
                    <a href="{{ route('requests.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Create Your First Request
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection