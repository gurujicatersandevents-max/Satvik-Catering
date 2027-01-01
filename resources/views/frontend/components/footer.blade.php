<footer class="main-footer dark-section">
        <!-- Footer Trusted Brands Section Start -->
        <div class="footer-trusted-brands">
            <div class="container">
                <div class="footer-trusted-header">
                    <h2>Trusted by Distinguished Brands &amp; 500+ Celebrations</h2>
                    <p>From Fortune 500 summits to royal private galas across Delhi NCR and beyond</p>
                </div>
            </div>

            @php
                $clientLogoFiles = glob(public_path('images/our-clients/*.{png,jpg,jpeg,svg,webp,PNG,JPG,JPEG,SVG,WEBP}'), GLOB_BRACE) ?: [];
                sort($clientLogoFiles);
            @endphp

            @if(count($clientLogoFiles) > 0)
            <div class="footer-brands-marquee">
                <div class="footer-brands-track">
                    @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                        @foreach ($clientLogoFiles as $logoPath)
                            @php
                                $logoFilename = basename($logoPath);
                                $logoAlt = ucwords(str_replace(['-', '_'], ' ', pathinfo($logoFilename, PATHINFO_FILENAME)));
                            @endphp
                            <div class="footer-brand-pill footer-brand-logo-pill" @if($loopIdx === 1) aria-hidden="true" @endif>
                                <img src="{{ asset('images/our-clients/' . $logoFilename) }}" alt="{{ $logoAlt }}">
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
            @endif

            <div class="container">
                <div class="footer-trusted-divider"></div>
                <div class="footer-trusted-stats">
                    <div class="footer-stat-item">
                        <strong>500+</strong>
                        <span>Events Catered</span>
                    </div>
                    <div class="footer-stat-item">
                        <strong>15+</strong>
                        <span>Years of Mastery</span>
                    </div>
                    <div class="footer-stat-item">
                        <strong>100%</strong>
                        <span>Pure Desi Ghee</span>
                    </div>
                    <div class="footer-stat-item">
                        <strong>4.9 <i class="fa-solid fa-star"></i></strong>
                        <span>Client Rating</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Trusted Brands Section End -->

        <div class="container">
            <div class="row">
                <div class="col-xl-4">
                    <!-- Footer Header Start -->
		            <div class="about-footer">
                        <!-- Footer Logo Start -->
                        <div class="footer-logo">
                            <img src="{{ asset('images/satvik catering.png') }}" alt="Satvik Catering">
                        </div>
                        <!-- Footer Logo End -->

                        <!-- About Footer Content Start -->
                        <div class="about-footer-content">
                            <p>We provide services for weddings, corporate events, and private parties, and exceptional service for occasion.</p>
                        </div>
                        <!-- About Footer Content End -->

                        <!-- Footer Social Links Start -->
                        <div class="footer-social-links">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-pinterest-p"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                        <!-- Footer Social Links End -->                        
                    </div>
                    <!-- Footer Header End -->
                </div>

                <div class="col-xl-8">
                    <!-- Footer Links Box Start -->
                    <div class="footer-links-box">
                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2>Quick Links</h2>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about') }}">About Us</a></li>
                                <li><a href="{{ route('services') }}">Services</a></li>
                                <li><a href="{{ route('testimonials') }}">Testimonials</a></li>
                                <li><a href="{{ route('image.gallery') }}">Image Gallery</a></li>
                                <li><a href="{{ route('video.gallery') }}">Video Gallery</a></li>
                                <li><a href="{{ route('faqs') }}">FAQs</a></li>
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h2>Our Services</h2>
                            <ul>
                                <li><a href="{{ route('service.show', 'wedding-catering') }}">Wedding Catering</a></li>
                                <li><a href="{{ route('service.show', 'corporate-catering') }}">Corporate Catering</a></li>
                                <li><a href="{{ route('service.show', 'private-party-catering') }}">Private Party Catering</a></li>
                                <li><a href="{{ route('service.show', 'meal-distribution') }}">Meal Distribution</a></li>
                                <li><a href="{{ route('service.show', 'beverage-catering') }}">Beverage Catering</a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links footer-working-hour">
                            <h2>Working Hours</h2>
                            <ul>
                                <li>
<span>Mon - Sat:</span>9:00 AM - 9:00 PM</li>
                                <li>
<span>Sunday:</span>10:00 AM - 6:00 PM</li>
                            </ul>

                            <!-- Footer Newsletter Form Start -->
                            <div class="footer-newsletter-form">
                                <h3>Newsletter</h3>
                                <form id="newslettersForm" action="{{ route('newsletter.submit') }}" method="post">
                                    @csrf
                                    <div class="form-honeypot" aria-hidden="true"><label>Leave this empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
<div class="form-group">
                                        <input type="email" name="mail" maxlength="254" aria-label="Newsletter email address" class="form-control" id="mail" placeholder="Enter Email Address*" required="">
                                        <button type="submit" class="newsletter-btn" aria-label="Subscribe to newsletter"><img src="{{ asset('images/arrow-white.svg') }}" alt=""></button>
                                    </div>
                                <p id="newsletterStatus" class="newsletter-status" role="status" aria-live="polite"></p>
</form>
                            </div>
                            <!-- Footer Newsletter Form End -->
                        </div>
                        <!-- Footer Links End -->
                    </div>
                    <!-- Footer Links Box End -->
                </div>
            </div>
        </div>

        <!-- Footer Copyright Start -->
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Footer Copyright Text Start -->
                        <div class="footer-copyright-text">
                            <p>Copyright © 2026 All Rights Reserved.</p>
                        </div>
                        <!-- Footer Copyright Text End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Copyright End -->
    </footer>
