@extends('Frontend.home.master')
@section('content')

 <div class="preloader" id="preloader">
        <div class="loader"></div>
</div>

  <main>
        <!-- BREADCRUMB SECTION START -->
        <div class="ul-breadcrumb">
            <div class="wow animate__fadeInUp">
                <h2 class="ul-breadcrumb-title">Our Projects</h2>
                <div class="ul-breadcrumb-nav">
                    <a href="index.html">Home</a>
                    <span class="separator"><i class="flaticon-aro-left"></i></span>
                    <span class="current-page">Our Projects</span>
                </div>
            </div>
        </div>
        <!-- BREADCRUMB SECTION END -->

        <div class="ul-inner-page-content-wrapper ul-projects-page-content-wrapper">
            <div class="ul-inner-page-container">
                <!-- search filters -->
                <style>
                .ul-projects-search-filters input.form-control,
                .ul-projects-search-filters select.form-select {
                    height: clamp(45px, 2.63vw, 50px);
                    border-radius: 10px;
                    padding: 0 clamp(15px, 1.05vw, 20px);
                    border: 1px solid #ddd;
                    font-size: clamp(13px, 0.84vw, 15px);
                    width: 100%;
                    outline: none;
                    box-shadow: none;
                    background-color: #fff;
                    color: #555;
                }
                .ul-projects-search-filters select.form-select {
                    appearance: none;
                    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
                    background-repeat: no-repeat;
                    background-position: right 15px center;
                }
                .ul-projects-search-filters input.form-control:focus,
                .ul-projects-search-filters select.form-select:focus {
                    border-color: var(--ul-primary);
                }
                .ul-projects-search-filters-btns {
                    display: flex;
                    gap: 10px;
                    height: clamp(45px, 2.63vw, 50px);
                }
                .ul-projects-search-filters-expand-btn {
                    border-radius: 10px;
                }
                </style>
                
                <form action="{{ route('properties.index') }}" method="GET" class="ul-projects-search-filters">
                    <div class="row row-cols-lg-4 row-cols-sm-3 row-cols-2 row-cols-xxs-1 justify-content-center align-items-center wow animate__fadeInUp">

                        <div class="col">
                            <input type="text" name="location" class="form-control" placeholder="Location, City, Address" value="{{ request('location') }}">
                        </div>
                        <div class="col">
                            <select name="property_type" id="property_type" class="form-select">
                                <option value="">Select Type</option>
                                <option value="house" {{ request('property_type') == 'house' ? 'selected' : '' }}>House</option>
                                <option value="land" {{ request('property_type') == 'land' ? 'selected' : '' }}>Land</option>
                                <option value="condo" {{ request('property_type') == 'condo' ? 'selected' : '' }}>Condo</option>
                            </select>
                        </div>
                        <div class="col">
                            <select name="beds" id="beds" class="form-select">
                                <option value="">Beds</option>
                                <option value="1" {{ request('beds') == '1' ? 'selected' : '' }}>1+ Beds</option>
                                <option value="2" {{ request('beds') == '2' ? 'selected' : '' }}>2+ Beds</option>
                                <option value="3" {{ request('beds') == '3' ? 'selected' : '' }}>3+ Beds</option>
                                <option value="4" {{ request('beds') == '4' ? 'selected' : '' }}>4+ Beds</option>
                                <option value="5" {{ request('beds') == '5' ? 'selected' : '' }}>5+ Beds</option>
                            </select>
                        </div>
                        <div class="col">
                            <div class="ul-projects-search-filters-btns">
                                <button type="button" class="ul-projects-search-filters-expand-btn" data-bs-toggle="collapse" data-bs-target="#advancedFilters"><i class="flaticon-filter"></i></button>
                                <button type="submit" class="ul-projects-search-filters-btn ul-btn">Search Properties</button>
                            </div>
                        </div>
                    </div>

                    <div id="advancedFilters" class="collapse {{ request()->anyFilled(['min_price', 'max_price', 'sqft']) ? 'show' : '' }}">
                        <div class="ul-projects-search-filters-row-2 row row-cols-lg-4 row-cols-sm-3 row-cols-2 row-cols-xxs-1 justify-content-center wow animate__fadeInUp mt-4">
                            <div class="col">
                                <input type="number" name="min_price" class="form-control" placeholder="Min Price" value="{{ request('min_price') }}">
                            </div>
                            <div class="col">
                                <input type="number" name="max_price" class="form-control" placeholder="Max Price" value="{{ request('max_price') }}">
                            </div>
                            <div class="col">
                                <input type="number" name="sqft" class="form-control" placeholder="Min Size (SqFt)" value="{{ request('sqft') }}">
                            </div>
                            <div class="col">
                                <a href="{{ route('properties.index') }}" class="btn w-100 ul-btn" style="height: clamp(45px, 2.63vw, 50px); display: flex; align-items: center; justify-content: center; border-radius: 10px; background-color: #f1f1f1; color: #333;">Clear Filters</a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- project cards grid -->
                <div class="row row-cols-md-3 row-cols-2 row-cols-xxs-1 ul-bs-row">
                    @forelse($properties as $property)
                    <!-- single project -->
                    <div class="col wow animate__fadeInUp">
                        <div class="ul-project">
                            <div class="ul-project-img"><img src="{{ asset($property->photo ? $property->photo : 'assets/img/project-1.jpg') }}" alt="Project Image"></div>
                            <div class="ul-project-txt">
                                <span class="ul-project-tag">{{ $property->category ?? 'Popular' }}</span>
                                <div class="top">
                                    <div class="left">
                                        <span class="ul-project-price"><span class="number">{{ $property->price ?? '$0' }}</span>/Month</span>
                                        <a href="{{ route('properties.detail', $property) }}" class="ul-project-title">{{ $property->name }}</a>
                                        <p class="ul-project-location">{{ $property->address ? $property->address . ', ' : '' }}{{ $property->city }}</p>
                                    </div>
                                    <div class="right">
                                        <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                    </div>
                                </div>

                                <!-- bottom -->
                                <div class="ul-project-infos">
                                    <!-- single info -->
                                    <div class="ul-project-info">
                                        <span class="icon"><i class="flaticon-bed-color"></i></span>
                                        <span class="text">{{ $property->beds ?? 0 }} Beds</span>
                                    </div>
                                    <!-- single info -->
                                    <div class="ul-project-info">
                                        <span class="icon"><i class="flaticon-bath"></i></span>
                                        <span class="text">{{ $property->baths ?? 0 }} Baths</span>
                                    </div>
                                    <!-- single info -->
                                    <div class="ul-project-info">
                                        <span class="icon"><i class="flaticon-scale"></i></span>
                                        <span class="text">{{ $property->sqft ?? 0 }} m²</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 py-5 text-center">
                        <h4>No properties found matching your criteria.</h4>
                    </div>
                    @endforelse
                </div>
                
                <div class="row mt-5">
                    <div class="col-12 d-flex justify-content-center">
                        {{ $properties->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>



        <!-- APP AD SECTION START -->
        <div class="ul-app-ad ul-app-ad--2 wow animate__fadeInUp">
            <div class="ul-app-ad-container">
                <div class="ul-app-ad-content">
                    <div class="row align-items-start gy-5">
                        <!-- txt -->
                        <div class="col-lg-7">
                            <div class="ul-app-ad-txt">
                                <span class="ul-section-sub-title">Download App</span>
                                <h2 class="ul-section-title">Download Our Real Estate Mobile App <span class="colored">15% Off</span></h2>
                                <div class="ul-app-ad-btns">
                                    <button>
                                        <i class="flaticon-play"></i>
                                        <span>
                                            <span class="sub-title">Get in on</span>
                                            <span class="title">Apps Store</span>
                                        </span>
                                    </button>
                                    <button>
                                        <i class="flaticon-play"></i>
                                        <span>
                                            <span class="sub-title">Get in on</span>
                                            <span class="title">Google Play</span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- img -->
                        <div class="col-lg-5">
                            <div class="ul-app-ad-imgs">
                                <div class="ul-app-ad-img">
                                    <!-- qr code -->
                                    <img src="{{ asset('assets/img/app-ad-qr-code.jpg') }}" alt="QR Code" class="ul-app-ad-qr-code">
                                    <!-- app screenshot 1 -->
                                    <img src="{{ asset('assets/img/app-ad-ss-1.png') }}" alt="App screenshot" class="ul-app-ad-ss-1">
                                </div>
                                <div class="ul-app-ad-img">
                                    <!-- app screenshot 2 -->
                                    <img src="{{ asset('assets/img/app-ad-ss-2.png') }}" alt="App Screenshot" class="ul-app-ad-ss-2">
                                </div>

                                <!-- vector -->
                                <img src="{{ asset('assets/img/app-ad-img-vector.svg') }}" alt="vector" class="vector">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- APP AD SECTION END -->
    </main>
@endsection
