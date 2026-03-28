@extends('Backend.layout.master')

@section('contents')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">I-T PROPERTY</a></li>
                        <li class="breadcrumb-item active">Agents</li>
                    </ol>
                </div>
                <h4 class="page-title">Agents</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Agents List</h4>
                    <a href="{{ route('admin.agent.create') }}" class="btn btn-success">
                        <i class="ri-add-line"></i> New Agent
                    </a>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-centered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Profile</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Experience</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($agents as $agent)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if ($agent->avatar)
                                                    <img src="{{ asset($agent->avatar) }}" alt="{{ $agent->name }}" class="avatar-sm rounded-circle" style="object-fit: cover;">
                                                @else
                                                    <div class="avatar-sm rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-semibold">
                                                        {{ strtoupper(substr($agent->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div>{{ $agent->name }}</div>
                                            </div>
                                        </td>
                                        <td>{{ $agent->email }}</td>
                                        <td>{{ $agent->phone ?: '-' }}</td>
                                        <td>{{ $agent->address ?: '-' }}</td>
                                        <td>{{ $agent->experience_years }} {{ \Illuminate\Support\Str::plural('year', $agent->experience_years) }}</td>
                                        <td>
                                            <span class="badge {{ $agent->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($agent->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $agent->created_at?->format('d M Y') }}</td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('admin.agent.edit', $agent) }}" class="btn btn-soft-primary btn-sm">
                                                    <i class="ri-pencil-line"></i>
                                                </a>
                                                <form action="{{ route('admin.agent.destroy', $agent) }}" method="POST" onsubmit="return confirm('Delete this agent?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-soft-danger btn-sm">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No agents found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
