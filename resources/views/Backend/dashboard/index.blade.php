@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="mb-0 fw-semibold">{{ auth()->user()->role === 'agent' ? 'Agent Dashboard' : 'Admin Dashboard' }}</h4>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'agent')
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">My Listings</p>
                    <h3 class="mb-0">{{ $stats['properties'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">Pending Review</p>
                    <h3 class="mb-0">{{ $stats['pending_properties'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">Approved Listings</p>
                    <h3 class="mb-0">{{ $stats['approved_properties'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">Manage Users</p>
                    <h3 class="mb-2">{{ $stats['users'] ?? 0 }}</h3>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">Open Users</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">Manage Properties</p>
                    <h3 class="mb-2">{{ $stats['properties'] ?? 0 }}</h3>
                    <a href="{{ route('admin.property.index') }}" class="btn btn-sm btn-primary">Open Properties</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">Approve Listings</p>
                    <h3 class="mb-2">{{ $stats['pending_properties'] ?? 0 }}</h3>
                    <a href="{{ route('admin.listings.approvals') }}" class="btn btn-sm btn-warning">Review Pending</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-2">View Reports</p>
                    <h3 class="mb-2">{{ $stats['approved_properties'] ?? 0 }}</h3>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-success">Open Reports</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">User Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center g-3">
                        <div class="col-4">
                            <p class="text-muted mb-1">Agents</p>
                            <h4 class="mb-0">{{ $stats['agents'] ?? 0 }}</h4>
                        </div>
                        <div class="col-4">
                            <p class="text-muted mb-1">Customers</p>
                            <h4 class="mb-0">{{ $stats['customers'] ?? 0 }}</h4>
                        </div>
                        <div class="col-4">
                            <p class="text-muted mb-1">Rejected</p>
                            <h4 class="mb-0">{{ $stats['rejected_properties'] ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Pending Listings</h5>
                </div>
                <div class="card-body">
                    @forelse($pendingListings as $listing)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <div class="fw-semibold">{{ $listing->title }}</div>
                                <small class="text-muted">{{ optional($listing->agent)->name ?: 'Unassigned Agent' }}</small>
                            </div>
                            <span class="badge bg-warning-subtle text-warning">{{ ucfirst($listing->status) }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No pending listings.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Users</h5>
                </div>
                <div class="card-body">
                    @forelse($recentUsers as $recentUser)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <div class="fw-semibold">{{ $recentUser->name }}</div>
                                <small class="text-muted">{{ $recentUser->email }}</small>
                            </div>
                            <span class="badge bg-primary-subtle text-primary">{{ ucfirst($recentUser->role) }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No users found.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Properties</h5>
                </div>
                <div class="card-body">
                    @forelse($recentProperties as $property)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <div class="fw-semibold">{{ $property->title }}</div>
                                <small class="text-muted">{{ optional($property->agent)->name ?: 'Unassigned Agent' }}</small>
                            </div>
                            <span class="badge bg-info-subtle text-info">{{ ucfirst($property->status) }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No properties found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
