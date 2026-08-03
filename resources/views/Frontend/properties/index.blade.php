@extends('Frontend.home.master')

@section('title', 'Properties | Real Estate')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
/* ===== PROPERTIES LISTING — MODERN REDESIGN ===== */
:root {
    --pl-primary: #3b5fe2;
    --pl-primary-light: #eef1ff;
    --pl-primary-dark: #2a47b0;
    --pl-dark: #1a1e2e;
    --pl-dark-2: #252a3a;
    --pl-text: #555e77;
    --pl-heading: #1a1e2e;
    --pl-border: #e8ecf3;
    --pl-bg: #f7f8fc;
    --pl-white: #ffffff;
    --pl-success: #10b981;
    --pl-warning: #f59e0b;
    --pl-radius: 16px;
    --pl-shadow: 0 4px 25px rgba(0, 0, 0, 0.06);
    --pl-shadow-lg: 0 12px 40px rgba(0, 0, 0, 0.12);
}

/* ── HERO BANNER ── */
.pl-hero {
    position: relative;
    background: linear-gradient(135deg, var(--pl-dark) 0%, var(--pl-dark-2) 100%);
    padding: 110px 0 60px;
    text-align: center;
    overflow: hidden;
}
.pl-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('{{ asset("assets/img/breadcrumb-bg.jpg") }}') center/cover no-repeat;
    opacity: 0.2;
}
.pl-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(26,30,46,0.6) 0%, rgba(26,30,46,0.92) 100%);
}
.pl-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 700px;
    margin: 0 auto;
    padding: 0 20px;
}
.pl-hero-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: rgba(255,255,255,0.5);
    font-size: 14px;
    margin-bottom: 16px;
}
.pl-hero-breadcrumb a { color: rgba(255,255,255,0.7); text-decoration: none; transition: .2s; }
.pl-hero-breadcrumb a:hover { color: var(--pl-primary); }
.pl-hero h1 {
    font-size: clamp(30px, 4.5vw, 48px);
    font-weight: 800;
    color: #fff;
    margin: 0 0 10px;
    letter-spacing: -0.02em;
}
.pl-hero p {
    color: rgba(255,255,255,0.65);
    font-size: 16px;
    margin: 0;
    line-height: 1.6;
}

/* ── CONTAINER ── */
.pl-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ── SEARCH FILTERS ── */
.pl-search-section {
    margin-top: -36px;
    position: relative;
    z-index: 5;
    margin-bottom: 40px;
}
.pl-search-card {
    background: var(--pl-white);
    border-radius: var(--pl-radius);
    box-shadow: var(--pl-shadow-lg);
    padding: 28px;
    border: 1px solid var(--pl-border);
}
.pl-search-row {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr auto;
    gap: 14px;
    align-items: end;
}
.pl-search-group label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: var(--pl-heading);
    text-transform: uppercase;
    letter-spacing: .06em;
    margin-bottom: 6px;
}
.pl-search-input,
.pl-search-select {
    width: 100%;
    height: 48px;
    padding: 0 16px;
    border-radius: 10px;
    border: 1.5px solid var(--pl-border);
    background: var(--pl-bg);
    font-size: 14px;
    color: var(--pl-heading);
    outline: none;
    transition: all .25s;
    font-family: inherit;
}
.pl-search-input:focus,
.pl-search-select:focus {
    border-color: var(--pl-primary);
    background: var(--pl-white);
    box-shadow: 0 0 0 4px rgba(59, 95, 226, 0.08);
}
.pl-search-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23555' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 40px;
}
.pl-search-actions {
    display: flex;
    gap: 10px;
    height: 48px;
}
.pl-btn-search {
    height: 48px;
    padding: 0 28px;
    border-radius: 10px;
    background: var(--pl-primary);
    color: #fff;
    border: none;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all .3s;
    white-space: nowrap;
}
.pl-btn-search:hover {
    background: var(--pl-primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 95, 226, 0.35);
}
.pl-btn-filter {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: var(--pl-bg);
    border: 1.5px solid var(--pl-border);
    color: var(--pl-heading);
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .25s;
    flex-shrink: 0;
}
.pl-btn-filter:hover,
.pl-btn-filter.active {
    background: var(--pl-primary-light);
    border-color: var(--pl-primary);
    color: var(--pl-primary);
}
.pl-advanced-filters {
    display: none;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-top: 18px;
    padding-top: 18px;
    border-top: 1px solid var(--pl-border);
    animation: plSlideDown .35s ease;
}
.pl-advanced-filters.show { display: grid; }
@keyframes plSlideDown {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}
.pl-btn-clear {
    height: 48px;
    padding: 0 24px;
    border-radius: 10px;
    background: var(--pl-bg);
    color: var(--pl-text);
    border: 1.5px solid var(--pl-border);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    transition: all .25s;
    text-decoration: none;
}
.pl-btn-clear:hover {
    background: #fff;
    border-color: var(--pl-primary);
    color: var(--pl-primary);
}

/* ── RESULTS BAR ── */
.pl-results-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 16px;
}
.pl-results-count {
    font-size: 15px;
    color: var(--pl-text);
}
.pl-results-count strong {
    color: var(--pl-heading);
    font-weight: 700;
}
.pl-view-toggles {
    display: flex;
    gap: 6px;
}
.pl-view-toggle {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    border: 1.5px solid var(--pl-border);
    background: var(--pl-white);
    color: var(--pl-text);
    font-size: 15px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .25s;
}
.pl-view-toggle.active,
.pl-view-toggle:hover {
    background: var(--pl-primary);
    border-color: var(--pl-primary);
    color: #fff;
}

/* ── PROPERTY CARDS GRID ── */
.pl-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

/* ── PROPERTY CARD ── */
.pl-card {
    background: var(--pl-white);
    border-radius: var(--pl-radius);
    overflow: hidden;
    box-shadow: var(--pl-shadow);
    border: 1px solid var(--pl-border);
    transition: all .4s cubic-bezier(.4,0,.2,1);
    position: relative;
}
.pl-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--pl-shadow-lg);
    border-color: rgba(59, 95, 226, 0.2);
}

/* Image */
.pl-card-img {
    position: relative;
    aspect-ratio: 16/10.5;
    overflow: hidden;
}
.pl-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .6s cubic-bezier(.4,0,.2,1);
}
.pl-card:hover .pl-card-img img {
    transform: scale(1.08);
}
.pl-card-badges {
    position: absolute;
    top: 14px;
    left: 14px;
    display: flex;
    gap: 8px;
    z-index: 2;
}
.pl-badge {
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    backdrop-filter: blur(8px);
}
.pl-badge-type {
    background: var(--pl-primary);
    color: #fff;
}
.pl-badge-category {
    background: rgba(255,255,255,0.9);
    color: var(--pl-heading);
}
.pl-card-fav {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(8px);
    color: var(--pl-text);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    border: none;
    cursor: pointer;
    transition: all .3s;
    z-index: 2;
    text-decoration: none;
}
.pl-card-fav:hover {
    background: #ef4444;
    color: #fff;
    transform: scale(1.12);
}
.pl-card-img-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(26,30,46,0.5));
    height: 80px;
    pointer-events: none;
}

/* Body */
.pl-card-body {
    padding: 20px 22px 14px;
}
.pl-card-price {
    font-size: 22px;
    font-weight: 800;
    color: var(--pl-primary);
    margin-bottom: 6px;
}
.pl-card-price .period {
    font-size: 13px;
    font-weight: 500;
    color: var(--pl-text);
}
.pl-card-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--pl-heading);
    margin: 0 0 6px;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.pl-card-title a {
    color: inherit;
    text-decoration: none;
    transition: color .2s;
}
.pl-card-title a:hover { color: var(--pl-primary); }
.pl-card-location {
    display: flex;
    align-items: center;
    gap: 6px;
    color: var(--pl-text);
    font-size: 13px;
    margin-bottom: 0;
}
.pl-card-location i {
    color: var(--pl-primary);
    font-size: 12px;
    flex-shrink: 0;
}

/* Footer Stats */
.pl-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 22px;
    border-top: 1px solid var(--pl-border);
}
.pl-card-stats {
    display: flex;
    gap: 16px;
}
.pl-card-stat {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--pl-text);
}
.pl-card-stat i {
    color: var(--pl-primary);
    font-size: 14px;
}
.pl-card-stat strong {
    color: var(--pl-heading);
    font-weight: 700;
}
.pl-card-view-btn {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: var(--pl-primary-light);
    color: var(--pl-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    text-decoration: none;
    transition: all .25s;
}
.pl-card-view-btn:hover {
    background: var(--pl-primary);
    color: #fff;
    transform: scale(1.1);
}

/* ── EMPTY STATE ── */
.pl-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
}
.pl-empty-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: var(--pl-primary-light);
    color: var(--pl-primary);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin-bottom: 20px;
}
.pl-empty h3 {
    font-size: 22px;
    font-weight: 700;
    color: var(--pl-heading);
    margin: 0 0 8px;
}
.pl-empty p {
    color: var(--pl-text);
    font-size: 15px;
    margin: 0 0 20px;
}

/* ── PAGINATION ── */
.pl-pagination {
    display: flex;
    justify-content: center;
    margin-top: 48px;
    margin-bottom: 20px;
}
/* Hide the default Laravel text 'Showing 1 to x of y results' and center the links */
.pl-pagination nav p.text-muted,
.pl-pagination nav > div.d-sm-flex > div:first-child {
    display: none !important;
}
.pl-pagination nav > div.d-sm-flex {
    justify-content: center !important;
}
.pl-pagination .pagination {
    display: flex;
    gap: 6px;
    list-style: none;
    padding: 0;
    margin: 0;
}
.pl-pagination .page-item .page-link {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 600;
    color: var(--pl-heading);
    background: var(--pl-white);
    border: 1.5px solid var(--pl-border);
    text-decoration: none;
    transition: all .25s;
}
.pl-pagination .page-item .page-link:hover {
    background: var(--pl-primary-light);
    border-color: var(--pl-primary);
    color: var(--pl-primary);
}
.pl-pagination .page-item.active .page-link {
    background: var(--pl-primary);
    border-color: var(--pl-primary);
    color: #fff;
    box-shadow: 0 4px 12px rgba(59, 95, 226, 0.3);
}
.pl-pagination .page-item.disabled .page-link {
    opacity: 0.4;
    cursor: not-allowed;
}

/* ── CTA SECTION ── */
.pl-cta {
    background: linear-gradient(135deg, var(--pl-primary) 0%, var(--pl-primary-dark) 100%);
    padding: 60px 0;
    position: relative;
    overflow: hidden;
    margin-top: 60px;
}
.pl-cta::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    right: -100px;
    top: -200px;
}
.pl-cta-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    position: relative;
    z-index: 2;
}
.pl-cta h3 {
    font-size: clamp(20px, 2.5vw, 28px);
    font-weight: 800;
    color: #fff;
    margin: 0 0 8px;
}
.pl-cta p {
    color: rgba(255,255,255,0.8);
    margin: 0;
    font-size: 15px;
}
.pl-cta-btn {
    background: #fff;
    color: var(--pl-primary);
    font-weight: 700;
    padding: 14px 32px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all .3s;
    font-size: 15px;
    flex-shrink: 0;
}
.pl-cta-btn:hover {
    background: var(--pl-dark);
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
}

/* ── RESPONSIVE ── */
@media (max-width: 991px) {
    .pl-search-row { grid-template-columns: 1fr 1fr; }
    .pl-advanced-filters { grid-template-columns: repeat(2, 1fr); }
    .pl-grid { grid-template-columns: repeat(2, 1fr); }
    .pl-cta-inner { flex-direction: column; text-align: center; }
}
@media (max-width: 575px) {
    .pl-search-row { grid-template-columns: 1fr; }
    .pl-advanced-filters { grid-template-columns: 1fr; }
    .pl-grid { grid-template-columns: 1fr; }
    .pl-card-stats { gap: 10px; }
}
</style>
@endsection

@section('content')
<main>
    {{-- ── HERO BANNER ── --}}
    <section class="pl-hero">
        <div class="pl-hero-inner">
            <div class="pl-hero-breadcrumb">
                <a href="{{ route('home.index') }}">Home</a>
                <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i>
                <span style="color:rgba(255,255,255,.85);">Properties</span>
            </div>
            <h1>Find Your Dream Property</h1>
            <p>Browse through our curated collection of premium properties tailored to your lifestyle.</p>
        </div>
    </section>

    <div class="pl-container">

        {{-- ── SEARCH FILTERS ── --}}
        <section class="pl-search-section">
            <form action="{{ route('properties.index') }}" method="GET">
                <div class="pl-search-card">
                    <div class="pl-search-row">
                        <div class="pl-search-group">
                            <label><i class="fa-solid fa-location-dot" style="margin-right:4px;"></i> Location</label>
                            <input type="text" name="location" class="pl-search-input" placeholder="City, Address, or Keyword..." value="{{ request('location') }}">
                        </div>
                        <div class="pl-search-group">
                            <label><i class="fa-solid fa-home" style="margin-right:4px;"></i> Property Type</label>
                            <select name="property_type" class="pl-search-select">
                                <option value="">All Types</option>
                                <option value="Sale" {{ request('property_type') == 'Sale' ? 'selected' : '' }}>For Sale (Buy)</option>
                                <option value="Rent" {{ request('property_type') == 'Rent' ? 'selected' : '' }}>For Rent</option>
                                <option value="Land" {{ request('property_type') == 'Land' ? 'selected' : '' }}>Land</option>
                                <option value="Condo" {{ request('property_type') == 'Condo' ? 'selected' : '' }}>Condo</option>
                                <option value="Apartment" {{ request('property_type') == 'Apartment' ? 'selected' : '' }}>Apartment</option>
                            </select>
                        </div>
                        <div class="pl-search-group">
                            <label><i class="fa-solid fa-bed" style="margin-right:4px;"></i> Bedrooms</label>
                            <select name="beds" class="pl-search-select">
                                <option value="">Any</option>
                                <option value="1" {{ request('beds') == '1' ? 'selected' : '' }}>1+ Beds</option>
                                <option value="2" {{ request('beds') == '2' ? 'selected' : '' }}>2+ Beds</option>
                                <option value="3" {{ request('beds') == '3' ? 'selected' : '' }}>3+ Beds</option>
                                <option value="4" {{ request('beds') == '4' ? 'selected' : '' }}>4+ Beds</option>
                                <option value="5" {{ request('beds') == '5' ? 'selected' : '' }}>5+ Beds</option>
                            </select>
                        </div>
                        <div class="pl-search-actions">
                            <button type="button" class="pl-btn-filter {{ request()->anyFilled(['min_price','max_price','sqft']) ? 'active' : '' }}" id="plFilterToggle">
                                <i class="fa-solid fa-sliders"></i>
                            </button>
                            <button type="submit" class="pl-btn-search">
                                <i class="fa-solid fa-magnifying-glass"></i> Search
                            </button>
                        </div>
                    </div>

                    {{-- Advanced Filters --}}
                    <div class="pl-advanced-filters {{ request()->anyFilled(['min_price','max_price','sqft']) ? 'show' : '' }}" id="plAdvancedFilters">
                        <div class="pl-search-group">
                            <label><i class="fa-solid fa-dollar-sign" style="margin-right:4px;"></i> Min Price</label>
                            <input type="number" name="min_price" class="pl-search-input" placeholder="e.g. 50000" value="{{ request('min_price') }}">
                        </div>
                        <div class="pl-search-group">
                            <label><i class="fa-solid fa-dollar-sign" style="margin-right:4px;"></i> Max Price</label>
                            <input type="number" name="max_price" class="pl-search-input" placeholder="e.g. 500000" value="{{ request('max_price') }}">
                        </div>
                        <div class="pl-search-group">
                            <label><i class="fa-solid fa-vector-square" style="margin-right:4px;"></i> Min Size (sqft)</label>
                            <input type="number" name="sqft" class="pl-search-input" placeholder="e.g. 1000" value="{{ request('sqft') }}">
                        </div>
                        <div class="pl-search-group" style="display:flex; align-items:end;">
                            <a href="{{ route('properties.index') }}" class="pl-btn-clear">
                                <i class="fa-solid fa-rotate-left"></i> Clear All
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </section>
        {{-- ── PROPERTY CARDS ── --}}
        <div class="pl-grid">
            @forelse($properties as $property)
                <article class="pl-card wow animate__fadeInUp">
                    {{-- Image --}}
                    <div class="pl-card-img">
                        <a href="{{ route('properties.detail', $property) }}">
                            <img src="{{ asset($property->photo ? $property->photo : 'assets/img/project-1.jpg') }}" alt="{{ $property->title }}" loading="lazy">
                        </a>
                        <div class="pl-card-badges">   
                                <span class="pl-badge pl-badge-type">
                                    {{ ucfirst($property->type) }}
                                </span>                    
                        </div>
                        @auth
                            @if(auth()->user()->role === 'user')
                                <form action="{{ route('properties.favorite.toggle', $property) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="pl-card-fav" title="Save to favorites">
                                        <i class="fa-regular fa-heart"></i>
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('customer.login') }}" class="pl-card-fav" title="Login to save">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                        @endauth
                        <div class="pl-card-img-overlay"></div>
                    </div>

                    {{-- Body --}}
                    <div class="pl-card-body">
                        <div class="pl-card-price">
                            {{ $property->price ?? '$0' }}
                            <span class="period">/ Property</span>
                        </div>
                        <h3 class="pl-card-title">
                            <a href="{{ route('properties.detail', $property) }}">{{ $property->title }}</a>
                        </h3>
                        <p class="pl-card-location">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ $property->location ?: 'Location unavailable' }}
                        </p>
                    </div>

                    {{-- Footer --}}
                    <div class="pl-card-footer">
                        <div class="pl-card-stats">
                            <div class="pl-card-stat">
                                <i class="fa-solid fa-bed"></i>
                                <strong>{{ $property->bedrooms ?? 0 }}</strong> Beds
                            </div>
                            <div class="pl-card-stat">
                                <i class="fa-solid fa-bath"></i>
                                <strong>{{ $property->bathrooms ?? 0 }}</strong> Baths
                            </div>
                            <div class="pl-card-stat">
                                <i class="fa-solid fa-vector-square"></i>
                                <strong>{{ $property->area ?? 0 }}</strong> sqft
                            </div>
                        </div>
                        <a href="{{ route('properties.detail', $property) }}" class="pl-card-view-btn" title="View Details">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="pl-empty">
                    <div class="pl-empty-icon">
                        <i class="fa-solid fa-building-magnifying-glass"></i>
                    </div>
                    <h3>No Properties Found</h3>
                    <p>No properties match your search criteria. Try adjusting your filters.</p>
                    <a href="{{ route('properties.index') }}" class="pl-btn-search" style="display:inline-flex;">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filters
                    </a>
                </div>
            @endforelse
        </div>

        {{-- ── PAGINATION ── --}}
        @if($properties->hasPages())
            <div class="pl-pagination">
                {{ $properties->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

    {{-- ── CTA SECTION ── --}}
    <section class="pl-cta">
        <div class="pl-container">
            <div class="pl-cta-inner">
                <div>
                    <h3>Can't Find What You're Looking For?</h3>
                    <p>Our agents are ready to help you find the perfect property that suits your needs.</p>
                </div>
                <a href="{{ route('contact.index') }}" class="pl-cta-btn">
                    Contact Our Team <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

</main>
@endsection

@section('scripts')
<script>
    // Toggle advanced filters
    document.getElementById('plFilterToggle')?.addEventListener('click', function() {
        const panel = document.getElementById('plAdvancedFilters');
        panel.classList.toggle('show');
        this.classList.toggle('active');
    });
</script>
@endsection
