@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="h3 fw-bold mb-1">Admin Resolution Console</h2>
            <p class="text-muted mb-0">College maintenance requests ki monitoring aur resolution karein.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <span class="badge bg-light text-dark border p-2">
                <i class="bi bi-person-check me-1"></i> Admin: {{ auth()->user()->name }}
            </span>
        </div>
    </div>

    {{-- 1. Statistics Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-folder2-open fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Total Complaints</span>
                        <h3 class="fw-bold mb-0 text-dark">{{ $stats['total'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Pending</span>
                        <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle me-3">
                        <i class="bi bi-gear-wide-connected fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">In Progress</span>
                        <h3 class="fw-bold mb-0 text-info">{{ $stats['in_progress'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3">
                        <i class="bi bi-check2-circle fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold">Solved</span>
                        <h3 class="fw-bold mb-0 text-success">{{ $stats['solved'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 2. Filter Bar --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2 align-items-center">
                <div class="col-lg-4 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search by Title or Student Name..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-lg-3 col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="In Progress" {{ request('status') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Solved" {{ request('status') === 'Solved' ? 'selected' : '' }}>Solved</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <option value="Electrical" {{ request('category') === 'Electrical' ? 'selected' : '' }}>Electrical</option>
                        <option value="Plumbing" {{ request('category') === 'Plumbing' ? 'selected' : '' }}>Plumbing</option>
                        <option value="Furniture" {{ request('category') === 'Furniture' ? 'selected' : '' }}>Furniture</option>
                        <option value="IT / Network" {{ request('category') === 'IT / Network' ? 'selected' : '' }}>IT / Network</option>
                        <option value="Other" {{ request('category') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    @if(request()->hasAny(['search', 'status', 'category']))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary" title="Reset Filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- 3. Complaints Table --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 py-3">ID</th>
                            <th>Student</th>
                            <th>Title & Category</th>
                            <th>Urgency</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr>
                                <td class="ps-3 fw-bold text-muted">#{{ $req->id }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $req->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $req->user->email ?? 'No email' }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ Str::limit($req->title, 40) }}</div>
                                    <span class="badge bg-secondary-subtle text-secondary border">{{ $req->category }}</span>
                                </td>
                                <td>
                                    @php
                                        $urgencyBadge = match(strtolower($req->urgency ?? 'low')) {
                                            'high', 'critical' => 'bg-danger',
                                            'medium'           => 'bg-warning text-dark',
                                            default            => 'bg-info text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $urgencyBadge }}">{{ ucfirst($req->urgency ?? 'Low') }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusBadge = match($req->status) {
                                            'Solved'      => 'bg-success',
                                            'In Progress' => 'bg-info text-dark',
                                            default       => 'bg-warning text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusBadge }} px-2 py-1">{{ $req->status }}</span>
                                </td>
                                <td class="text-muted small">
                                    {{ $req->created_at->format('d M Y, h:i A') }}
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.requests.show', $req->id) }}" class="btn btn-sm btn-outline-primary">
                                        Review / Action <i class="bi bi-chevron-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-inbox text-muted display-5"></i>
                                        <h5 class="mt-3 text-muted">Koi complaint nahi mili</h5>
                                        <p class="text-secondary small mb-0">Filter criteria ke mutabiq abhi koi record maujood nahi hai.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($requests->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-end">
                    {{ $requests->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection