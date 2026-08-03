@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Receive Customer Inquiry</h4>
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
                        <th>Customer</th>
                        <th>Property</th>
                        <th>Message</th>
                        <th>Agent Reply</th>
                        <th>Status</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inquiry)
                        <tr>
                            <td>
                                <strong>{{ $inquiry->customer_name }}</strong><br>
                                <small>{{ $inquiry->customer_email }}</small><br>
                                <small>{{ $inquiry->customer_phone ?: 'No phone' }}</small>
                            </td>
                            <td>{{ $inquiry->property->title ?? 'N/A' }}</td>
                            <td>{{ $inquiry->message ?: 'No message provided.' }}</td>
                            <td>{{ $inquiry->agent_reply ?: 'No reply sent yet.' }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ ucfirst($inquiry->status) }}</span><br>
                                <small class="text-muted">
                                    @if($inquiry->notified_at)
                                        Notified {{ $inquiry->notified_at->format('d M Y h:i A') }}
                                    @else
                                        Notification pending
                                    @endif
                                </small>
                            </td>
                            <td>
                                <form action="{{ route('agent.inquiries.status', $inquiry) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-2">
                                        <textarea name="agent_reply" class="form-control form-control-sm" rows="3" placeholder="Send reply to customer">{{ $inquiry->agent_reply }}</textarea>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach(['pending' => 'Pending', 'replied' => 'Replied', 'closed' => 'Closed'] as $value => $label)
                                                <option value="{{ $value }}" @selected($inquiry->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-primary" type="submit">Save</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No inquiries yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $inquiries->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
