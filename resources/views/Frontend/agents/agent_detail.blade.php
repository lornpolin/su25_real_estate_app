@extends('Frontend.home.master')

@section('title', $agent->name . ' | Agent Profile')

@section('styles')
<style>
    .agent-detail-page {
        padding: 64px 0 90px;
    }

    .agent-detail-shell {
        width: min(1180px, calc(100% - 30px));
        margin: 0 auto;
    }

    .agent-detail-hero {
        display: grid;
        grid-template-columns: minmax(320px, 360px) minmax(0, 1fr);
        gap: 28px;
        align-items: stretch;
    }

    .agent-detail-card,
    .agent-detail-panel,
    .agent-property-card {
        background: #fff;
        border-radius: 28px;
        box-shadow: 0 18px 60px rgba(15, 23, 42, 0.08);
    }

    .agent-detail-card {
        overflow: hidden;
    }

    .agent-detail-photo {
        width: 100%;
        height: 100%;
        min-height: 420px;
        object-fit: cover;
        display: block;
        background: #e5e7eb;
    }

    .agent-detail-panel {
        padding: 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .agent-detail-kicker {
        display: inline-block;
        color: var(--ul-primary);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .agent-detail-name {
        font-size: clamp(34px, 4vw, 56px);
        line-height: 1.02;
        font-weight: 700;
        color: var(--ul-secondary);
        margin-bottom: 10px;
    }

    .agent-detail-role {
        color: #667085;
        font-size: 18px;
        margin-bottom: 24px;
    }

    .agent-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .agent-detail-meta {
        padding: 18px 20px;
        border-radius: 20px;
        background: #f8fafc;
    }

    .agent-detail-meta .label {
        display: block;
        color: #667085;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .agent-detail-meta .value {
        display: block;
        color: var(--ul-secondary);
        font-size: 18px;
        font-weight: 700;
    }

    .agent-detail-body {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 28px;
        margin-top: 28px;
        align-items: start;
    }

    .agent-detail-stack,
    .agent-detail-side {
        display: grid;
        gap: 24px;
    }

    .agent-detail-panel-block {
        padding: 30px;
    }

    .agent-detail-title {
        font-size: 28px;
        font-weight: 700;
        color: var(--ul-secondary);
        margin-bottom: 12px;
    }

    .agent-detail-copy {
        color: #667085;
        line-height: 1.85;
        margin: 0;
    }

    .agent-property-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .agent-property-card {
        overflow: hidden;
    }

    .agent-property-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
    }

    .agent-property-body {
        padding: 20px;
    }

    .agent-property-body h4 {
        font-size: 22px;
        font-weight: 700;
        color: var(--ul-secondary);
        margin-bottom: 8px;
    }

    .agent-property-body p {
        color: #667085;
        margin-bottom: 14px;
    }

    .agent-side-note {
        padding: 24px;
        border-radius: 24px;
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
        color: #fff;
    }

    .agent-side-note h4 {
        color: #fff;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .agent-side-note p {
        color: rgba(255, 255, 255, 0.8);
        margin: 0;
        line-height: 1.8;
    }

    .agent-side-list {
        display: grid;
        gap: 14px;
    }

    .agent-side-list-item {
        padding: 18px 20px;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 18px 60px rgba(15, 23, 42, 0.08);
    }

    .agent-side-list-item .label {
        display: block;
        font-size: 13px;
        color: #667085;
        margin-bottom: 6px;
    }

    .agent-side-list-item .value {
        color: var(--ul-secondary);
        font-weight: 700;
    }

    .agent-contact-form {
        display: grid;
        gap: 14px;
    }

    .agent-contact-form .field {
        margin: 0;
    }

    .agent-contact-form input,
    .agent-contact-form textarea,
    .agent-contact-form select {
        width: 100%;
        padding: 15px 16px;
        border-radius: 16px;
        border: 1px solid #dbe4ea;
        background: #f8fafc;
        color: var(--ul-secondary);
        outline: none;
        transition: border-color .2s ease, background-color .2s ease;
    }

    .agent-contact-form input:focus,
    .agent-contact-form textarea:focus,
    .agent-contact-form select:focus {
        border-color: var(--ul-primary);
        background: #fff;
    }

    .agent-contact-form textarea {
        min-height: 140px;
        resize: vertical;
    }

    .agent-contact-submit {
        width: 100%;
        justify-content: center;
        border: none;
        cursor: pointer;
    }

    .agent-contact-alert {
        border-radius: 18px;
        padding: 16px 18px;
        margin-bottom: 0;
    }

    .agent-contact-alert ul {
        margin: 0;
        padding-left: 18px;
    }

    @media (max-width: 991px) {
        .agent-detail-hero,
        .agent-detail-body,
        .agent-property-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .agent-detail-shell {
            width: min(100% - 24px, 1180px);
        }

        .agent-detail-panel,
        .agent-detail-panel-block {
            padding: 22px;
        }

        .agent-detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<main>
    <div class="ul-breadcrumb">
        <div class="wow animate__fadeInUp">
            <h2 class="ul-breadcrumb-title">{{ $agent->name }}</h2>
            <div class="ul-breadcrumb-nav">
                <a href="{{ route('home.index') }}">Home</a>
                <span class="separator"><i class="flaticon-aro-left"></i></span>
                <a href="{{ route('agent.index') }}">Our Team</a>
                <span class="separator"><i class="flaticon-aro-left"></i></span>
                <span class="current-page">{{ $agent->name }}</span>
            </div>
        </div>
    </div>

    <section class="ul-inner-page-content-wrapper agent-detail-page">
        <div class="agent-detail-shell">
            <section class="agent-detail-hero">
                <div class="agent-detail-card wow animate__fadeInUp">
                    <img src="{{ asset($agent->avatar ?: 'assets/img/team-1.jpg') }}" alt="{{ $agent->name }}" class="agent-detail-photo">
                </div>

                <div class="agent-detail-panel wow animate__fadeInUp">
                    <span class="agent-detail-kicker">Agent Profile</span>
                    <h1 class="agent-detail-name">{{ $agent->name }}</h1>
                    <div class="agent-detail-role">Active Real Estate Agent</div>

                    <div class="agent-detail-grid">
                        <div class="agent-detail-meta">
                            <span class="label">Email</span>
                            <span class="value">{{ $agent->email }}</span>
                        </div>
                        <div class="agent-detail-meta">
                            <span class="label">Phone</span>
                            <span class="value">{{ $agent->phone ?: 'N/A' }}</span>
                        </div>
                        <div class="agent-detail-meta">
                            <span class="label">Experience</span>
                            <span class="value">{{ $agent->experience_years }} {{ \Illuminate\Support\Str::plural('Year', $agent->experience_years) }}</span>
                        </div>
                        <div class="agent-detail-meta">
                            <span class="label">Active Listings</span>
                            <span class="value">{{ $agent->properties_count }}</span>
                        </div>
                        <div class="agent-detail-meta" style="grid-column: 1 / -1;">
                            <span class="label">Address</span>
                            <span class="value">{{ $agent->address ?: 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="agent-detail-body">
                <div class="agent-detail-stack">
                    <article class="agent-detail-panel agent-detail-panel-block wow animate__fadeInUp">
                        <span class="agent-detail-kicker">About Agent</span>
                        <h3 class="agent-detail-title">Professional Profile</h3>
                        <p class="agent-detail-copy">
                            {{ $agent->name }} is an active agent with {{ $agent->experience_years }} {{ \Illuminate\Support\Str::plural('year', $agent->experience_years) }}
                            of experience and {{ $agent->properties_count }} approved {{ \Illuminate\Support\Str::plural('listing', $agent->properties_count) }} currently visible on the platform.
                            Customers can use the listing pages to contact this agent, request viewings, and submit purchase or rent requests.
                        </p>
                    </article>

                    <article class="agent-detail-panel agent-detail-panel-block wow animate__fadeInUp">
                        <span class="agent-detail-kicker">Listings</span>
                        <h3 class="agent-detail-title">Properties By {{ $agent->name }}</h3>

                        <div class="agent-property-grid">
                            @forelse($properties as $property)
                                <article class="agent-property-card">
                                    <img src="{{ asset($property->photo ?: 'assets/img/project-1.jpg') }}" alt="{{ $property->name }}">
                                    <div class="agent-property-body">
                                        <h4>{{ $property->name }}</h4>
                                        <p>{{ collect([$property->city, $property->country])->filter()->implode(', ') }}</p>
                                        <a href="{{ route('properties.detail', $property) }}" class="ul-btn">View Property</a>
                                    </div>
                                </article>
                            @empty
                                <div class="agent-detail-copy">No approved properties available for this agent yet.</div>
                            @endforelse
                        </div>
                    </article>
                </div>

                <aside class="agent-detail-side">
                    @if(session('success'))
                        <div class="alert alert-success agent-contact-alert">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger agent-contact-alert">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="agent-side-note wow animate__fadeInUp">
                        <h4>Quick Contact</h4>
                        <p>Use the property detail pages assigned to this agent to contact them directly, schedule a viewing, or submit a rent or purchase request.</p>
                    </div>

                    <div class="agent-detail-panel agent-detail-panel-block wow animate__fadeInUp">
                        <span class="agent-detail-kicker">Contact This Agent</span>
                        <h3 class="agent-detail-title">Send A Direct Message</h3>

                        @if($properties->isNotEmpty())
                            <form action="{{ route('agent.contact', $agent) }}" method="POST" class="agent-contact-form">
                                @csrf
                                <div class="field">
                                    <select name="property_id" required>
                                        <option value="">Select a property</option>
                                        @foreach($properties as $property)
                                            <option value="{{ $property->id }}" @selected(old('property_id') == $property->id)>{{ $property->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field">
                                    <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Your name" required>
                                </div>
                                <div class="field">
                                    <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="Email address" required>
                                </div>
                                <div class="field">
                                    <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="Phone number">
                                </div>
                                <div class="field">
                                    <textarea name="message" placeholder="Write your message" required>{{ old('message') }}</textarea>
                                </div>
                                <button type="submit" class="ul-btn agent-contact-submit">Contact This Agent</button>
                            </form>
                        @else
                            <p class="agent-detail-copy">This agent does not have any approved properties available for contact routing yet.</p>
                        @endif
                    </div>

                    <div class="agent-side-list">
                        <div class="agent-side-list-item wow animate__fadeInUp">
                            <span class="label">Email</span>
                            <span class="value">{{ $agent->email }}</span>
                        </div>
                        <div class="agent-side-list-item wow animate__fadeInUp">
                            <span class="label">Phone</span>
                            <span class="value">{{ $agent->phone ?: 'N/A' }}</span>
                        </div>
                        <div class="agent-side-list-item wow animate__fadeInUp">
                            <span class="label">Recent Inquiries</span>
                            <span class="value">{{ $recentInquiries->count() }}</span>
                        </div>
                    </div>
                </aside>
            </section>
        </div>
    </section>
</main>
@endsection
