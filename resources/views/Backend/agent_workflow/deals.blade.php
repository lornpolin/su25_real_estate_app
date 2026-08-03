@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Close Deal</h4>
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
                        <th>Customer</th>
                        <th>Current Status</th>
                        <th>Viewings</th>
                        <th>Close Out</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inquiry)
                        <tr>
                            <td>{{ $inquiry->property->title ?? 'N/A' }}</td>
                            <td>{{ $inquiry->customer_name }}<br><small>{{ $inquiry->customer_email }}</small></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($inquiry->status) }}</span></td>
                            <td>{{ $inquiry->viewings->count() }}</td>
                            <td>
                                <form action="{{ route('agent.inquiries.status', $inquiry) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="closed" @selected($inquiry->status === 'closed')>Closed</option>
                                        <option value="replied" @selected($inquiry->status === 'replied')>Replied</option>
                                        <option value="pending" @selected($inquiry->status === 'pending')>Pending</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-success">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No deals in progress.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $inquiries->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
