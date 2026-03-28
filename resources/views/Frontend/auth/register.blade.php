@extends('Frontend.home.master')
@section('content')

<div class="preloader" id="preloader">
    <div class="loader"></div>
</div>

<main>
    <!-- BREADCRUMB SECTION START -->
    <div class="ul-breadcrumb">
        <div class="wow animate__fadeInUp">
            <h2 class="ul-breadcrumb-title">Create Account</h2>
            <div class="ul-breadcrumb-nav">
                <a href="{{ route('home.index') }}">Home</a>
                <span class="separator"><i class="flaticon-aro-left"></i></span>
                <span class="current-page">Create Account</span>
            </div>
        </div>
    </div>
    <!-- BREADCRUMB SECTION END -->

    <div class="ul-inner-page-content-wrapper" style="background-color: #f2f7fd; padding: 60px 0;">
        <div class="ul-inner-page-container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7 col-sm-10">
                    <div class="wow animate__fadeInUp" style="background: #fff; border-radius: 20px; padding: clamp(30px, 3vw, 50px); box-shadow: 0 8px 40px rgba(0,0,0,0.08);">

                        <!-- Header -->
                        <div style="text-align: center; margin-bottom: 30px;">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--ul-primary), #7c6ff7); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                                <i class="flaticon-user" style="font-size: 28px; color: #fff;"></i>
                            </div>
                            <h3 style="font-weight: 700; font-size: 24px; margin-bottom: 5px;">Join Us</h3>
                            <p style="color: #888; font-size: 14px;">Create your account to explore properties</p>
                        </div>

                        <!-- Error Messages -->
                        @if($errors->any())
                        <div style="background: #fff5f5; border: 1px solid #fed7d7; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px;">
                            @foreach($errors->all() as $error)
                            <p style="color: #c53030; margin: 0; font-size: 13px; margin-bottom: 4px;"><i class="flaticon-info" style="margin-right: 5px;"></i>{{ $error }}</p>
                            @endforeach
                        </div>
                        @endif

                        <!-- Register Form -->
                        <form action="{{ route('customer.register.submit') }}" method="POST">
                            @csrf

                            <div style="margin-bottom: 20px;">
                                <label for="name" style="font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px; color: #333;">Full Name</label>
                                <div style="position: relative;">
                                    <i class="flaticon-user" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 16px;"></i>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                        placeholder="Your full name"
                                        style="width: 100%; height: 50px; border: 1px solid #e2e2e2; border-radius: 12px; padding: 0 15px 0 42px; font-size: 14px; transition: border-color 0.3s; outline: none; background: #fafafa;">
                                </div>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <label for="email" style="font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px; color: #333;">Email Address</label>
                                <div style="position: relative;">
                                    <i class="flaticon-mail" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 16px;"></i>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                        placeholder="you@example.com"
                                        style="width: 100%; height: 50px; border: 1px solid #e2e2e2; border-radius: 12px; padding: 0 15px 0 42px; font-size: 14px; transition: border-color 0.3s; outline: none; background: #fafafa;">
                                </div>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <label for="password" style="font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px; color: #333;">Password</label>
                                <div style="position: relative;">
                                    <i class="flaticon-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 16px;"></i>
                                    <input type="password" name="password" id="password" required
                                        placeholder="Min. 8 characters"
                                        style="width: 100%; height: 50px; border: 1px solid #e2e2e2; border-radius: 12px; padding: 0 15px 0 42px; font-size: 14px; transition: border-color 0.3s; outline: none; background: #fafafa;">
                                </div>
                            </div>

                            <div style="margin-bottom: 25px;">
                                <label for="password_confirmation" style="font-weight: 600; font-size: 13px; display: block; margin-bottom: 6px; color: #333;">Confirm Password</label>
                                <div style="position: relative;">
                                    <i class="flaticon-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 16px;"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation" required
                                        placeholder="Re-enter password"
                                        style="width: 100%; height: 50px; border: 1px solid #e2e2e2; border-radius: 12px; padding: 0 15px 0 42px; font-size: 14px; transition: border-color 0.3s; outline: none; background: #fafafa;">
                                </div>
                            </div>

                            <div style="margin-bottom: 25px;">
                                <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 13px; color: #666; cursor: pointer;">
                                    <input type="checkbox" required style="accent-color: var(--ul-primary); width: 16px; height: 16px; margin-top: 2px;">
                                    I agree to the <a href="#" style="color: var(--ul-primary); text-decoration: none;">Terms of Service</a> and <a href="#" style="color: var(--ul-primary); text-decoration: none;">Privacy Policy</a>
                                </label>
                            </div>

                            <button type="submit" class="ul-btn" style="width: 100%; height: 50px; border-radius: 12px; font-size: 15px; font-weight: 600; border: none; cursor: pointer;">
                                Create Account
                            </button>
                        </form>

                        <!-- Divider -->
                        <div style="display: flex; align-items: center; margin: 25px 0; gap: 12px;">
                            <div style="flex: 1; height: 1px; background: #e8e8e8;"></div>
                            <span style="font-size: 12px; color: #aaa; text-transform: uppercase; letter-spacing: 1px;">or</span>
                            <div style="flex: 1; height: 1px; background: #e8e8e8;"></div>
                        </div>

                        <!-- Login Link -->
                        <p style="text-align: center; font-size: 14px; color: #666; margin: 0;">
                            Already have an account?
                            <a href="{{ route('customer.login') }}" style="color: var(--ul-primary); font-weight: 600; text-decoration: none;">Sign In</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .ul-inner-page-content-wrapper input:focus {
        border-color: var(--ul-primary) !important;
        background: #fff !important;
    }
</style>

@endsection
