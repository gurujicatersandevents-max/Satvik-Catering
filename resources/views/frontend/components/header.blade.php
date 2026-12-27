<header class="main-header">
		<div class="header-sticky">
			<nav class="navbar navbar-expand-lg">
				<div class="container">
					<!-- Logo Start -->
					<a class="navbar-brand" href="{{ route('home') }}">
						<img src="{{ asset('images/satvik catering.png') }}" alt="Satvik Catering">
					</a>
					<!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item">
<a class="nav-link" href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="nav-item">
<a class="nav-link" href="{{ route('about') }}">Our journey</a>
                                </li>
<li class="nav-item">
<a class="nav-link" href="{{ route('services') }}">Services</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('pricing') }}">Packages</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('blog') }}">Blog</a></li>
                                <li class="nav-item submenu">
<a class="nav-link" href="#">Pages</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('service.single') }}">Service Details</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('blog.single') }}">Blog Details</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('chef') }}">Our Chefs</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('chef.single') }}">Chef Details</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('pricing') }}">Pricing Plan</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('testimonials') }}">Testimonials</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('image.gallery') }}">Image Gallery</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('video.gallery') }}">Video Gallery</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('faqs') }}">FAQs</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{ route('not-found') }}">404</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact Us</a></li>
                            </ul>
                        </div>
                        
                        <!-- Header Btn Start -->
                        <div class="header-btn">
                            <a href="{{ route('contact') }}" class="btn-default btn-highlighted">Book Now</a>
                        </div>
                        <!-- Header Btn End -->
                    </div>
					<!-- Main Menu End -->
					<div class="navbar-toggle"></div>
				</div>
			</nav>
			<div class="responsive-menu"></div>
		</div>
	</header>
