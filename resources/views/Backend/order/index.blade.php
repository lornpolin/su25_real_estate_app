@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">{{ auth()->user()->isAdmin() ? 'Property Orders' : 'Customer Purchase / Rent Requests' }}</h4>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Property</th>
                        <th>Agent</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ optional($order->user)->name ?: 'N/A' }}</div>
                                <small class="text-muted">{{ optional($order->user)->email ?: 'No email' }}</small>
                            </td>
                            <td>{{ optional($order->property)->name ?: 'N/A' }}</td>
                            <td>{{ optional($order->agent)->name ?: 'Unassigned' }}</td>
                            <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($order->type) }}</span></td>
                            <td>{{ $order->amount ?: 'N/A' }}</td>
                            <td><span class="badge bg-warning-subtle text-warning">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->notes ?: 'No notes' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No purchase or rent requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
