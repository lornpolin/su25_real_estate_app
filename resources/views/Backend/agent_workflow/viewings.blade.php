@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Schedule Viewing</h4>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">New Viewing</h5>
                <form action="{{ route('agent.viewings.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="inquiry_id" class="form-label">Inquiry</label>
                        <select name="inquiry_id" id="inquiry_id" class="form-select" required>
                            <option value="">Select inquiry</option>
                            @foreach($openInquiries as $inquiry)
                                <option value="{{ $inquiry->id }}">{{ $inquiry->customer_name }} - {{ $inquiry->property->title ?? 'Property' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="scheduled_at" class="form-label">Schedule Time</label>
                        <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="4"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Schedule Viewing</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Upcoming Viewings</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Customer</th>
                                <th>Scheduled At</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($viewings as $viewing)
                                <tr>
                                    <td>{{ $viewing->property->title ?? 'N/A' }}</td>
                                    <td>{{ $viewing->inquiry->customer_name ?? 'N/A' }}</td>
                                    <td>{{ $viewing->scheduled_at?->format('d M Y h:i A') }}</td>
                                    <td><span class="badge bg-info-subtle text-info">{{ ucfirst($viewing->status) }}</span></td>
                                    <td>{{ $viewing->notes ?: 'No notes' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No viewings scheduled.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $viewings->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
