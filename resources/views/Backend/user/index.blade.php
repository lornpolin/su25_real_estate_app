@extends('Backend.layout.master')

@section('contents')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Manage Users</h4>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card"><div class="card-body"><p class="text-muted mb-1">All Users</p><h4 class="mb-0">{{ $summary['all'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><p class="text-muted mb-1">Staff</p><h4 class="mb-0">{{ $summary['staff'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><p class="text-muted mb-1">Agents</p><h4 class="mb-0">{{ $summary['agents'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><p class="text-muted mb-1">Customers</p><h4 class="mb-0">{{ $summary['customers'] }}</h4></div></div></div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex gap-2 mb-3">
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm {{ empty($role) ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
            <a href="{{ route('admin.users.index', ['role' => 'super-admin']) }}" class="btn btn-sm {{ $role === 'super-admin' ? 'btn-primary' : 'btn-outline-primary' }}">Super Admin</a>
            <a href="{{ route('admin.users.index', ['role' => 'agent']) }}" class="btn btn-sm {{ $role === 'agent' ? 'btn-primary' : 'btn-outline-primary' }}">Agents</a>
            <a href="{{ route('admin.users.index', ['role' => 'user']) }}" class="btn btn-sm {{ $role === 'user' ? 'btn-primary' : 'btn-outline-primary' }}">Customers</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $managedUser)
                        <tr>
                            <td>{{ $managedUser->name }}</td>
                            <td>{{ $managedUser->email }}</td>
                            <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($managedUser->role) }}</span></td>
                            <td>{{ $managedUser->phone ?: 'N/A' }}</td>
                            <td>{{ $managedUser->status ?: 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
