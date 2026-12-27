@extends('layouts.frontend')

@section('title', 'Service Details | Satvik Catering')

@section('content')
<div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Wedding catering</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('services') }}">Services</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Wedding Catering</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>

<div class="page-service-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- Page Category List Start -->
                        <div class="page-category-list wow fadeInUp">
                            <h2 class="page-category-list-title">Discover Our Services</h2>
                            <ul>
                                <li><a href="#">Wedding Catering</a></li>
                                <li><a href="#">Corporate Catering</a></li>
                                <li><a href="#">Private Party Catering</a></li>
                                <li><a href="#">Event &amp; Outdoor Catering</a></li>
                                <li><a href="#">Buffet Catering</a></li>
                            </ul>
                        </div>
                        <!-- Page Category List End -->
                        
                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s" style="animation-delay: 0.25s;">
                            <!-- Sidebar CTA Box Header Start -->
                            <div class="sidebar-cta-box-header">
                                <div class="sidebar-cta-logo">
                                    <img src="{{ asset('images/logo.svg') }}" alt="">
                                </div>
                                <div class="sidebar-cta-title">
                                    <h2>Let's Create Memorable Dining Experiences Together</h2>
                                </div>
                            </div>
                            <!-- Sidebar CTA Box Header End -->
                                
                            <!-- Sidebar CTA Item Start -->
                            <div class="sidebar-cta-item">
                                <div class="icon-box">
                                    <img src="{{ asset('images/icon-phone-white.svg') }}" alt="">
                                </div>
                                <div class="sidebar-cta-item-content">
                                    <p>Need help? Talk to an expert</p>
                                    <h3><a href="tel:123456789">+91 9958585172</a></h3>
                                </div>
                            </div>
                            <!-- Sidebar CTA Item End -->
                        </div>
                        <!-- Sidebar CTA Box End -->
                    </div>
                    <!-- Page Single Sidebar End -->
                </div>

                <div class="col-lg-8">
                    <!-- Service Single Content Start -->
                    <div class="service-single-content">
                        <!-- Page Single Image Start -->
                        <div class="page-single-image">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('images/service-image-1.jpg') }}" alt="">
                            </figure>
                        </div>
                        <!-- Page Single Image End -->
                        
                        <!-- Service Entry Start -->
                        <div class="service-entry">
                            <p class="wow fadeInUp">Our wedding catering service is designed to make your special day truly unforgettable. We offer a wide range of delicious cuisines, beautifully presented dishes, and customized menus tailored to your preferences and traditions. From intimate ceremonies to grand celebrations,</p>
                            <p class="wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">our experienced chefs and dedicated team ensure every detail is handled with perfection. With a focus on quality, taste, and seamless service, we create a dining experience that delights</p>

                            <!-- Service Why Choose Box Start -->
                            <div class="service-why-choose-box">
                                <h2 class="text-anime-style-3">Why Choose Our Services</h2>
                                <p class="wow fadeInUp">We stand out by delivering a perfect blend of quality, reliability, and exceptional service. Our team is dedicated to using fresh ingredients, creating flavorful dishes, and presenting them with elegance to enhance every event.</p>
                                
                                <!-- Service Why Choose Item List Start -->
                                <div class="service-why-choose-item-list">
                                    <!-- Service Why Choose Item Start -->
                                    <div class="service-why-choose-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                        <div class="icon-box">
                                            <img src="{{ asset('images/icon-service-why-choose-item-1.svg') }}" alt="">
                                        </div>
                                        <div class="service-why-choose-item-content">
                                            <h3>Reliable &amp; On-Time Service</h3>
                                        </div>
                                    </div>
                                    <!-- Service Why Choose Item End -->
                                    
                                    <!-- Service Why Choose Item Start -->
                                    <div class="service-why-choose-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                        <div class="icon-box">
                                            <img src="{{ asset('images/icon-service-why-choose-item-2.svg') }}" alt="">
                                        </div>
                                        <div class="service-why-choose-item-content">
                                            <h3>Affordable Pricing Packages</h3>
                                        </div>
                                    </div>
                                    <!-- Service Why Choose Item End -->

                                    <!-- Service Why Choose Item Start -->
                                    <div class="service-why-choose-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                                        <div class="icon-box">
                                            <img src="{{ asset('images/icon-service-why-choose-item-3.svg') }}" alt="">
                                        </div>
                                        <div class="service-why-choose-item-content">
                                            <h3>Experienced Culinary Team</h3>
                                        </div>
                                    </div>
                                    <!-- Service Why Choose Item End -->
                                </div>
                                <!-- Service Why Choose Item List End -->
                            </div>
                            <!-- Service Why Choose Box End -->

                            <!-- Service Planning Box Start -->
                            <div class="service-planning-box">
                                <h2 class="text-anime-style-3">Custom Menu Planning</h2>
                                <p class="wow fadeInUp">Every event is unique, and your menu should be too. Our custom menu planning service allows you to create a dining experience that perfectly matches your taste, theme, and budget. We work closely with you to understand your preferences,</p>
                                
                                <!-- Service Planning Item List Start -->
                                <div class="service-planning-item-list">
                                    <!-- Service Planning Item Start -->
                                    <div class="service-planning-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                        <div class="service-planning-item-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('images/service-planning-item-1.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="service-planning-item-content">
                                            <h3>Customized Catering Solutions</h3>
                                            <p>Every event is different, and we believe your catering should reflect that. Our customized catering solutions are designed to match your preferences, theme, and budget.</p>
                                        </div>
                                    </div>
                                    <!-- Service Planning Item End -->
                                    
                                    <!-- Service Planning Item Start -->
                                    <div class="service-planning-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                        <div class="service-planning-item-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('images/service-planning-item-2.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="service-planning-item-content">
                                            <h3>Multi-Cuisine Expertise</h3>
                                            <p>We bring together a rich variety of flavors from around the world to create an exceptional dining experience. Our multi-cuisine expertise allows us to serve everything from traditional</p>
                                        </div>
                                    </div>
                                    <!-- Service Planning Item End -->

                                    <!-- Service Planning Item Start -->
                                    <div class="service-planning-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                                        <div class="service-planning-item-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset('images/service-planning-item-3.jpg') }}" alt="">
                                            </figure>
                                        </div>
                                        <div class="service-planning-item-content">
                                            <h3>Wedding &amp; Event Catering</h3>
                                            <p>Make every celebration unforgettable with our premium wedding and event catering services. We specialize in creating customized menus, stunning food presentations,</p>
                                        </div>
                                    </div>
                                    <!-- Service Planning Item End -->
                                </div>
                                <!-- Service Planning Item List End -->
                            </div>
                            <!-- Service Planning Box End -->

                            <!-- Service Action Box Start -->
                            <div class="service-action-box">
                                <h2 class="text-anime-style-3">Watch Our Catering In Action</h2>
                                <p class="wow fadeInUp">Watch how we bring every event to life with passion, precision, and perfect presentation. Our video section showcases real moments from weddings, corporate events,</p>
                                
                                <!-- Service Action video Box Start -->
                                <div class="service-action-video-box wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                    <!-- Service Action video Image Start -->
                                    <div class="service-action-video-image">
                                        <figure>
                                            <img src="{{ asset('images/service-action-video-image.jpg') }}" alt="">
                                        </figure>
                                    </div>
                                    <!-- Service Action video Image End -->

                                    <!-- Video Play Button Start -->
                                    <div class="video-play-button" data-cursor-text="Play">
                                        <a href="{{ asset('media/catering-preview.mp4') }}" class="popup-video" aria-label="Play catering video preview">
                                            <span class="bg-effect"><i class="fa-solid fa-play"></i></span>
                                        </a>
                                    </div>
                                    <!-- Video Play Button End -->
                                </div>
                                <!-- Service Action video Box End -->
                            </div>
                            <!-- Service Action Box End -->
                        </div>
                        <!-- Service Entry End -->

                        <!-- Page Single FAQs Start -->
                        <div class="page-single-faqs">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Frequently asked questions</h2>
                            </div>
                            <!-- Section Title End -->
                            
                            <!-- FAQ Accordion Start -->
                            <div class="faq-accordion" id="accordion">
                                <!-- FAQ Item Start -->
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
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
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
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
                        <!-- Page Single FAQs End -->
                    </div>
                    <!-- Service Single Content End -->
                </div>
            </div>
        </div>
    </div>

@endsection
