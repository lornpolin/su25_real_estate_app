@extends('Frontend.home.master')

@section('title', 'My Favorites')

@section('content')
<main>
    <div class="ul-breadcrumb">
        <div class="wow animate__fadeInUp">
            <h2 class="ul-breadcrumb-title">My Favorites</h2>
            <div class="ul-breadcrumb-nav">
                <a href="{{ route('home.index') }}">Home</a>
                <span class="separator"><i class="flaticon-aro-left"></i></span>
                <span class="current-page">Favorites</span>
            </div>
        </div>
    </div>

    <div class="ul-inner-page-content-wrapper">
        <div class="ul-inner-page-container">
            <div class="row row-cols-md-3 row-cols-2 row-cols-xxs-1 ul-bs-row">
                @forelse($favorites as $favorite)
                    <div class="col wow animate__fadeInUp">
                        <div class="ul-project">
                            <div class="ul-project-img">
                                <img src="{{ asset(optional($favorite->property)->photo ?: 'assets/img/project-1.jpg') }}" alt="Favorite Property">
                            </div>
                            <div class="ul-project-txt">
                                <span class="ul-project-tag">{{ optional($favorite->property)->category ?: 'Property' }}</span>
                                <div class="top">
                                    <div class="left">
                                        <span class="ul-project-price"><span class="number">{{ optional($favorite->property)->price ?: '$0' }}</span></span>
                                        <a href="{{ route('properties.detail', $favorite->property) }}" class="ul-project-title">{{ optional($favorite->property)->name ?: 'Property' }}</a>
                                        <p class="ul-project-location">{{ optional($favorite->property)->city ?: optional($favorite->property)->address }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>No favorite properties yet.</h4>
                    </div>
                @endforelse
            </div>

            <div class="row mt-4">
                <div class="col-12 d-flex justify-content-center">
                    {{ $favorites->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
