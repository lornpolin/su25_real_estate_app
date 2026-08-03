@extends('Frontend.home.master')

@section('content')
<main>
    <div class="ul-breadcrumb">
        <div class="wow animate__fadeInUp">
            <h2 class="ul-breadcrumb-title">Agent Register</h2>
            <div class="ul-breadcrumb-nav">
                <a href="{{ route('home.index') }}">Home</a>
                <span class="separator"><i class="flaticon-aro-left"></i></span>
                <span class="current-page">Agent Register</span>
            </div>
        </div>
    </div>

    <div class="ul-inner-page-content-wrapper" style="background-color: #f2f7fd; padding: 60px 0;">
        <div class="ul-inner-page-container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div style="background:#fff;border-radius:20px;padding:36px;box-shadow:0 10px 40px rgba(0,0,0,.08);">
                        <div style="text-align:center;margin-bottom:24px;">
                            <h3 style="font-weight:700;margin-bottom:6px;">Join as an Agent</h3>
                            <p style="color:#6b7280;margin:0;">Create your agent account, then sign in to add listings and manage leads.</p>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('agent.register.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="experience_years" class="form-label">Experience Years</label>
                                    <input type="number" id="experience_years" name="experience_years" class="form-control" min="0" max="99" value="{{ old('experience_years', 0) }}">
                                </div>
                                <div class="col-12">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" id="address" name="address" class="form-control" value="{{ old('address') }}">
                                </div>
                                <div class="col-12">
                                    <label for="avatar" class="form-label">Profile Photo</label>
                                    <input type="file" id="avatar" name="avatar" class="form-control" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" name="password" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="ul-btn" style="width:100%;border:none;">Create Agent Account</button>
                                </div>
                            </div>
                        </form>

                        <p style="text-align:center;margin:18px 0 0;">
                            Already registered?
                            <a href="{{ route('login') }}" style="color:var(--ul-primary);font-weight:600;">Agent Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
