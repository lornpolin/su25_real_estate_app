@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">{{ auth()->user()->role === 'agent' ? 'Manage Listings' : 'Manage Properties' }}</h4>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card"><div class="card-body"><p class="text-muted mb-1">All</p><h4 class="mb-0">{{ $summary['all'] ?? 0 }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body"><p class="text-muted mb-1">Approved</p><h4 class="mb-0">{{ $summary['approved'] ?? 0 }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body"><p class="text-muted mb-1">Pending</p><h4 class="mb-0">{{ $summary['pending'] ?? 0 }}</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body"><p class="text-muted mb-1">Rejected</p><h4 class="mb-0">{{ $summary['rejected'] ?? 0 }}</h4></div></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex gap-2">
                <a href="{{ route('admin.property.index') }}" class="btn btn-sm {{ empty($status) ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
                <a href="{{ route('admin.property.index', ['status' => 'approved']) }}" class="btn btn-sm {{ $status === 'approved' ? 'btn-primary' : 'btn-outline-primary' }}">Approved</a>
                <a href="{{ route('admin.property.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-primary' : 'btn-outline-primary' }}">Pending</a>
                <a href="{{ route('admin.property.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ $status === 'rejected' ? 'btn-primary' : 'btn-outline-primary' }}">Rejected</a>
            </div>
            <a href="{{ route('admin.property.create') }}" class="btn btn-success">Add Property</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Agent</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $property->name }}</div>
                                <small class="text-muted">{{ $property->city ?: $property->address }}</small>
                            </td>
                            <td>{{ optional($property->agent)->name ?: 'Unassigned' }}</td>
                            <td>{{ $property->category ?: 'N/A' }}</td>
                            <td>{{ $property->price ?: 'N/A' }}</td>
                            <td><span class="badge bg-info-subtle text-info">{{ ucfirst($property->status) }}</span></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.property.edit', $property->id) }}" class="btn btn-sm btn-soft-primary">Edit</a>
                                    <a href="{{ route('admin.property.delete', $property->id) }}" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete this property?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No properties found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $properties->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
