@extends('Frontend.home.master')
@section('content')
 <div class="preloader" id="preloader">
        <div class="loader"></div>
    </div>

 <main>
        <!-- BREADCRUMB SECTION START -->
        <div class="ul-breadcrumb">
            <div class="wow animate__fadeInUp">
                <h2 class="ul-breadcrumb-title">About us</h2>
                <div class="ul-breadcrumb-nav">
                    <a href="index.html">Home</a>
                    <span class="separator"><i class="flaticon-aro-left"></i></span>
                    <span class="current-page">About us</span>
                </div>
            </div>
        </div>
        <!-- BREADCRUMB SECTION END -->

        <div class="ul-inner-page-content-wrapper">
            <!-- WHY CHOOSE US SECTION START -->
            <section class="ul-why-choose-us wow animate__fadeInUp">
                <div class="ul-inner-page-container">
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
             </div>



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
        </div>
    </main>
   
@endsection