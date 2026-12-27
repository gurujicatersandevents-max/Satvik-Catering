@extends('layouts.frontend')

@section('title', 'Contact Us | Satvik Catering')

@section('content')
<div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Contact us</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>

<div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Contact Us Box Start -->
                    <div class="contact-us-box">
                        <!-- Contact Us Item List Start -->
                        <div class="contact-us-item-list">
                            <!-- Contact Us Item Start -->
                            <div class="contact-us-item wow fadeInUp">
                                <div class="icon-box">
                                    <img src="{{ asset('images/icon-phone-white.svg') }}" alt="">
                                </div>
                                <div class="contact-us-item-content">
                                    <p>Phone number</p>
                                    <h2><a href="tel:123456789">+91 9958585172</a></h2>
                                </div>
                            </div>
                            <!-- Contact Us Item End -->

                            <!-- Contact Us Item Start -->
                            <div class="contact-us-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                <div class="icon-box">
                                    <img src="{{ asset('images/icon-mail-white.svg') }}" alt="">
                                </div>
                                <div class="contact-us-item-content">
                                    <p>Email Address</p>
                                    <h2><a href="mailto:info@domin.com">info@domin.com</a></h2>
                                </div>
                            </div>
                            <!-- Contact Us Item End -->

                            <!-- Contact Us Item Start -->
                            <div class="contact-us-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                <div class="icon-box">
                                    <img src="{{ asset('images/icon-location-white.svg') }}" alt="">
                                </div>
                                <div class="contact-us-item-content">
                                    <p>Our Location</p>
                                    <h2>245 Sunset Avenue 90028</h2>
                                </div>
                            </div>
                            <!-- Contact Us Item End -->
                        </div>
                        <!-- Contact Us Item List End -->

                        <!-- Contact Image Form Box Start -->
                        <div class="contact-image-form-box">
                            <!-- Contact Us Image Start -->
                            <div class="contact-us-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('images/contact-us-image.jpg') }}" alt="">
                                </figure>
                            </div>
                            <!-- Contact Us Image End -->

                            <!-- Contact Us From Start -->
                            <div class="contact-us-form">
                                <!-- Section Title Start -->
                                <div class="section-title">
                                    <h2 class="text-anime-style-3" data-cursor="-opaque">Get in touch</h2>
                                </div>
                                <!-- Section Title End -->

                                <!-- Contact Form Start -->
                                <div class="contact-form">
                                    <form id="contactForm" action="{{ route('contact.submit') }}" method="post" class="wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                        @csrf
                                    <div class="form-honeypot" aria-hidden="true"><label>Leave this empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
<div class="row">                                
                                            <div class="form-group col-md-6 mb-4">
                                                <label for="fname">First Name</label>
                                                <input type="text" name="fname" maxlength="120" class="form-control" id="fname" placeholder="Enter First Name" required="">
                                                <div class="help-block with-errors"></div>
                                            </div>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="lname">Last Name</label>
                                                <input type="text" name="lname" maxlength="120" class="form-control" id="lname" placeholder="Enter Last Name" required="">
                                                <div class="help-block with-errors"></div>
                                            </div>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="email">Email Address</label>
                                                <input type="email" name="email" maxlength="254" class="form-control" id="email" placeholder="Enter Email Address" required="">
                                                <div class="help-block with-errors"></div>
                                            </div>

                                            <div class="form-group col-md-6 mb-4">
                                                <label for="phone">Phone Number</label>
                                                <input type="text" name="phone" maxlength="50" class="form-control" id="phone" placeholder="Enter Phone Number" required="">
                                                <div class="help-block with-errors"></div>
                                            </div>

                                            <div class="form-group col-md-12 mb-5">
                                                <label for="message">Message</label>
                                                <textarea name="message" class="form-control" id="message" rows="5" placeholder="Write A Message" required maxlength="8000"></textarea>
                                                <div class="help-block with-errors"></div>
                                            </div>

                                            <div class="col-md-12">
                                                <button type="submit" class="btn-default">Submit Message</button>
                                                <div id="msgSubmit" class="h4 form-status" role="status" aria-live="polite"></div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <!-- Contact Form End -->
                            </div>
                            <!-- Contact Us From End -->
                        </div>
                        <!-- Contact Image Form Box End -->
                    </div>
                    <!-- Contact Us Box End -->
                </div>
            </div>
        </div>
    </div>

<div class="google-map">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Visit Our Location</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Explore Our Location And Visit Us Today Easily</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Google Map Iframe Start -->
                    <div class="google-map-iframe wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96737.10562045308!2d-74.08535042841811!3d40.739265258395164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sin!4v1703158537552!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Google Map Iframe End -->
                </div>
            </div>
        </div>
    </div>

@endsection
