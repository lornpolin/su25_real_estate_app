@csrf

<div class="row">
    <div class="col-md-12 mb-3">
        <label for="avatar" class="form-label">Profile Image</label>
        <input type="file" id="avatar" name="avatar" class="form-control @error('avatar') is-invalid @enderror">
        @error('avatar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if (!empty($agent?->avatar))
            <div class="mt-2">
                <img src="{{ asset($agent->avatar) }}" alt="{{ $agent->name }}" class="rounded border" style="width: 90px; height: 90px; object-fit: cover;">
            </div>
        @endif
    </div>

    <div class="col-md-6 mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $agent->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter agent name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $agent->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter agent email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $agent->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter phone number">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="experience_years" class="form-label">Experience (Years)</label>
        <input type="number" id="experience_years" name="experience_years" min="0" value="{{ old('experience_years', $agent->experience_years ?? 0) }}" class="form-control @error('experience_years') is-invalid @enderror">
        @error('experience_years')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8 mb-3">
        <label for="address" class="form-label">Address</label>
        <input type="text" id="address" name="address" value="{{ old('address', $agent->address ?? '') }}" class="form-control @error('address') is-invalid @enderror" placeholder="Enter address">
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
            <option value="active" {{ old('status', $agent->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $agent->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="password" class="form-label">Password {{ isset($agent) ? '(leave blank to keep current)' : '' }}</label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm password">
    </div>
</div>

<div class="text-end">
    <button type="submit" class="btn btn-success">{{ $submitLabel }}</button>
    <a href="{{ route('admin.agent.index') }}" class="btn btn-danger">Cancel</a>
</div>
