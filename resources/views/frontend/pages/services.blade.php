@extends('layouts.frontend')

@section('title', 'Services | Satvik Catering')

@section('content')
<div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Our services</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Services</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>

<div class="page-services">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp">
                        <div class="service-item-image">
                            <a href="{{ route('service.show', 'wedding-catering') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/service-image-1.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="service-item-content">
                            <h2><a href="{{ route('service.show', 'wedding-catering') }}">Luxury Wedding Catering</a></h2> 
                            <p>Delicious catering tailored for every special event</p>
                        </div>
                    </div>
                    <!-- Service Item End -->
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                        <div class="service-item-image">
                            <a href="{{ route('service.show', 'corporate-catering') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/service-image-2.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="service-item-content">
                            <h2><a href="{{ route('service.show', 'corporate-catering') }}">Premium Corporate Catering</a></h2> 
                            <p>Professional catering solutions for conferences, and events.</p>
                        </div>
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                        <div class="service-item-image">
                            <a href="{{ route('service.show', 'private-party-catering') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/service-image-3.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="service-item-content">
                            <h2><a href="{{ route('service.show', 'private-party-catering') }}">Private Party Catering</a></h2> 
                            <p>Perfect for anniversaries, and family events options.</p>
                        </div>
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                        <div class="service-item-image">
                            <a href="{{ route('service.show', 'event-outdoor-catering') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/service-image-4.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="service-item-content">
                            <h2><a href="{{ route('service.show', 'event-outdoor-catering') }}">Event &amp; Outdoor Catering</a></h2> 
                            <p>Complete catering setup for large event, and celebrations.</p>
                        </div>
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.8s" style="animation-delay: 0.8s;">
                        <div class="service-item-image">
                            <a href="{{ route('service.show', 'buffet-catering') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/service-image-5.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="service-item-content">
                            <h2><a href="{{ route('service.show', 'buffet-catering') }}">Buffet Catering</a></h2> 
                            <p>Well-organized buffet setups with a wide variety of dishes for guests.</p>
                        </div>
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="1s" style="animation-delay: 1s;">
                        <div class="service-item-image">
                            <a href="{{ route('service.show', 'live-food-stations') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/service-image-6.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="service-item-content">
                            <h2><a href="{{ route('service.show', 'live-food-stations') }}">Live Food Stations</a></h2> 
                            <p>Interactive live counters like chaat, BBQ, pasta, or dosa stations.</p>
                        </div>
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="1.2s" style="animation-delay: 1.2s;">
                        <div class="service-item-image">
                            <a href="{{ route('service.show', 'beverage-catering') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/service-image-7.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="service-item-content">
                            <h2><a href="{{ route('service.show', 'beverage-catering') }}">Beverage Catering</a></h2> 
                            <p>Specialized dessert and refreshing drinks for every occasion.</p>
                        </div>
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="1.4s" style="animation-delay: 1.4s;">
                        <div class="service-item-image">
                            <a href="{{ route('service.show', 'meal-distribution') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/service-image-8.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="service-item-content">
                            <h2><a href="{{ route('service.show', 'meal-distribution') }}">Meal Distribution</a></h2> 
                            <p>Customized menus for vegan, vegetarian, and needs.</p>
                        </div>
                    </div>
                    <!-- Service Item End -->
                </div>
            </div>
        </div>
    </div>

<div class="intro-video-box">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-12">
                    <!-- Intro Video Start -->
                    <div class="intro-video">
                        <!-- Intro Video Image Start -->
                        <div class="intro-video-image">
                            <figure>
                                <img src="{{ asset('images/intro-video-image.jpg') }}" alt="">
                            </figure>
                        </div>
                        <!-- Intro Video Image End -->

                        <!-- Video Play Button Start -->
                        <div class="video-play-button" data-cursor-text="Play">
                            <a href="{{ asset('media/catering-preview.mp4') }}" class="popup-video" aria-label="Play catering video preview">
                                <span class="bg-effect"><i class="fa-solid fa-play"></i></span>
                            </a>
                        </div>
                        <!-- Video Play Button End -->
                    </div>
                    <!-- Intro Video End -->
                </div>
            </div>
        </div>
    </div>

<div class="why-choose-us">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <!-- Why Choose Content Start -->
                    <div class="why-choose-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp">Why Choose Us</span>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">The perfect choice for your catering needs</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">We go beyond just food—offering premium quality, seamless service, and unforgettable experiences for every event.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- why-choose Accordion Start -->
                        <div class="why-choose-accordion" id="wc_accordion">
                            <!-- why-choose Accordion Item Start -->
                            <div class="accordion-item wow fadeInUp">
                                <h2 class="accordion-header" id="wc_heading1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#wc_collapse1" aria-expanded="true" aria-controls="wc_collapse1">
                                        <img src="{{ asset('images/icon-why-choose-accordion-1.svg') }}" alt=""> Professional Service Team
                                    </button>
                                </h2>
                                <div id="wc_collapse1" class="accordion-collapse collapse show" role="region" aria-labelledby="wc_heading1" data-bs-parent="#wc_accordion">
                                    <div class="accordion-body">
                                        <p>Our experienced highly trained team is dedicated to delivering seamless coordination, attentive service &amp; a polished dining experience ensuring every guest feels valued and every moment of your event runs effortlessly.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- why-choose Accordion Item End -->

                            <!-- why-choose Accordion Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                <h2 class="accordion-header" id="wc_heading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#wc_collapse2" aria-expanded="false" aria-controls="wc_collapse2">
                                        <img src="{{ asset('images/icon-why-choose-accordion-2.svg') }}" alt=""> On-Time Delivery &amp; Setup
                                    </button>
                                </h2>
                                <div id="wc_collapse2" class="accordion-collapse collapse" role="region" aria-labelledby="wc_heading2" data-bs-parent="#wc_accordion">
                                    <div class="accordion-body">
                                        <p>Our experienced highly trained team is dedicated to delivering seamless coordination, attentive service &amp; a polished dining experience ensuring every guest feels valued and every moment of your event runs effortlessly.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- why-choose Accordion Item End -->

                            <!-- why-choose Accordion Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                <h2 class="accordion-header" id="wc_heading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#wc_collapse3" aria-expanded="false" aria-controls="wc_collapse3">
                                        <img src="{{ asset('images/icon-why-choose-accordion-3.svg') }}" alt=""> Affordable Packages
                                    </button>
                                </h2>
                                <div id="wc_collapse3" class="accordion-collapse collapse" role="region" aria-labelledby="wc_heading3" data-bs-parent="#wc_accordion">
                                    <div class="accordion-body">
                                        <p>Our experienced highly trained team is dedicated to delivering seamless coordination, attentive service &amp; a polished dining experience ensuring every guest feels valued and every moment of your event runs effortlessly.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- why-choose Accordion Item End -->
                        </div>
                        <!-- why-choose Accordion End -->
                    </div>
                    <!-- Why Choose Content End -->
                </div>

                <div class="col-xl-6">
                    <!-- Why Choose Image Start -->
                    <div class="why-choose-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('images/why-choose-image.jpg') }}" alt="">
                        </figure>
                    </div>
                    <!-- Why Choose Image End -->
                </div>
            </div>
        </div>
    </div>

<div class="our-faqs dark-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-5">
                    <!-- FAQS Content Start -->
                    <div class="faqs-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <span class="section-sub-title wow fadeInUp">Frequently Asked Questions</span>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Everything you need to know about catering</h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- FAQS Image Box Start -->
                        <div class="faqs-image-box wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                            <!-- FAQS Image Start -->
                            <div class="faqs-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/our-faqs-image.jpg') }}" alt="">
                                </figure>
                            </div>
                            <!-- FAQS Image End -->

                            <!-- FAQS CTA Box Start -->
                            <div class="faqs-cta-box">
                                <!-- FAQS CTA Title Start -->
                                <div class="faqs-cta-title">
                                    <h3>Contact Information</h3>
                                </div>
                                <!-- FAQS CTA Title End -->

                                <!-- FAQS CTA Item List Start -->
                                <div class="faqs-cta-item-list">
                                    <!-- FAQS CTA Item Start -->
                                    <div class="faqs-cta-item">
                                        <div class="icon-box">
                                            <img src="{{ asset('images/icon-phone-white.svg') }}" alt="">
                                        </div>
                                        <div class="faqs-cta-item-content">
                                            <p>Phone number</p>
                                            <h3><a href="tel:123546789">+91 9958585172</a></h3>
                                        </div>
                                    </div>
                                    <!-- FAQS CTA Item End -->
                                </div>
                                <!-- FAQS CTA Item List End -->
                            </div>
                            <!-- FAQS CTA Box End -->
                        </div>
                        <!-- FAQS Image Box End -->
                    </div>
                    <!-- FAQS Content End -->
                </div>

                <div class="col-xl-7">
                    <!-- FAQ Accordion Start -->
                    <div class="faq-accordion" id="accordion">
                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                    Do you offer customized catering menus?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" role="region" aria-labelledby="heading1" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                                    How early should I book your catering services?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" role="region" aria-labelledby="heading2" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    Do you provide staff for serving and setup?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" role="region" aria-labelledby="heading3" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                            <h2 class="accordion-header" id="heading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                    What types of events do you cater?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" role="region" aria-labelledby="heading4" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s" style="animation-delay: 0.8s;">
                            <h2 class="accordion-header" id="heading5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                    Do you offer vegetarian and vegan options?
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" role="region" aria-labelledby="heading5" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Yes, we provide fully customizable menus tailored to your event type, guest preferences, and budget requirements. Our team works closely with you to understand your vision, dietary needs, and cuisine preferences.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->
                    </div>
                    <!-- FAQ Accordion End -->
                </div>
            </div>
        </div>
    </div>

<div class="our-testimonials">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Testimonials</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">What our customer say about our catering services</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-5">
                    <!-- Testimonials Image Box Start -->
                    <div class="testimonials-image-box wow fadeInUp">
                        <!-- Testimonials Image Start -->
                        <div class="testimonials-image">
                            <figure class="image-anime">
                                <img src="{{ asset('images/our-testimonials-image.jpg') }}" alt="">
                            </figure>
                        </div>
                        <!-- Testimonials Image End -->

                        <!-- Testimonials Client Box Start -->
                        <div class="testimonials-client-box">
                            <div class="testimonials-client-header">
                                <!-- Satisfy Client Images Start -->
                                <div class="satisfy-client-images">
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="{{ asset('images/author-1.jpg') }}" alt="">
                                        </figure>
                                    </div>
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="{{ asset('images/author-2.jpg') }}" alt="">
                                        </figure>
                                    </div>
                                    <div class="satisfy-client-image">
                                        <figure class="image-anime">
                                            <img src="{{ asset('images/author-3.jpg') }}" alt="">
                                        </figure>
                                    </div>
                                </div>
                                <!-- Satisfy Client Images End -->

                                <div class="testimonials-client-counter">
                                    <h2>
<span class="counter">326</span>K+</h2>
                                </div>
                            </div>
                            <div class="testimonials-client-content">
                                <p>Our Happy Customer</p>
                            </div>
                        </div>
                        <!-- Testimonials Client Box End -->
                    </div>
                    <!-- Testimonials Image Box End -->
                </div>

                <div class="col-xl-8 col-md-7">
                    <!-- Testimonials Slider Start -->
                    <div class="testimonials-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper" data-cursor-text="Drag">
                                <div class="swiper-slide">
                                    <!-- Testimonials Item Start -->
                                    <div class="testimonials-item">
                                        <div class="testimonials-item-rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <div class="testimonials-item-body">
                                            <div class="testimonials-item-content">
                                                <p>“We hired this catering team for our wedding, and everything exceeded expectations. The food was absolutely delicious, beautifully presented, and served on time.”</p>
                                            </div>
                                            <div class="testimonials-item-author-box">
                                                <div class="testimonials-item-author">
                                                    <div class="testimonials-item-author-image">
                                                        <figure>
                                                            <img src="{{ asset('images/author-1.jpg') }}" alt="">
                                                        </figure>
                                                    </div>
                                                    <div class="testimonials-item-author-content">
                                                        <h2>Emily Carter</h2>
                                                        <p>Event Manager</p>
                                                    </div>
                                                </div>
                                                <div class="testimonial-item-quote">
                                                    <img src="{{ asset('images/testimonial-quote.svg') }}" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonials Item End -->
                                </div>
                                <div class="swiper-slide">
                                    <!-- Testimonials Item Start -->
                                    <div class="testimonials-item">
                                        <div class="testimonials-item-rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <div class="testimonials-item-body">
                                            <div class="testimonials-item-content">
                                                <p>“We hired this catering team for our wedding, and everything exceeded expectations. The food was absolutely delicious, beautifully presented, and served on time.”</p>
                                            </div>
                                            <div class="testimonials-item-author-box">
                                                <div class="testimonials-item-author">
                                                    <div class="testimonials-item-author-image">
                                                        <figure>
                                                            <img src="{{ asset('images/author-2.jpg') }}" alt="">
                                                        </figure>
                                                    </div>
                                                    <div class="testimonials-item-author-content">
                                                        <h2>Daniel Brooks</h2>
                                                        <p>Business Owner</p>
                                                    </div>
                                                </div>
                                                <div class="testimonial-item-quote">
                                                    <img src="{{ asset('images/testimonial-quote.svg') }}" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonials Item End -->
                                </div>
                                <div class="swiper-slide">
                                    <!-- Testimonials Item Start -->
                                    <div class="testimonials-item">
                                        <div class="testimonials-item-rating">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </div>
                                        <div class="testimonials-item-body">
                                            <div class="testimonials-item-content">
                                                <p>“We hired this catering team for our wedding, and everything exceeded expectations. The food was absolutely delicious, beautifully presented, and served on time.”</p>
                                            </div>
                                            <div class="testimonials-item-author-box">
                                                <div class="testimonials-item-author">
                                                    <div class="testimonials-item-author-image">
                                                        <figure>
                                                            <img src="{{ asset('images/author-3.jpg') }}" alt="">
                                                        </figure>
                                                    </div>
                                                    <div class="testimonials-item-author-content">
                                                        <h2>Olivia Carter</h2>
                                                        <p>Event Coordinator</p>
                                                    </div>
                                                </div>
                                                <div class="testimonial-item-quote">
                                                    <img src="{{ asset('images/testimonial-quote.svg') }}" alt="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonials Item End -->
                                </div>
                                </div>
                        </div>
                    </div>
                    <!-- Testimonials Slider End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/author-1.jpg') }}" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img src="{{ asset('images/icon-phone-white.svg') }}" alt="">
                            </div>
                        </div>
                        <!-- Satisfy Client Images End -->    
                        <p>From menu planning to flawless service - <a href="{{ route('testimonials') }}">we create catering experiences you can trust.</a></p>
                        <ul class="section-footer-border-list">
                            <li>
                                <b><span class="counter">4.9</span></b>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </li>
                            <li>Trusted By <b>2,000+</b> Users</li>
                        </ul>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>

@endsection
