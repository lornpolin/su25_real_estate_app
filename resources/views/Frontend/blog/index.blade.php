@extends('Frontend.home.master')
@section('content')
<div class="preloader" id="preloader">
        <div class="loader"></div>
</div>

    <main>
        <!-- BREADCRUMB SECTION START -->
        <div class="ul-breadcrumb">
            <div class="wow animate__fadeInUp">
                <h2 class="ul-breadcrumb-title">Blog</h2>
                <div class="ul-breadcrumb-nav">
                    <a href="index.html">Home</a>
                    <span class="separator"><i class="flaticon-aro-left"></i></span>
                    <span class="current-page">Blog</span>
                </div>
            </div>
        </div>
        <!-- BREADCRUMB SECTION END -->


        <!-- BLOG SECTION START -->
        <div class="ul-inner-page-container">
            <div class="ul-inner-page-content-wrapper">
                <!-- blogs -->
                <div class="row ul-bs-row row-cols-md-3 row-cols-2 row-cols-xxs-1">
                    <!-- blog -->
                    <div class="col">
                        <div class="ul-blog ul-blog--inner">
                            <div class="ul-blog-img">
                                <img src="{{asset('assets/img/blog/1.png')}}" alt="Modern Luxury House">
                            </div>
                            <div class="ul-blog-txt">
                                <h3 class="ul-blog-title"><a href="blog-details.html">What to Look for When Buying a Pre-Owned Car</a></h3>
                                <p class="ul-blog-descr">From luxury and economy cars and find out which best suits your lifestyle.</p>
                                <a href="blog-details.html" class="ul-blog-btn"><span class="txt">Read More</span> <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                            </div>
                        </div>
                    </div>
                    <!-- blog -->
                    <div class="col">
                        <div class="ul-blog ul-blog--inner">
                            <div class="ul-blog-img">
                                <img src="{{asset('assets/img/blog/2.png')}}" alt="Modern Living Room">
                            </div>
                            <div class="ul-blog-txt">
                                <h3 class="ul-blog-title"><a href="blog-details.html">What to Look for When Buying a Pre-Owned Car</a></h3>
                                <p class="ul-blog-descr">From luxury and economy cars and find out which best suits your lifestyle.</p>
                                <a href="blog-details.html" class="ul-blog-btn"><span class="txt">Read More</span> <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                            </div>
                        </div>
                    </div>
                    <!-- blog -->
                    <div class="col">
                        <div class="ul-blog ul-blog--inner">
                            <div class="ul-blog-img">
                                <img src="{{asset('assets/img/blog/3.png')}}" alt="Apartment Building">
                            </div>
                            <div class="ul-blog-txt">
                                <h3 class="ul-blog-title"><a href="blog-details.html">What to Look for When Buying a Pre-Owned Car</a></h3>
                                <p class="ul-blog-descr">From luxury and economy cars and find out which best suits your lifestyle.</p>
                                <a href="blog-details.html" class="ul-blog-btn"><span class="txt">Read More</span> <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                            </div>
                        </div>
                    </div>
                    <!-- blog -->
                    <div class="col">
                        <div class="ul-blog ul-blog--inner">
                            <div class="ul-blog-img">
                                <img src="{{asset('assets/img/blog/4.png')}}" alt="Modern Kitchen">
                            </div>
                            <div class="ul-blog-txt">
                                <h3 class="ul-blog-title"><a href="blog-details.html">What to Look for When Buying a Pre-Owned Car</a></h3>
                                <p class="ul-blog-descr">From luxury and economy cars and find out which best suits your lifestyle.</p>
                                <a href="blog-details.html" class="ul-blog-btn"><span class="txt">Read More</span> <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                            </div>
                        </div>
                    </div>
                    <!-- blog -->
                    <div class="col">
                        <div class="ul-blog ul-blog--inner">
                            <div class="ul-blog-img">
                                <img src="{{asset('assets/img/blog/5.png')}}" alt="Cozy Bedroom">
                            </div>
                            <div class="ul-blog-txt">
                                <h3 class="ul-blog-title"><a href="blog-details.html">What to Look for When Buying a Pre-Owned Car</a></h3>
                                <p class="ul-blog-descr">From luxury and economy cars and find out which best suits your lifestyle.</p>
                                <a href="blog-details.html" class="ul-blog-btn"><span class="txt">Read More</span> <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                            </div>
                        </div>
                    </div>
                    <!-- blog -->
                    <div class="col">
                        <div class="ul-blog ul-blog--inner">
                            <div class="ul-blog-img">
                                <img src="assets/img/blog-1.jpg" alt="Article Image">
                            </div>
                            <div class="ul-blog-txt">
                                <h3 class="ul-blog-title"><a href="blog-details.html">What to Look for When Buying a Pre-Owned Car</a></h3>
                                <p class="ul-blog-descr">From luxury and economy cars and find out which best suits your lifestyle.</p>
                                <a href="blog-details.html" class="ul-blog-btn"><span class="txt">Read More</span> <span class="icon"><i class="flaticon-aro-left"></i></span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- pagination -->
                <div class="ul-pagination mt-0 border-top-0">
                    <ul>
                        <li><a href="#"><i class="flaticon-left-arrow"></i></a></li>
                        <li class="pages">
                            <a href="#" class="active">01</a>
                            <a href="#">02</a>
                            <a href="#">03</a>
                            <a href="#">04</a>
                            <a href="#">05</a>
                        </li>
                        <li><a href="#"><i class="flaticon-next-1"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- BLOG SECTION END -->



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
                                    <img src="{{asset('assets/img/app-ad-qr-code.jpg')}}" alt="QR Code" class="ul-app-ad-qr-code">
                                    <!-- app screenshot 1 -->
                                    <img src="{{asset('assets/img/app-ad-ss-1.png')}}" alt="App screenshot" class="ul-app-ad-ss-1">
                                </div>
                                <div class="ul-app-ad-img">
                                    <!-- app screenshot 2 -->
                                    <img src="{{asset('assets/img/app-ad-ss-2.png')}}" alt="App Screenshot" class="ul-app-ad-ss-2">
                                </div>

                                <!-- vector -->
                                <img src="{{asset('assets/img/app-ad-img-vector.svg')}}" alt="vector" class="vector">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- APP AD SECTION END -->
    </main>
@endsection