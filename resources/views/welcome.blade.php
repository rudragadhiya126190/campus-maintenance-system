@extends('layouts.app')

@section('title', 'Home - College Maintenance')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="p-5 mb-4 bg-white rounded-3 border shadow-sm">
            <div class="container-fluid py-2">
                <h1 class="display-6 fw-bold text-primary">College Maintenance Management System</h1>
                <p class="col-md-8 fs-5 text-secondary">
                    Centralized portal to report, monitor, and manage campus maintenance requests including electrical, plumbing, lab equipment, and classroom facilities.
                </p>
                <button class="btn btn-primary btn-lg rounded-pill px-4" type="button">
                    <i class="bi bi-plus-circle me-1"></i> Report Maintenance Issue
                </button>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center">
            <i class="bi bi-hourglass-split fs-1 text-warning mb-2"></i>
            <h5 class="fw-bold">Pending Requests</h5>
            <h2 class="fw-bold text-dark mb-0">12</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center">
            <i class="bi bi-gear-wide-connected fs-1 text-info mb-2"></i>
            <h5 class="fw-bold">In Progress</h5>
            <h2 class="fw-bold text-dark mb-0">5</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center">
            <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
            <h5 class="fw-bold">Resolved Issues</h5>
            <h2 class="fw-bold text-dark mb-0">48</h2>
        </div>
    </div>
</div>
@endsection