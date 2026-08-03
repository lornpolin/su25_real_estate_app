@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">View Reports</h4>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card"><div class="card-body"><p class="text-muted mb-1">Users</p><h4 class="mb-0">{{ $summary['users'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><p class="text-muted mb-1">Properties</p><h4 class="mb-0">{{ $summary['properties'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><p class="text-muted mb-1">Pending Listings</p><h4 class="mb-0">{{ $summary['pending_properties'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><p class="text-muted mb-1">Inquiries</p><h4 class="mb-0">{{ $summary['inquiries'] }}</h4></div></div></div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Top Locations</h5></div>
            <div class="card-body">
                @forelse($propertiesByCity as $city)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $city->location }}</span>
                        <span class="fw-semibold">{{ $city->total }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">No location data available.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Top Agents</h5></div>
            <div class="card-body">
                @forelse($topAgents as $agent)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $agent->name }}</span>
                        <span class="fw-semibold">{{ $agent->properties_count }} listings</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">No agent data available.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
