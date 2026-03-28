@extends('Frontend.home.master')

@section('title', $property->name . ' | Property Detail')

@section('styles')
<style>
    .property-detail-page { padding: 64px 0 90px; }
    .property-detail-shell { width: min(1180px, calc(100% - 30px)); margin: 0 auto; }
    .property-hero { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(320px, 390px); gap: 28px; align-items: stretch; }
    .property-hero-card, .property-panel, .property-contact-card, .property-action-card { background: #fff; border-radius: 28px; box-shadow: 0 18px 60px rgba(15, 23, 42, 0.08); }
    .property-hero-card { overflow: hidden; position: relative; min-height: 520px; display: flex; align-items: flex-end; background: #0f172a; }
    .property-hero-card img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .property-hero-overlay { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(15, 23, 42, 0.08) 0%, rgba(15, 23, 42, 0.75) 80%); }
    .property-hero-content { position: relative; z-index: 1; width: 100%; padding: 34px; color: #fff; }
    .property-badges { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
    .property-badge { display: inline-flex; align-items: center; padding: 10px 14px; border-radius: 999px; font-size: 13px; font-weight: 700; }
    .property-badge-status { background: rgba(236, 253, 243, 0.18); color: #d1fadf; border: 1px solid rgba(209, 250, 223, 0.3); }
    .property-badge-type { background: rgba(255,255,255,.14); color: #fff; border: 1px solid rgba(255,255,255,.18); }
    .property-title { font-size: clamp(32px, 4vw, 54px); line-height: 1.02; font-weight: 700; margin-bottom: 14px; color: #fff; }
    .property-location { display: inline-flex; align-items: center; gap: 10px; color: rgba(255,255,255,.82); font-size: 16px; margin-bottom: 20px; }
    .property-price-row { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 18px; }
    .property-price-block .label { display: block; font-size: 13px; text-transform: uppercase; letter-spacing: .08em; color: rgba(255,255,255,.68); margin-bottom: 8px; }
    .property-price-block .value { font-size: clamp(28px, 3vw, 42px); line-height: 1; font-weight: 700; color: #fff; }
    .property-hero-stats { display: flex; flex-wrap: wrap; gap: 12px; }
    .property-hero-stat { min-width: 106px; padding: 14px 16px; border-radius: 20px; background: rgba(255,255,255,.12); backdrop-filter: blur(10px); }
    .property-hero-stat .stat-label { display: block; font-size: 12px; color: rgba(255,255,255,.72); margin-bottom: 6px; }
    .property-hero-stat .stat-value { font-size: 18px; font-weight: 700; color: #fff; }
    .property-contact-card { padding: 28px; display: grid; gap: 22px; }
    .property-action-card { padding: 24px; display: grid; gap: 14px; }
    .property-section-kicker { display: inline-block; color: var(--ul-primary); font-size: 13px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; margin-bottom: 10px; }
    .property-contact-title, .property-panel-title { font-size: 28px; line-height: 1.08; font-weight: 700; color: var(--ul-secondary); margin-bottom: 10px; }
    .property-contact-copy, .property-panel-copy { color: #667085; margin: 0; line-height: 1.75; }
    .property-agent { display: flex; align-items: center; gap: 16px; padding: 18px; border-radius: 22px; background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%); }
    .property-agent img { width: 78px; height: 78px; object-fit: cover; border-radius: 24px; flex-shrink: 0; }
    .property-agent-name { font-size: 22px; font-weight: 700; color: var(--ul-secondary); margin-bottom: 2px; }
    .property-agent-role { color: #667085; font-size: 14px; margin-bottom: 10px; }
    .property-agent-links { display: grid; gap: 6px; }
    .property-agent-links a { color: #344054; text-decoration: none; }
    .property-form .field { margin-bottom: 14px; }
    .property-form input, .property-form textarea, .property-form select { width: 100%; padding: 15px 16px; border-radius: 16px; border: 1px solid #dbe4ea; background: #f8fafc; color: var(--ul-secondary); transition: .2s ease; outline: none; }
    .property-form input:focus, .property-form textarea:focus, .property-form select:focus { border-color: var(--ul-primary); background: #fff; }
    .property-form textarea { min-height: 128px; resize: vertical; }
    .property-submit { width: 100%; justify-content: center; border: none; cursor: pointer; }
    .property-body { display: grid; grid-template-columns: minmax(0, 1fr) minmax(300px, 360px); gap: 28px; margin-top: 28px; align-items: start; }
    .property-main-stack, .property-side-stack { display: grid; gap: 24px; }
    .property-panel { padding: 30px; }
    .property-details-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .property-detail-item { border-radius: 20px; background: #f8fafc; padding: 18px 20px; }
    .property-detail-item .label { display: block; font-size: 13px; color: #667085; margin-bottom: 8px; }
    .property-detail-item .value { display: block; font-size: 18px; font-weight: 700; color: var(--ul-secondary); }
    .property-side-note { padding: 24px; border-radius: 24px; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); color: #fff; }
    .property-side-note h4 { font-size: 24px; font-weight: 700; margin-bottom: 12px; color: #fff; }
    .property-side-note p, .property-action-copy { color: rgba(255,255,255,.8); margin: 0; line-height: 1.8; }
    .property-action-copy-dark { color: #667085; margin: 0; line-height: 1.75; }
    .property-actions { display: grid; gap: 18px; }
    .property-inline-actions { display: grid; gap: 12px; }
    .property-alert { border-radius: 18px; padding: 16px 18px; margin-bottom: 24px; }
    .property-alert ul { margin: 0; padding-left: 18px; }
    .property-similar-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    .property-similar-item { border-radius: 22px; overflow: hidden; background: #fff; box-shadow: 0 14px 40px rgba(15, 23, 42, 0.08); }
    .property-similar-item img { width: 100%; height: 190px; object-fit: cover; display: block; }
    .property-similar-item .body { padding: 18px; }
    .property-similar-item h5 { font-size: 20px; font-weight: 700; margin-bottom: 8px; color: var(--ul-secondary); }
    .property-similar-item p { margin-bottom: 12px; color: #667085; }
    @media (max-width: 991px) { .property-hero, .property-body, .property-similar-grid { grid-template-columns: 1fr; } .property-hero-card { min-height: 460px; } }
    @media (max-width: 575px) { .property-detail-shell { width: min(100% - 24px, 1180px); } .property-hero-content, .property-contact-card, .property-panel, .property-action-card { padding: 22px; } .property-details-grid { grid-template-columns: 1fr; } .property-agent { align-items: flex-start; flex-direction: column; } }
</style>
@endsection

@section('content')
<main>
    <div class="ul-breadcrumb">
        <div class="wow animate__fadeInUp">
            <h2 class="ul-breadcrumb-title">{{ $property->name }}</h2>
            <div class="ul-breadcrumb-nav">
                <a href="{{ route('home.index') }}">Home</a>
                <span class="separator"><i class="flaticon-aro-left"></i></span>
                <a href="{{ route('properties.index') }}">Properties</a>
                <span class="separator"><i class="flaticon-aro-left"></i></span>
                <span class="current-page">{{ $property->name }}</span>
            </div>
        </div>
    </div>

    <div class="ul-inner-page-content-wrapper property-detail-page">
        <div class="property-detail-shell">
            @if(session('success'))
                <div class="alert alert-success property-alert">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger property-alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="property-hero">
                <div class="property-hero-card wow animate__fadeInUp">
                    <img src="{{ asset($property->photo ? $property->photo : 'assets/img/project-1.jpg') }}" alt="{{ $property->name }}">
                    <div class="property-hero-overlay"></div>

                    <div class="property-hero-content">
                        <div class="property-badges">
                            <span class="property-badge property-badge-status">{{ ucfirst($property->status ?: 'available') }}</span>
                            <span class="property-badge property-badge-type">{{ $property->type ?: 'Property Listing' }}</span>
                        </div>

                        <h1 class="property-title">{{ $property->name }}</h1>
                        <div class="property-location">
                            <i class="flaticon-maps-and-flags"></i>
                            <span>{{ collect([$property->address, $property->city, $property->country])->filter()->implode(', ') ?: 'Location unavailable' }}</span>
                        </div>

                        <div class="property-price-row">
                            <div class="property-price-block">
                                <span class="label">Listing Price</span>
                                <div class="value">{{ $property->price ?: 'Contact for price' }}</div>
                            </div>

                            <div class="property-hero-stats">
                                <div class="property-hero-stat"><span class="stat-label">Beds</span><span class="stat-value">{{ $property->beds ?: 'N/A' }}</span></div>
                                <div class="property-hero-stat"><span class="stat-label">Baths</span><span class="stat-value">{{ $property->baths ?: 'N/A' }}</span></div>
                                <div class="property-hero-stat"><span class="stat-label">Sqft</span><span class="stat-value">{{ $property->sqft ?: 'N/A' }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="property-contact-card wow animate__fadeInUp">
                    <div>
                        <span class="property-section-kicker">Contact Agent</span>
                        <h2 class="property-contact-title">User Actions</h2>
                        <p class="property-contact-copy">This page now supports the full user journey: save the property, contact the agent, request a viewing, or submit a purchase or rent request.</p>
                    </div>

                    <div class="property-actions">
                        @auth
                            @if(auth()->user()->role === 'user')
                                <div class="property-action-card">
                                    <span class="property-section-kicker">Save Favorite</span>
                                    <p class="property-action-copy-dark">{{ $isFavorited ? 'This property is already in your favorites.' : 'Keep this property in your saved list for later.' }}</p>
                                    <form action="{{ route('properties.favorite.toggle', $property) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="ul-btn property-submit">{{ $isFavorited ? 'Remove Favorite' : 'Save Favorite' }}</button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <div class="property-action-card">
                                <span class="property-section-kicker">Save Favorite</span>
                                <p class="property-action-copy-dark">Sign in as a user to save properties and manage your favorites.</p>
                                <a href="{{ route('customer.login') }}" class="ul-btn property-submit">Login To Save</a>
                            </div>
                        @endauth

                        <div class="property-agent">
                            <img src="{{ asset(optional($property->agent)->avatar ?: 'assets/img/reviewer-img-3.png') }}" alt="Listing Agent">
                            <div>
                                <div class="property-agent-name">{{ optional($property->agent)->name ?: 'Assigned Agent' }}</div>
                                <div class="property-agent-role">Property Agent</div>
                                <div class="property-agent-links">
                                    @if(optional($property->agent)->phone)
                                        <a href="tel:{{ optional($property->agent)->phone }}">{{ optional($property->agent)->phone }}</a>
                                    @endif
                                    @if(optional($property->agent)->email)
                                        <a href="mailto:{{ optional($property->agent)->email }}">{{ optional($property->agent)->email }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('properties.inquiry.store', $property) }}" method="POST" class="property-form">
                            @csrf
                            <span class="property-section-kicker">Contact Agent</span>
                            <div class="field"><input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Your name" required></div>
                            <div class="field"><input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="Phone number"></div>
                            <div class="field"><input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="Email address" required></div>
                            <div class="field"><textarea name="message" placeholder="Tell the agent what you want to know" required>{{ old('message') }}</textarea></div>
                            <button type="submit" class="ul-btn property-submit">Send Inquiry</button>
                        </form>
                    </div>
                </aside>
            </section>

            <section class="property-body">
                <div class="property-main-stack">
                    <article class="property-panel wow animate__fadeInUp">
                        <span class="property-section-kicker">Browse Details</span>
                        <h3 class="property-panel-title">View Property Details</h3>
                        <p class="property-panel-copy">
                            {{ $property->name }} is listed as a {{ strtolower($property->category ?: 'property') }} for
                            {{ strtolower($property->type ?: 'listing') }}. It includes {{ $property->beds ?: 'N/A' }} bedrooms,
                            {{ $property->baths ?: 'N/A' }} bathrooms, and approximately {{ $property->sqft ?: 'N/A' }} square feet
                            of space. The property is located in {{ $property->city ?: 'an unspecified area' }} and is managed by
                            {{ optional($property->agent)->name ?: 'an assigned agent' }}.
                        </p>
                    </article>

                    <article class="property-panel wow animate__fadeInUp">
                        <span class="property-section-kicker">Schedule Viewing</span>
                        <h3 class="property-panel-title">Request A Viewing</h3>
                        @auth
                            @if(auth()->user()->role === 'user')
                                <form action="{{ route('properties.viewing.store', $property) }}" method="POST" class="property-form">
                                    @csrf
                                    <div class="field">
                                        <input type="datetime-local" name="desired_viewing_at" required value="{{ old('desired_viewing_at') }}">
                                    </div>
                                    <div class="field">
                                        <textarea name="message" placeholder="Add your preferred schedule details" required>{{ old('message') }}</textarea>
                                    </div>
                                    <button type="submit" class="ul-btn property-submit">Schedule Viewing</button>
                                </form>
                            @else
                                <p class="property-panel-copy">Viewing requests are available for customer accounts only.</p>
                            @endif
                        @else
                            <p class="property-panel-copy">Login as a user to request a viewing for this property.</p>
                            <a href="{{ route('customer.login') }}" class="ul-btn" style="margin-top:16px;">Login To Schedule</a>
                        @endauth
                    </article>

                    <article class="property-panel wow animate__fadeInUp">
                        <span class="property-section-kicker">Purchase / Rent</span>
                        <h3 class="property-panel-title">Submit Your Request</h3>
                        @auth
                            @if(auth()->user()->role === 'user')
                                <form action="{{ route('properties.order.store', $property) }}" method="POST" class="property-form">
                                    @csrf
                                    <div class="field">
                                        <select name="type" required>
                                            <option value="">Select request type</option>
                                            <option value="purchase" @selected(old('type') === 'purchase')>Purchase Property</option>
                                            <option value="rent" @selected(old('type') === 'rent')>Rent Property</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <textarea name="notes" placeholder="Add any terms or questions">{{ old('notes') }}</textarea>
                                    </div>
                                    <button type="submit" class="ul-btn property-submit">Submit Request</button>
                                </form>
                            @else
                                <p class="property-panel-copy">Purchase and rent requests are available for customer accounts only.</p>
                            @endif
                        @else
                            <p class="property-panel-copy">Login as a user to submit a purchase or rent request.</p>
                            <a href="{{ route('customer.login') }}" class="ul-btn" style="margin-top:16px;">Login To Continue</a>
                        @endauth
                    </article>

                    <article class="property-panel wow animate__fadeInUp">
                        <span class="property-section-kicker">Property Facts</span>
                        <h3 class="property-panel-title">Listing Details</h3>
                        <div class="property-details-grid">
                            <div class="property-detail-item"><span class="label">Category</span><span class="value">{{ $property->category ?: 'N/A' }}</span></div>
                            <div class="property-detail-item"><span class="label">Floor</span><span class="value">{{ $property->floor ?: 'N/A' }}</span></div>
                            <div class="property-detail-item"><span class="label">ZIP Code</span><span class="value">{{ $property->zip_code ?: 'N/A' }}</span></div>
                            <div class="property-detail-item"><span class="label">City</span><span class="value">{{ $property->city ?: 'N/A' }}</span></div>
                            <div class="property-detail-item"><span class="label">Country</span><span class="value">{{ $property->country ?: 'N/A' }}</span></div>
                            <div class="property-detail-item"><span class="label">Status</span><span class="value">{{ ucfirst($property->status ?: 'N/A') }}</span></div>
                        </div>
                    </article>
                </div>

                <aside class="property-side-stack">
                    <div class="property-side-note wow animate__fadeInUp">
                        <h4>User Flow</h4>
                        <p>Register, log in, browse or search, view details, save favorites, contact the agent, request a viewing, and then submit a purchase or rent request from the same property page.</p>
                    </div>
                </aside>
            </section>

            @if($similarProperties->isNotEmpty())
                <section class="property-panel wow animate__fadeInUp" style="margin-top:28px;">
                    <span class="property-section-kicker">Browse More</span>
                    <h3 class="property-panel-title">Similar Properties</h3>
                    <div class="property-similar-grid">
                        @foreach($similarProperties as $similarProperty)
                            <article class="property-similar-item">
                                <img src="{{ asset($similarProperty->photo ? $similarProperty->photo : 'assets/img/project-1.jpg') }}" alt="{{ $similarProperty->name }}">
                                <div class="body">
                                    <h5>{{ $similarProperty->name }}</h5>
                                    <p>{{ collect([$similarProperty->city, $similarProperty->country])->filter()->implode(', ') }}</p>
                                    <a href="{{ route('properties.detail', $similarProperty) }}" class="ul-btn">View Detail</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</main>
@endsection
