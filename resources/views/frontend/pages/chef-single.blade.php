@extends('layouts.frontend')

@section('title', 'Chef Details | Satvik Catering')

@section('content')
<div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Daniel carter</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('chef') }}">Chef</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Daniel Carter</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>

<div class="page-chef-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Page Single Sidebar Start -->
                    <div class="page-single-sidebar">
                        <!-- chef Single Image Start -->
                        <div class="chef-single-image wow fadeInUp">
                            <figure class="image-anime">
                                <img src="{{ asset('images/chef-1.jpg') }}" alt="">
                            </figure>
                            <div class="member-social-list">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-pinterest-p"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- chef Single Image End -->
                        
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
                    <!-- chef Single Content Start -->
                    <div class="chef-single-content">
                        <!-- chef Member About Start -->
                        <div class="chef-member-about">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">About Me</h2>
                                <p class="wow fadeInUp">Daniel Carter is the creative force behind our kitchen, bringing years of culinary expertise and a passion for exceptional flavors. With a strong background in diverse cuisines, he specializes in crafting menus that perfectly balance taste, presentation, and innovation.</p>
                                <p class="wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">Known for his leadership and attention to detail, he works closely with the team to deliver consistency and excellence, making every occasion truly special for our clients and their guests.</p>
                            </div>
                            <!-- Section Title End -->

                            <!-- chef Contac Item List Start -->
                            <div class="chef-contact-item-list wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                <!-- chef Contact Item Start -->
                                <div class="chef-contact-item">
                                    <div class="icon-box">
                                        <img src="{{ asset('images/icon-phone-white.svg') }}" alt="">
                                    </div>
                                    <div class="chef-contact-item-content">
                                        <p>Phone number</p>
                                        <h3>+91 9958585172</h3>
                                    </div>
                                </div>
                                <!-- chef Contact Item End -->

                                <!-- chef Contact Item Start -->
                                <div class="chef-contact-item">
                                    <div class="icon-box">
                                        <img src="{{ asset('images/icon-mail-white.svg') }}" alt="">
                                    </div>
                                    <div class="chef-contact-item-content">
                                        <p>Email Address</p>
                                        <h3>info@domin.com</h3>
                                    </div>
                                </div>
                                <!-- chef Contact Item End -->

                                <!-- chef Contact Item Start -->
                                <div class="chef-contact-item chef-specialization-item">
                                    <div class="icon-box">
                                        <img src="{{ asset('images/icon-chef-specialization-item.svg') }}" alt="">
                                    </div>
                                    <div class="chef-contact-item-content">
                                        <p>Specialization</p>
                                        <h3>Multi-Cuisine &amp; Modern Culinary Techniques</h3>
                                    </div>
                                </div>
                                <!-- chef Contact Item End -->
                            </div>
                            <!-- chef Contact Item List End -->
                        </div>
                        <!-- chef Member About End -->

                        <!-- Chef Member Approach Start -->
                        <div class="chef-member-approach">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Working Approach</h2>
                                <p class="wow fadeInUp">Our approach is centered around understanding each client's vision and transforming it into a seamless catering experience. We begin by carefully listening to your requirements, preferences, and event goals to create a menu that perfectly aligns with your expectations.</p>
                            </div>
                            <!-- Section Title End -->

                            <!-- Chef Approach Item List Start -->
                            <div class="chef-approach-item-list">
                                <!-- Chef Approach Item Start -->
                                <div class="chef-approach-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                                    <div class="chef-approach-item-image">
                                        <figure>
                                            <img src="{{ asset('images/chef-member-approach-image-1.jpg') }}" alt="">
                                        </figure>
                                    </div>
                                    <div class="chef-approach-item-title">
                                        <h3>Multi-Cuisine Expertise</h3>
                                    </div>
                                </div>
                                <!-- Chef Approach Item End -->

                                <!-- Chef Approach Item Start -->
                                <div class="chef-approach-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                                    <div class="chef-approach-item-image">
                                        <figure>
                                            <img src="{{ asset('images/chef-member-approach-image-2.jpg') }}" alt="">
                                        </figure>
                                    </div>
                                    <div class="chef-approach-item-title">
                                        <h3>Premium Presentation</h3>
                                    </div>
                                </div>
                                <!-- Chef Approach Item End -->

                                <!-- Chef Approach Item Start -->
                                <div class="chef-approach-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                                    <div class="chef-approach-item-image">
                                        <figure>
                                            <img src="{{ asset('images/chef-member-approach-image-3.jpg') }}" alt="">
                                        </figure>
                                    </div>
                                    <div class="chef-approach-item-title">
                                        <h3>Live Food Stations</h3>
                                    </div>
                                </div>
                                <!-- Chef Approach Item End -->
                            </div>
                            <!-- Chef Approach Item List End -->

                            <p class="wow fadeInUp" data-wow-delay="0.8s" style="animation-delay: 0.8s;">By combining culinary expertise with organized service, we ensure that every event runs smoothly, allowing you to relax and enjoy the occasion while we take care of everything.</p>
                        </div>
                        <!-- Chef Member Approach End -->

                        <!-- chef Member Skill Expertise Start -->
                        <div class="chef-member-skill-expertise">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Personal Skills</h2>
                                <p class="wow fadeInUp">With over 10+ years in the culinary industry, Daniel has worked on a wide range of events including weddings, corporate functions, and private celebrations.</p>
                            </div>
                            <!-- Section Title End -->

                            <!-- chef Member Skill Image Box Start -->
                            <div class="chef-member-skill-image-box">
                                <!-- chef Member Image Start -->
                                <div class="chef-member-skill-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{ asset('images/chef-member-skill-image.jpg') }}" alt="">
                                    </figure>
                                </div>
                                <!-- chef Member Image End -->

                                <!-- chef Member Skill List Start -->
                                <div class="chef-member-skill-list">
                                    <!-- Skills Progress Bar Start -->
                                    <div class="skills-progress-bar">
                                        <!-- Skill Item Start -->
                                        <div class="skillbar" data-percent="95%">
                                            <div class="skill-data">
                                                <div class="skill-title">Culinary Expertise</div>
                                                <div class="skill-no">95%</div>
                                            </div>
                                            <div class="skill-progress">
                                                <div class="count-bar"></div>
                                            </div>
                                        </div>
                                        <!-- Skill Item End -->
                                    </div>
                                    <!-- Skills Progress Bar End -->

                                    <!-- Skills Progress Bar Start -->
                                    <div class="skills-progress-bar">
                                        <!-- Skill Item Start -->
                                        <div class="skillbar" data-percent="90%">
                                            <div class="skill-data">
                                                <div class="skill-title">Menu Planning &amp; Creativity</div>
                                                <div class="skill-no">90%</div>
                                            </div>
                                            <div class="skill-progress">
                                                <div class="count-bar"></div>
                                            </div>
                                        </div>
                                        <!-- Skill Item End -->
                                    </div>
                                    <!-- Skills Progress Bar End -->

                                    <!-- Skills Progress Bar Start -->
                                    <div class="skills-progress-bar">
                                        <!-- Skill Item Start -->
                                        <div class="skillbar" data-percent="92%">
                                            <div class="skill-data">
                                                <div class="skill-title">Food Presentation &amp; Styling</div>
                                                <div class="skill-no">92%</div>
                                            </div>
                                            <div class="skill-progress">
                                                <div class="count-bar"></div>
                                            </div>
                                        </div>
                                        <!-- Skill Item End -->
                                    </div>
                                    <!-- Skills Progress Bar End -->
                                </div>
                                <!-- chef Member Skill List End -->                                
                            </div>
                            <!-- chef Member Skill Image Box End -->
                        </div>
                        <!-- chef Member Skill Expertise End -->

                        <!-- Contact Us Form Start -->
                        <div class="contact-us-form chef-contact-form">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Get In Touch</h2>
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
                        <!-- Contact Us Form End -->
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
