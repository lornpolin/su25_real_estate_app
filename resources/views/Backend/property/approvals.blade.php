@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Approve Listings</h4>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Agent</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Decision</th>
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
                            <td>{{ $property->created_at?->format('d M Y h:i A') }}</td>
                            <td><span class="badge bg-warning-subtle text-warning">{{ ucfirst($property->status) }}</span></td>
                            <td>
                                <form action="{{ route('admin.listings.status', $property) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="approved">Approve</option>
                                        <option value="rejected">Reject</option>
                                        <option value="pending" selected>Keep Pending</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No pending listings.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $properties->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
