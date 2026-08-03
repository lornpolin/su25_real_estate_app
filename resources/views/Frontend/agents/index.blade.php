@extends('Frontend.home.master')

@section('title', 'Our Agents')

@section('styles')
<style>
    .agent-page {
        padding: 64px 0 90px;
    }

    .agent-page-shell {
        width: min(1180px, calc(100% - 30px));
        margin: 0 auto;
    }

    .agent-page-intro {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(280px, 360px);
        gap: 24px;
        margin-bottom: 30px;
    }

    .agent-page-panel,
    .agent-card {
        background: #fff;
        border-radius: 28px;
        box-shadow: 0 18px 60px rgba(15, 23, 42, 0.08);
    }

    .agent-page-panel {
        padding: 28px;
    }

    .agent-page-kicker {
        display: inline-block;
        color: var(--ul-primary);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .agent-page-title {
        font-size: clamp(28px, 3vw, 44px);
        line-height: 1.04;
        font-weight: 700;
        color: var(--ul-secondary);
        margin-bottom: 12px;
    }

    .agent-page-copy {
        color: #667085;
        line-height: 1.8;
        margin: 0;
    }

    .agent-page-metric {
        display: grid;
        gap: 12px;
        align-content: center;
        height: 100%;
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
        color: #fff;
    }

    .agent-page-metric h3 {
        font-size: 40px;
        font-weight: 700;
        color: #fff;
        margin: 0;
    }

    .agent-page-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .agent-card {
        overflow: hidden;
    }

    .agent-card-media {
        position: relative;
        height: 260px;
        overflow: hidden;
        background: #e5e7eb;
    }

    .agent-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .agent-card-badge {
        position: absolute;
        top: 18px;
        left: 18px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(255,255,255,.92);
        color: var(--ul-secondary);
        font-size: 12px;
        font-weight: 700;
    }

    .agent-card-body {
        padding: 22px;
    }

    .agent-card-name {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--ul-secondary);
    }

    .agent-card-role {
        color: var(--ul-primary);
        font-weight: 600;
        margin-bottom: 14px;
    }

    .agent-card-meta {
        display: grid;
        gap: 10px;
        margin-bottom: 16px;
        color: #475467;
        font-size: 14px;
    }

    .agent-card-meta span {
        display: block;
    }

    .agent-card-foot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 16px;
        border-top: 1px solid #eef2f6;
    }

    .agent-card-stat {
        color: #667085;
        font-size: 14px;
    }

    .agent-card-contact {
        color: var(--ul-secondary);
        text-decoration: none;
        font-weight: 700;
    }

    @media (max-width: 1199px) {
        .agent-page-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 991px) {
        .agent-page-intro,
        .agent-page-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575px) {
        .agent-page-shell {
            width: min(100% - 24px, 1180px);
        }

        .agent-page-intro,
        .agent-page-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="preloader" id="preloader">
    <div class="loader"></div>
</div>

<main>
    <div class="ul-breadcrumb">
        <div class="wow animate__fadeInUp">
            <h2 class="ul-breadcrumb-title">Our Agents</h2>
            <div class="ul-breadcrumb-nav">
                <a href="{{ route('home.index') }}">Home</a>
                <span class="separator"><i class="flaticon-aro-left"></i></span>
                <span class="current-page">Our Agents</span>
            </div>
        </div>
    </div>

    <section class="ul-inner-page-content-wrapper agent-page">
        <div class="agent-page-shell">
            <div class="agent-page-intro wow animate__fadeInUp">
                <div class="agent-page-panel">
                    <span class="agent-page-kicker">Meet The Team</span>
                    <h1 class="agent-page-title">Professional Agents Backed By Real Listings</h1>
                    <p class="agent-page-copy">Our professional agents are committed to helping you find the 
                        perfect property with confidence. With verified listings and up-to-date market knowledge, 
                        we ensure that every property you explore is genuine and carefully selected. Whether you are buying, 
                        selling, or renting, our experienced team is here to guide you through every step of the process.</p>
                </div>

                <div class="agent-page-panel agent-page-metric">
                    <span class="agent-page-kicker" style="color:#c7d2fe;">Active Agents</span>
                    <h3>{{ $agents->total() }}</h3>
                    <p class="agent-page-copy">Only agents marked as active are shown on the frontend.</p>
                </div>
            </div>

            <div class="agent-page-grid">
                @forelse($agents as $agent)
                    <article class="agent-card wow animate__fadeInUp">
                        <div class="agent-card-media">
                            <img src="{{ asset($agent->avatar ?: 'assets/img/team-1.jpg') }}" alt="{{ $agent->name }}">
                            <div class="agent-card-badge">{{ $agent->experience_years }} {{ \Illuminate\Support\Str::plural('Year', $agent->experience_years) }}</div>
                        </div>

                        <div class="agent-card-body">
                            <h3 class="agent-card-name"><a href="{{ route('agent.show', $agent) }}">{{ $agent->name }}</a></h3>
                            <div class="agent-card-role">Real Estate Agent</div>

                            <div class="agent-card-meta">
                                <span>Email: {{ $agent->email }}</span>
                                <span>Phone: {{ $agent->phone ?: 'N/A' }}</span>
                                <span>Address: {{ $agent->address ?: 'N/A' }}</span>
                            </div>

                            <div class="agent-card-foot">
                                <div class="agent-card-stat">{{ $agent->properties_count }} active listings</div>
                                <a href="{{ route('agent.show', $agent) }}" class="agent-card-contact">View Profile</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="agent-page-panel">
                        <h3 class="agent-page-title" style="font-size:28px;">No active agents found.</h3>
                        <p class="agent-page-copy">Create or activate agent accounts in the backend to show them here.</p>
                    </div>
                @endforelse
            </div>

            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    {{ $agents->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
