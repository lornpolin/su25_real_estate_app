@extends('Frontend.home.master')
@section('content')

<body>
    <div class="preloader" id="preloader">
        <div class="loader"></div>
    </div>

    <!-- SIDEBAR SECTION START -->
    <div class="ul-sidebar">
        <!-- header -->
        <div class="ul-sidebar-header">
            <div class="ul-sidebar-header-logo">
                <a href="index.html">
                    <img src="assets/img/logo-dark.svg" alt="logo" class="logo">
                </a>
            </div>
            <!-- sidebar closer -->
            <button class="ul-sidebar-closer"><i class="flaticon-close"></i></button>
        </div>

        <div class="ul-sidebar-header-nav-wrapper d-block d-lg-none"></div>

        <p class="ul-sidebar-descr d-none d-lg-flex">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo magni quis illum iste, omnis sapiente, voluptatum tempora id culpa exercitationem sint sequi officia labore inventore corporis consequuntur dolor numquam, ea cupiditate ipsa dignissimos nostrum. Laboriosam voluptatem qui assumenda nostrum nesciunt, illum iste id nulla unde facilis, explicabo officia. Quae, officia.</p>

        <div class="ul-sidebar-slider-wrapper d-none d-lg-flex">
            <div class="ul-sidebar-slider-nav ul-slider-nav">
                <button class="prev"><i class="flaticon-arrow"></i></button>
                <button class="next"><i class="flaticon-right-arrow"></i></button>
            </div>

            <div class="slider-wrapper">
                <div class="ul-sidebar-slider swiper">
                    <div class="swiper-wrapper">
                        <!-- single project -->
                        <div class="swiper-slide">
                            <div class="ul-project">
                                <div class="ul-project-img"><img src="assets/img/project-3.jpg" alt="Project Image"></div>
                                <div class="ul-project-txt">
                                    <span class="ul-project-tag">Popular</span>
                                    <div class="top">
                                        <div class="left">
                                            <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                            <a href="project-details.html" class="ul-project-title">Faulkner Ave</a>
                                            <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                        </div>
                                        <div class="right">
                                            <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                        </div>
                                    </div>

                                    <!-- bottom -->
                                    <div class="ul-project-infos ul-featured-property-infos">
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bed-color"></i></span>
                                            <span class="text">3 Beds</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bath"></i></span>
                                            <span class="text">2 Bathrooms</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- single project -->
                        <div class="swiper-slide">
                            <div class="ul-project">
                                <div class="ul-project-img"><img src="assets/img/project-1.jpg" alt="Project Image"></div>
                                <div class="ul-project-txt">
                                    <span class="ul-project-tag">Popular</span>
                                    <div class="top">
                                        <div class="left">
                                            <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                            <a href="project-details.html" class="ul-project-title">Palm Harbor</a>
                                            <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                        </div>
                                        <div class="right">
                                            <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                        </div>
                                    </div>

                                    <!-- bottom -->
                                    <div class="ul-project-infos ul-featured-property-infos">
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bed-color"></i></span>
                                            <span class="text">3 Beds</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bath"></i></span>
                                            <span class="text">2 Bathrooms</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- single project -->
                        <div class="swiper-slide">
                            <div class="ul-project">
                                <div class="ul-project-img"><img src="{{ asset('assets/img/project-4.jpg') }}" alt="Project Image"></div>
                                <div class="ul-project-txt">
                                    <span class="ul-project-tag">Popular</span>
                                    <div class="top">
                                        <div class="left">
                                            <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                            <a href="project-details.html" class="ul-project-title">St. Crystal</a>
                                            <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                        </div>
                                        <div class="right">
                                            <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                        </div>
                                    </div>

                                    <!-- bottom -->
                                    <div class="ul-project-infos ul-featured-property-infos">
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bed-color"></i></span>
                                            <span class="text">3 Beds</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bath"></i></span>
                                            <span class="text">2 Bathrooms</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- sidebar footer -->
        <div class="ul-sidebar-footer">
            <span class="ul-sidebar-footer-title">Follow us</span>

            <div class="ul-sidebar-footer-social">
                <a href="#"><i class="flaticon-facebook"></i></a>
                <a href="#"><i class="flaticon-twitter"></i></a>
                <a href="#"><i class="flaticon-instagram"></i></a>
                <a href="#"><i class="flaticon-linkedin"></i></a>
            </div>
        </div>
    </div>
    <!-- SIDEBAR SECTION END -->

    <!-- SEARCH MODAL SECTION START -->
    <div class="ul-search-form-wrapper flex-grow-1 flex-shrink-0">
        <button class="ul-search-closer"><i class="flaticon-close"></i></button>

        <form action="#" class="ul-search-form">
            <div class="ul-search-form-right">
                <input type="search" name="search" id="ul-search" placeholder="Search Here">
                <button type="submit"><span class="icon"><i class="flaticon-search"></i></span></button>
            </div>
        </form>
    </div>
    <!-- SEARCH MODAL SECTION END -->



    <main>
        <!-- BANNER SECTION START -->
        <section class="ul-banner">
            <!-- top -->
            <div class="top">
                <div class="ul-banner-slider swiper">
                    <div class="swiper-wrapper">
                        <!-- single slide -->
                        <div class="swiper-slide">
                            <div class="ul-banner-slide">
                                <div class="ul-banner-container">
                                    <div class="row align-items-center flex-sm-row flex-column-reverse">
                                        <!-- banner text -->
                                        <div class="col-md-9 col-sm-8">
                                            <span class="ul-banner-slide-shadow-title">REALESTICS</span>
                                            <div class="ul-banner-slide-txt wow animate__fadeInUp">
                                                <span class="ul-banner-slide-sub-title">your Luxury Residence</span>
                                                <h1 class="ul-banner-slide-title">Top Notch Living Space For Life</h1>
                                                <p class="ul-banner-slide-descr">Over 1 million+ homes for sale available on the website, we can match you with a house you will want to call home.</p>
                                                <div class="ul-banner-slide-btns">
                                                    <a href="projects.html" class="ul-btn">Explore Properties</a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- banner image -->
                                        <div class="col-md-3 col-sm-4">
                                            <div class="ul-banner-slide-img wow animate__fadeInUp">
                                                <img src="assets/img/banner-img-1.png" alt="Banner Image">
                                                <a href="https://youtu.be/4jnzf1yj48M?si=owDQ6MQLmVy0r56E" data-fslightbox="video" class="ul-banner-slide-video-btn"><i class="flaticon-play"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slide -->
                        <div class="swiper-slide">
                            <div class="ul-banner-slide">
                                <div class="ul-banner-container">
                                    <div class="row align-items-center flex-sm-row flex-column-reverse">
                                        <!-- banner text -->
                                        <div class="col-md-9 col-sm-8">
                                            <span class="ul-banner-slide-shadow-title">REALESTICS</span>
                                            <div class="ul-banner-slide-txt wow animate__fadeInUp">
                                                <span class="ul-banner-slide-sub-title">your Luxury Residence</span>
                                                <h1 class="ul-banner-slide-title">Top Notch Living Space For Life</h1>
                                                <p class="ul-banner-slide-descr">Over 1 million+ homes for sale available on the website, we can match you with a house you will want to call home.</p>
                                                <div class="ul-banner-slide-btns">
                                                    <a href="projects.html" class="ul-btn">Explore Properties</a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- banner image -->
                                        <div class="col-md-3 col-sm-4">
                                            <div class="ul-banner-slide-img wow animate__fadeInUp">
                                                <img src="assets/img/banner-img-1.png" alt="Banner Image">
                                                <a href="https://youtu.be/4jnzf1yj48M?si=owDQ6MQLmVy0r56E" data-fslightbox="video" class="ul-banner-slide-video-btn"><i class="flaticon-play"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slide -->
                        <div class="swiper-slide">
                            <div class="ul-banner-slide">
                                <div class="ul-banner-container">
                                    <div class="row align-items-center flex-sm-row flex-column-reverse">
                                        <!-- banner text -->
                                        <div class="col-md-9 col-sm-8">
                                            <span class="ul-banner-slide-shadow-title">REALESTICS</span>
                                            <div class="ul-banner-slide-txt wow animate__fadeInUp">
                                                <span class="ul-banner-slide-sub-title">your Luxury Residence</span>
                                                <h1 class="ul-banner-slide-title">Top Notch Living Space For Life</h1>
                                                <p class="ul-banner-slide-descr">Over 1 million+ homes for sale available on the website, we can match you with a house you will want to call home.</p>
                                                <div class="ul-banner-slide-btns">
                                                    <a href="projects.html" class="ul-btn">Explore Properties</a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- banner image -->
                                        <div class="col-md-3 col-sm-4">
                                            <div class="ul-banner-slide-img wow animate__fadeInUp">
                                                <img src="assets/img/banner-img-1.png" alt="Banner Image">
                                                <a href="https://youtu.be/4jnzf1yj48M?si=owDQ6MQLmVy0r56E" data-fslightbox="video" class="ul-banner-slide-video-btn"><i class="flaticon-play"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- bottom -->
            <div class="bottom">
                <div class="left wow animate__fadeInUp">
                    <div class="ul-banner-address-slider swiper">
                        <div class="swiper-wrapper">
                            <!-- single slide -->
                            <div class="swiper-slide">
                                <span class="address-1">Los Angeles, CA</span>
                                <span class="address-2">1901 Cutter Lane</span>
                            </div>

                            <!-- single slide -->
                            <div class="swiper-slide">
                                <span class="address-1">Los Angeles, LA</span>
                                <span class="address-2">1901 Cutter Lane</span>
                            </div>

                            <!-- single slide -->
                            <div class="swiper-slide">
                                <span class="address-1">New York</span>
                                <span class="address-2">1901 Cutter Lane</span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="right wow animate__fadeInUp">
                    <div class="ul-banner-slider-pagination"></div>
                    <div class="ul-banner-slider-nav ul-slider-nav">
                        <button class="prev"><i class="flaticon-left"></i></button>
                        <button class="next"><i class="flaticon-right"></i></button>
                    </div>
                </div>
            </div>
        </section>
        <!-- BANNER SECTION END -->
        <!-- WHY CHOOSE US SECTION START -->
        <section class="ul-why-choose-us ul-section-spacing wow animate__fadeInUp">
            <div class="ul-container">
                <div class="row row-cols-lg-2 row-cols-1 align-items-center">
                    <div class="col">
                        <!-- <div class="d-flex justify-content-end"> -->
                        <div class="ul-why-choose-us-imgs">
                            <div class="img"><img src="assets/img/why-choose-img-1.jpg" alt="image"></div>
                            <div class="img">
                                <img src="assets/img/why-choose-img-2.jpg" alt="image">
                                <!-- icon -->
                                <div class="icon"><i class="flaticon-home-agreement"></i></div>
                            </div>
                        </div>
                        <!-- </div> -->
                    </div>

                    <!-- txt -->
                    <div class="col">
                        <div class="ul-why-choose-us-txt">
                            <span class="ul-section-sub-title">Why choose us</span>
                            <h2 class="ul-section-title">We Bring Your Dream Homes to Reality</h2>
                            <p class="ul-why-choose-us-heading-descr">We offer perfect real estate services</p>

                            <div class="ul-why-choose-us-list">
                                <div class="ul-why-choose-us-list-item">
                                    <div class="icon"><i class="flaticon-property"></i></div>
                                    <div class="txt">
                                        <h3 class="ul-why-choose-us-list-item-title">Property Management</h3>
                                        <p class="ul-why-choose-us-list-item-descr">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit perspiciatis adipisci quas facere a!</p>
                                    </div>
                                </div>

                                <div class="ul-why-choose-us-list-item">
                                    <div class="icon"><i class="flaticon-list-1"></i></div>
                                    <div class="txt">
                                        <h3 class="ul-why-choose-us-list-item-title">Mortgage Services</h3>
                                        <p class="ul-why-choose-us-list-item-descr">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit perspiciatis adipisci quas facere a!</p>
                                    </div>
                                </div>

                                <div class="ul-why-choose-us-list-item">
                                    <div class="icon"><i class="flaticon-change"></i></div>
                                    <div class="txt">
                                        <h3 class="ul-why-choose-us-list-item-title">Financing made easy</h3>
                                        <p class="ul-why-choose-us-list-item-descr">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit perspiciatis adipisci quas facere a!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- WHY CHOOSE US SECTION END -->


     

        @if(false)
        <!-- FEATURED PROPERTIES SECTION START -->
        <section class="ul-featured-properties ul-section-spacing">
            <!-- section title slider -->
            <div class="ul-featured-properties-title-slider splide">
                <div class="splide__track">
                    <ul class="splide__list">
                        <li class="splide__slide">
                            <h2 class="ul-featured-properties-title-txt"><i class="flaticon-star"></i> Featured Properties</h2>
                        </li>
                        <li class="splide__slide">
                            <h2 class="ul-featured-properties-title-txt"><i class="flaticon-star"></i> Featured Properties</h2>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- properties slider -->
            <div class="ul-featured-properties-slider-wrapper wow animate__fadeInUp">
                <div class="ul-featured-properties-slider swiper">
                    <div class="swiper-wrapper">
                        <!-- single property slider item -->
                        <div class="swiper-slide">
                            <div class="ul-featured-property ul-project">
                                <div>
                                    <div class="header">
                                        <div class="left"><span class="index">01</span></div>
                                        <div class="right">
                                            <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                        </div>
                                    </div>
                                    <a href="project-details.html" class="ul-project-title">Palm Harbor</a>
                                    <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                </div>
                                <div class="ul-project-img">
                                    <img src="assets/img/project-2.jpg" alt="Project Image">
                                    <span class="ul-project-tag">Popular</span>
                                </div>
                                <div class="ul-project-txt">
                                    <!-- price -->
                                    <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                    <!-- infos -->
                                    <div class="ul-project-infos ul-featured-property-infos">
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bed-color"></i></span>
                                            <span class="text">3 Beds</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bath"></i></span>
                                            <span class="text">2 Bathrooms</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-scale"></i></span>
                                            <span class="text">6x7.5 m²</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- single property slider item -->
                        <div class="swiper-slide">
                            <div class="ul-featured-property ul-project">
                                <div>
                                    <div class="header">
                                        <div class="left"><span class="index">02</span></div>
                                        <div class="right">
                                            <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                        </div>
                                    </div>
                                    <a href="project-details.html" class="ul-project-title">Cove Red</a>
                                    <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                </div>
                                <div class="ul-project-img">
                                    <img src="assets/img/project-6.jpg" alt="Project Image">
                                    <span class="ul-project-tag">Popular</span>
                                </div>
                                <div class="ul-project-txt">
                                    <!-- price -->
                                    <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                    <!-- infos -->
                                    <div class="ul-project-infos ul-featured-property-infos">
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bed-color"></i></span>
                                            <span class="text">3 Beds</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bath"></i></span>
                                            <span class="text">2 Bathrooms</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-scale"></i></span>
                                            <span class="text">6x7.5 m²</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- single property slider item -->
                        <div class="swiper-slide">
                            <div class="ul-featured-property ul-project">
                                <div>
                                    <div class="header">
                                        <div class="left"><span class="index">03</span></div>
                                        <div class="right">
                                            <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                        </div>
                                    </div>
                                    <a href="project-details.html" class="ul-project-title">Tarpon Bay</a>
                                    <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                </div>
                                <div class="ul-project-img">
                                    <img src="assets/img/project-1.jpg" alt="Project Image">
                                    <span class="ul-project-tag">Popular</span>
                                </div>
                                <div class="ul-project-txt">
                                    <!-- price -->
                                    <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                    <!-- infos -->
                                    <div class="ul-project-infos ul-featured-property-infos">
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bed-color"></i></span>
                                            <span class="text">3 Beds</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bath"></i></span>
                                            <span class="text">2 Bathrooms</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-scale"></i></span>
                                            <span class="text">6x7.5 m²</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- single property slider item -->
                        <div class="swiper-slide">
                            <div class="ul-featured-property ul-project">
                                <div>
                                    <div class="header">
                                        <div class="left"><span class="index">04</span></div>
                                        <div class="right">
                                            <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                        </div>
                                    </div>
                                    <a href="project-details.html" class="ul-project-title">Beverly Springfield</a>
                                    <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                </div>
                                <div class="ul-project-img">
                                    <img src="assets/img/project-4.jpg" alt="Project Image">
                                    <span class="ul-project-tag">Popular</span>
                                </div>
                                <div class="ul-project-txt">
                                    <!-- price -->
                                    <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                    <!-- infos -->
                                    <div class="ul-project-infos ul-featured-property-infos">
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bed-color"></i></span>
                                            <span class="text">3 Beds</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bath"></i></span>
                                            <span class="text">2 Bathrooms</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-scale"></i></span>
                                            <span class="text">6x7.5 m²</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- single property slider item -->
                        <div class="swiper-slide">
                            <div class="ul-featured-property ul-project">
                                <div>
                                    <div class="header">
                                        <div class="left"><span class="index">05</span></div>
                                        <div class="right">
                                            <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                        </div>
                                    </div>
                                    <a href="project-details.html" class="ul-project-title">Beverly Springfield</a>
                                    <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                </div>
                                <div class="ul-project-img">
                                    <img src="assets/img/project-5.jpg" alt="Project Image">
                                    <span class="ul-project-tag">Popular</span>
                                </div>
                                <div class="ul-project-txt">
                                    <!-- price -->
                                    <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                    <!-- infos -->
                                    <div class="ul-project-infos ul-featured-property-infos">
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bed-color"></i></span>
                                            <span class="text">3 Beds</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-bath"></i></span>
                                            <span class="text">2 Bathrooms</span>
                                        </div>
                                        <!-- single info -->
                                        <div class="ul-project-info ul-featured-property-info">
                                            <span class="icon"><i class="flaticon-scale"></i></span>
                                            <span class="text">6x7.5 m²</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- slider navigation -->
                <div class="ul-featured-properties-slider-nav ul-slider-nav">
                    <button class="prev"><i class="flaticon-arrow"></i></button>
                    <button class="next"><i class="flaticon-right-arrow"></i></button>
                </div>
            </div>
        </section>
        <!-- FEATURED PROPERTIES SECTION END -->
        @endif

  


        <!-- FACILITY SECTION START -->
        <section class="ul-facilities ul-section-spacing">
            <div class="ul-container">
                <div class="row ul-bs-row row-cols-lg-2 row-cols-1 wow animate__fadeInUp">
                    <!-- text -->
                    <div class="col">
                        <div class="ul-facilities-txt">
                            <h6 class="ul-section-sub-title">Our Top Facilities</h6>
                            <h2 class="ul-section-title">Making living spaces More Beautiful</h2>
                            <p class="ul-facilities-descr">Over 39,000 people work for us in more than 70 countries all over the This breadth of global coverage, combined with specialist services</p>

                            <div class="ul-facilities-stats">
                                <!-- single stat -->
                                <div class="ul-facilities-stat">
                                    <span class="number">80%</span>
                                    <span class="txt">Completed Property</span>
                                </div>
                                <!-- single stat -->
                                <div class="ul-facilities-stat">
                                    <span class="number">99%</span>
                                    <span class="txt">Satisfied Customers</span>
                                </div>
                                <!-- single stat -->
                                <div class="ul-facilities-stat">
                                    <span class="number">50%</span>
                                    <span class="txt">Home ownership</span>
                                </div>
                            </div>

                            <div class="ul-facilities-list">
                                <ul>
                                    <li>Living rooms are pre-wired for Surround</li>
                                    <li>Luxurious interior design and amenities</li>
                                    <li>Private balconies with stunning views</li>
                                    <li>A rare combination of inspired architecture</li>
                                </ul>
                            </div>

                            <div class="ul-facilities-img-slider-wrapper">
                                <div class="ul-facilities-img-slider-nav ul-slider-nav">
                                    <button class="prev"><i class="flaticon-arrow"></i></button>
                                    <button class="next"><i class="flaticon-right-arrow"></i></button>
                                </div>
                                <div class="ul-facilities-img-slider swiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide"><img src="{{ asset('assets/img/project-1.jpg') }}" alt="Facility Image"></div>
                                        <div class="swiper-slide"><img src="{{ asset('assets/img/project-2.jpg') }}" alt="Facility Image"></div>
                                        <div class="swiper-slide"><img src="{{ asset('assets/img/project-3.jpg') }}" alt="Facility Image"></div>
                                        <div class="swiper-slide"><img src="{{ asset('assets/img/project-4.jpg') }}" alt="Facility Image"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- img -->
                    <div class="col">
                        <div class="ul-facilities-img"><img src="assets/img/facility-img.jpg" alt="Facility Image"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- FACILITY SECTION END -->


        @if(false)
        <!-- PROPERTIES SECTION START -->
        <section class="ul-properties ul-section-spacing">
            <div class="ul-container">
                <!-- section heading -->
                <div class="ul-section-heading text-center justify-content-center wow animate__fadeInUp">
                    <div>
                        <span class="ul-section-sub-title">Our Properties</span>
                        <h2 class="ul-section-title">We Bring Dream Homes To Reality</h2>
                    </div>
                </div>

                <div class="ul-properties-tab-navs wow animate__fadeInUp">
                    <button class="tab-nav active" data-tab="tab-rent"><i class="flaticon-key"></i> Rent</button>
                    <button class="tab-nav" data-tab="tab-buy"><i class="flaticon-buy"></i> Buy</button>
                    <button class="tab-nav" data-tab="tab-sell"><i class="flaticon-house-2"></i> Sell</button>
                </div>

                <div class="tabs-wrapper wow animate__fadeInUp">
                    <!-- 1st tab / rent -->
                    <div class="ul-tab active" id="tab-rent">
                        <div class="row row-cols-md-3 row-cols-2 row-cols-xxs-1 ul-bs-row">
                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="{{ asset('assets/img/project-1.jpg') }}" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Palm Harbor</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-2.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Beverly Springfield</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-3.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Faulkner Ave</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-4.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">St. Crystal</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-5.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Cove Red</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-6.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Tarpon Bay</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2nd tab / buy -->
                    <div class="ul-tab" id="tab-buy">
                        <div class="row row-cols-md-3 row-cols-2 row-cols-xxs-1 ul-bs-row">
                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-4.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">St. Crystal</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-5.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Cove Red</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-6.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Tarpon Bay</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-1.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Palm Harbor</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-2.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Beverly Springfield</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-3.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Faulkner Ave</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3rd tab / sell -->
                    <div class="ul-tab" id="tab-sell">
                        <div class="row row-cols-md-3 row-cols-2 row-cols-xxs-1 ul-bs-row">
                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-3.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Faulkner Ave</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-4.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">St. Crystal</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-1.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Palm Harbor</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-2.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Beverly Springfield</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-5.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Cove Red</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- single project -->
                            <div class="col">
                                <div class="ul-project">
                                    <div class="ul-project-img"><img src="assets/img/project-6.jpg" alt="Project Image"></div>
                                    <div class="ul-project-txt">
                                        <span class="ul-project-tag">Popular</span>
                                        <div class="top">
                                            <div class="left">
                                                <span class="ul-project-price"><span class="number">$4,500</span>/Month</span>
                                                <a href="project-details.html" class="ul-project-title">Tarpon Bay</a>
                                                <p class="ul-project-location">2821 Lake Sevilla, Palm Harbor, TX</p>
                                            </div>
                                            <div class="right">
                                                <button class="ul-project-add-to-favorites-btn"><i class="flaticon-heart"></i></button>
                                            </div>
                                        </div>

                                        <!-- bottom -->
                                        <div class="ul-project-infos ul-featured-property-infos">
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                <span class="text">3 Beds</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-bath"></i></span>
                                                <span class="text">2 Bathrooms</span>
                                            </div>
                                            <!-- single info -->
                                            <div class="ul-project-info ul-featured-property-info">
                                                <span class="icon"><i class="flaticon-scale"></i></span>
                                                <span class="text">6x7.5 m²</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center wow animate__fadeInUp">
                    <a href="projects.html" class="ul-btn ul-properties-btn">Browse More Properties</a>
                </div>
            </div>
        </section>
        <!-- PROPERTIES SECTION END -->
        @endif

        <!-- PROPERTIES SECTION START -->
        <section class="ul-properties ul-section-spacing">
            <div class="ul-container">
                <div class="ul-section-heading text-center justify-content-center wow animate__fadeInUp">
                    <div>
                        <span class="ul-section-sub-title">Our Properties</span>
                        <h2 class="ul-section-title">We Bring Dream Homes To Reality</h2>
                    </div>
                </div>

                <div class="ul-properties-tab-navs wow animate__fadeInUp">
                    <button class="tab-nav active" data-tab="tab-rent"><i class="flaticon-key"></i> Rent</button>
                    <button class="tab-nav" data-tab="tab-buy"><i class="flaticon-buy"></i> Buy</button>
                    <button class="tab-nav" data-tab="tab-sell"><i class="flaticon-house-2"></i> Sell</button>
                </div>

                @php
                    $propertyTabs = [
                        'tab-rent' => [
                            'items' => $rentProperties ?? collect(),
                            'priceSuffix' => '/Month',
                            'empty' => 'No rent properties available right now.',
                        ],
                        'tab-buy' => [
                            'items' => $buyProperties ?? collect(),
                            'priceSuffix' => '',
                            'empty' => 'No properties available for sale right now.',
                        ],
                        'tab-sell' => [
                            'items' => $sellProperties ?? collect(),
                            'priceSuffix' => '',
                            'empty' => 'No other listings available right now.',
                        ],
                    ];
                @endphp

                <div class="tabs-wrapper wow animate__fadeInUp">
                    @foreach($propertyTabs as $tabId => $tab)
                        <div class="ul-tab {{ $loop->first ? 'active' : '' }}" id="{{ $tabId }}">
                            <div class="row row-cols-md-3 row-cols-2 row-cols-xxs-1 ul-bs-row">
                                @forelse($tab['items'] as $property)
                                    <div class="col">
                                        <div class="ul-project">
                                            <div class="ul-project-img">
                                                <img src="{{ asset($property->photo ?: 'assets/img/project-1.jpg') }}" alt="{{ $property->name }}">
                                            </div>
                                            <div class="ul-project-txt">
                                                <span class="ul-project-tag">{{ $property->category ?: ($property->type ?: 'Property') }}</span>
                                                <div class="top">
                                                    <div class="left">
                                                        <span class="ul-project-price">
                                                            <span class="number">{{ $property->price ?: '$0' }}</span>{{ $tab['priceSuffix'] }}
                                                        </span>
                                                        <a href="{{ route('properties.detail', $property) }}" class="ul-project-title">{{ $property->name }}</a>
                                                        <p class="ul-project-location">
                                                            {{ trim(($property->address ? $property->address . ', ' : '') . ($property->city ?: 'Location not provided')) }}
                                                        </p>
                                                    </div>
                                                    <div class="right">
                                                        <a href="{{ route('properties.detail', $property) }}" class="ul-project-add-to-favorites-btn" aria-label="View {{ $property->name }}">
                                                            <i class="flaticon-house-2"></i>
                                                        </a>
                                                    </div>
                                                </div>

                                                <div class="ul-project-infos ul-featured-property-infos">
                                                    <div class="ul-project-info ul-featured-property-info">
                                                        <span class="icon"><i class="flaticon-bed-color"></i></span>
                                                        <span class="text">{{ $property->beds ?: 0 }} Beds</span>
                                                    </div>
                                                    <div class="ul-project-info ul-featured-property-info">
                                                        <span class="icon"><i class="flaticon-bath"></i></span>
                                                        <span class="text">{{ $property->baths ?: 0 }} Baths</span>
                                                    </div>
                                                    <div class="ul-project-info ul-featured-property-info">
                                                        <span class="icon"><i class="flaticon-scale"></i></span>
                                                        <span class="text">{{ $property->sqft ?: 0 }} m²</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <h4>{{ $tab['empty'] }}</h4>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center wow animate__fadeInUp">
                    <a href="{{ route('properties.index') }}" class="ul-btn ul-properties-btn">Browse More Properties</a>
                </div>
            </div>
        </section>
        <!-- PROPERTIES SECTION END -->


        <!-- STATS SECTION START -->
        <div class="ul-stats ul-section-spacing">
            <!-- <div class="ul-container"> -->
            <div class="ul-stats-wrapper wow animate__fadeInUp">
                <div class="ul-stats-item">
                    <i class="flaticon-excavator"></i>
                    <span class="number">260+</span>
                    <span class="txt">Total Construction</span>
                </div>
                <div class="ul-stats-item">
                    <i class="flaticon-interior-design"></i>
                    <span class="number">110+</span>
                    <span class="txt">Apartio Rooms</span>
                </div>
                <div class="ul-stats-item">
                    <i class="flaticon-buildings"></i>
                    <span class="number">190+</span>
                    <span class="txt">Apartments Sold</span>
                </div>
                <div class="ul-stats-item">
                    <i class="flaticon-map"></i>
                    <span class="number">560+</span>
                    <span class="txt">Total Area Sq</span>
                </div>
            </div>
            <!-- </div> -->
        </div>
        <!-- STATS SECTION END -->


        <!-- TESTIMONIAL SECTION START -->
        <section class="ul-testimonial ul-section-spacing">
            <div class="ul-testimonial-container">
                <div class="row row-cols-lg-2 row-cols-1 gx-0 align-items-center flex-lg-row flex-column-reverse gy-5">
                    <!-- img -->
                    <div class="col">
                        <div class="ul-testimonial-img wow animate__fadeInUp">
                            <img src="assets/img/testimonial-img.jpg" alt="Testimonial Image">
                        </div>
                    </div>

                    <!-- testimonial slider -->
                    <div class="col">
                        <div class="ul-testimonial-txt wow animate__fadeInUp">
                            <div class="ul-section-heading">
                                <div>
                                    <span class="ul-section-sub-title">Testimonials</span>
                                    <h2 class="ul-section-title">What Our Clients Say</h2>
                                </div>
                            </div>
                            <div class="ul-testimonial-slider swiper">
                                <div class="swiper-wrapper">
                                    <!-- single slide -->
                                    <div class="swiper-slide">
                                        <div class="ul-testimony">
                                            <div class="top">
                                                <div class="ul-testimony-reviewer-img">
                                                    <img src="assets/img/team-1.jpg" alt="Reviewer Image">
                                                </div>

                                                <div class="ul-testimony-reviewer-info">
                                                    <h3 class="ul-testimony-reviewer-name">Kathryn Murphy</h3>
                                                    <h4 class="ul-testimony-reviewer-role">Medical Assistant</h4>
                                                    <div class="ul-testimony-rating">
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                    </div>
                                                </div>

                                                <div class="ul-testimony-quotation-icon flex-shrink-0">
                                                    <img src="assets/img/quotation-icon.svg" alt="quotaion-icon">
                                                </div>
                                            </div>
                                            <p class="ul-testimony-txt">Consectetur adipiscing elit. Integer nunc viverra laoreet est the is porta pretium metus aliquam eget maecenas porta is nunc viverra Aenean pulvinar maximus leo ”</p>
                                        </div>
                                    </div>

                                    <!-- single slide -->
                                    <div class="swiper-slide">
                                        <div class="ul-testimony">
                                            <div class="top">
                                                <div class="ul-testimony-reviewer-img">
                                                    <img src="assets/img/team-2.jpg" alt="Reviewer Image">
                                                </div>

                                                <div class="ul-testimony-reviewer-info">
                                                    <h3 class="ul-testimony-reviewer-name">Kathryn Murphy</h3>
                                                    <h4 class="ul-testimony-reviewer-role">Medical Assistant</h4>
                                                    <div class="ul-testimony-rating">
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                    </div>
                                                </div>

                                                <div class="ul-testimony-quotation-icon flex-shrink-0">
                                                    <img src="assets/img/quotation-icon.svg" alt="quotaion-icon">
                                                </div>
                                            </div>
                                            <p class="ul-testimony-txt">Consectetur adipiscing elit. Integer nunc viverra laoreet est the is porta pretium metus aliquam eget maecenas porta is nunc viverra Aenean pulvinar maximus leo ”</p>
                                        </div>
                                    </div>

                                    <!-- single slide -->
                                    <div class="swiper-slide">
                                        <div class="ul-testimony">
                                            <div class="top">
                                                <div class="ul-testimony-reviewer-img">
                                                    <img src="assets/img/team-3.jpg" alt="Reviewer Image">
                                                </div>

                                                <div class="ul-testimony-reviewer-info">
                                                    <h3 class="ul-testimony-reviewer-name">Kathryn Murphy</h3>
                                                    <h4 class="ul-testimony-reviewer-role">Medical Assistant</h4>
                                                    <div class="ul-testimony-rating">
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                        <i class="flaticon-star"></i>
                                                    </div>
                                                </div>

                                                <div class="ul-testimony-quotation-icon flex-shrink-0">
                                                    <img src="assets/img/quotation-icon.svg" alt="quotaion-icon">
                                                </div>
                                            </div>
                                            <p class="ul-testimony-txt">Consectetur adipiscing elit. Integer nunc viverra laoreet est the is porta pretium metus aliquam eget maecenas porta is nunc viverra Aenean pulvinar maximus leo ”</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- slider pagination -->
                                <div class="ul-testimonial-slider-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- TESTIMONIAL SECTION END -->

       
         
        <!-- APP AD SECTION START -->
        <div class="ul-app-ad wow animate__fadeInUp">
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
                                    <img src="assets/img/app-ad-qr-code.jpg" alt="QR Code" class="ul-app-ad-qr-code">
                                    <!-- app screenshot 1 -->
                                    <img src="assets/img/app-ad-ss-1.png" alt="App screenshot" class="ul-app-ad-ss-1">
                                </div>
                                <div class="ul-app-ad-img">
                                    <!-- app screenshot 2 -->
                                    <img src="assets/img/app-ad-ss-2.png" alt="App Screenshot" class="ul-app-ad-ss-2">
                                </div>

                                <!-- vector -->
                                <img src="assets/img/app-ad-img-vector.svg" alt="vector" class="vector">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- APP AD SECTION END -->
    </main>


</body>

</html>
@endsection
