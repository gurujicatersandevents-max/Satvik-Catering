@extends('layouts.frontend')

@section('title', 'Our Chefs | Satvik Catering')

@section('content')
<div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Our chefs</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Chefs</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>

<div class="page-chef">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <!-- Chef Item Start -->
                    <div class="chef-item wow fadeInUp">
                        <div class="chef-item-image">
                            <a href="{{ route('chef.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/chef-1.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="chef-item-content">
                            <h2><a href="{{ route('chef.single') }}">Daniel Carter</a></h2>
                            <p>Executive Chef</p>
                        </div>
                    </div>
                    <!-- Chef Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Chef Item Start -->
                    <div class="chef-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                        <div class="chef-item-image">
                            <a href="{{ route('chef.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/chef-2.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="chef-item-content">
                            <h2><a href="{{ route('chef.single') }}">Emily Roberts</a></h2>
                            <p>Sous Chef</p>
                        </div>
                    </div>
                    <!-- Chef Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Chef Item Start -->
                    <div class="chef-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                        <div class="chef-item-image">
                            <a href="{{ route('chef.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/chef-3.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="chef-item-content">
                            <h2><a href="{{ route('chef.single') }}">Michael Adams</a></h2>
                            <p>Pastry Chef</p>
                        </div>
                    </div>
                    <!-- Chef Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Chef Item Start -->
                    <div class="chef-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                        <div class="chef-item-image">
                            <a href="{{ route('chef.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/chef-4.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="chef-item-content">
                            <h2><a href="{{ route('chef.single') }}">Sophia Turner</a></h2>
                            <p>Cuisine Specialist</p>
                        </div>
                    </div>
                    <!-- Chef Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Chef Item Start -->
                    <div class="chef-item wow fadeInUp" data-wow-delay="0.8s" style="animation-delay: 0.8s;">
                        <div class="chef-item-image">
                            <a href="{{ route('chef.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/chef-5.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="chef-item-content">
                            <h2><a href="{{ route('chef.single') }}">Ethan Collins</a></h2>
                            <p>Head Chef</p>
                        </div>
                    </div>
                    <!-- Chef Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Chef Item Start -->
                    <div class="chef-item wow fadeInUp" data-wow-delay="1s" style="animation-delay: 1s;">
                        <div class="chef-item-image">
                            <a href="{{ route('chef.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/chef-6.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="chef-item-content">
                            <h2><a href="{{ route('chef.single') }}">Lucas Bennett</a></h2>
                            <p>Grill &amp; BBQ Chef</p>
                        </div>
                    </div>
                    <!-- Chef Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Chef Item Start -->
                    <div class="chef-item wow fadeInUp" data-wow-delay="1.2s" style="animation-delay: 1.2s;">
                        <div class="chef-item-image">
                            <a href="{{ route('chef.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/chef-7.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="chef-item-content">
                            <h2><a href="{{ route('chef.single') }}">Sophia Turner</a></h2>
                            <p>Sous Chef</p>
                        </div>
                    </div>
                    <!-- Chef Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Chef Item Start -->
                    <div class="chef-item wow fadeInUp" data-wow-delay="1.4s" style="animation-delay: 1.4s;">
                        <div class="chef-item-image">
                            <a href="{{ route('chef.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/chef-8.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="chef-item-content">
                            <h2><a href="{{ route('chef.single') }}">Charlotte Hayes</a></h2>
                            <p>Pastry &amp; Dessert Chef</p>
                        </div>
                    </div>
                    <!-- Chef Item End -->
                </div>
            </div>
        </div>
    </div>

@endsection
