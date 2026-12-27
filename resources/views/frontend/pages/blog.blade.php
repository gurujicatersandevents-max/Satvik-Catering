@extends('layouts.frontend')

@section('title', 'Blog | Satvik Catering')

@section('content')
<div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Our blog</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Blog</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>

<div class="page-blog">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp">
                        <div class="post-featured-image">
                            <a href="{{ route('blog.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/post-1.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="{{ route('blog.single') }}">How To Choose The Perfect Catering Menu For Your Special Event</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="{{ route('blog.single') }}" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- Post Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp" data-wow-delay="0.2s" style="animation-delay: 0.2s;">
                        <div class="post-featured-image">
                            <a href="{{ route('blog.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/post-2.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="{{ route('blog.single') }}">Top Food Trends For Modern Events And Grand Celebrations</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="{{ route('blog.single') }}" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- Post Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp" data-wow-delay="0.4s" style="animation-delay: 0.4s;">
                        <div class="post-featured-image">
                            <a href="{{ route('blog.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/post-3.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="{{ route('blog.single') }}">Essential Tips For Planning A Stress-Free Event Catering Experience</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="{{ route('blog.single') }}" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- Post Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                        <div class="post-featured-image">
                            <a href="{{ route('blog.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/post-4.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="{{ route('blog.single') }}">Best Catering Ideas For Small And Large Events Planning Guide Tips</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="{{ route('blog.single') }}" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- Post Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp" data-wow-delay="0.8s" style="animation-delay: 0.8s;">
                        <div class="post-featured-image">
                            <a href="{{ route('blog.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/post-5.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="{{ route('blog.single') }}">How To Impress Guests With Unique Food Presentation Ideas Styles</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="{{ route('blog.single') }}" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- Post Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- Post Item Start -->
                    <div class="post-item wow fadeInUp" data-wow-delay="1s" style="animation-delay: 1s;">
                        <div class="post-featured-image">
                            <a href="{{ route('blog.single') }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/post-6.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="post-item-body">
                            <div class="post-item-content">
                                <h2><a href="{{ route('blog.single') }}">Common Catering Mistakes And How To Avoid Them Easily Effectively</a></h2>
                            </div>
                            <div class="post-item-btn">
                                <a href="{{ route('blog.single') }}" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- Post Item End -->
                </div>

                <div class="col-lg-12">
                    <!-- Page Pagination Start -->
                    <div class="page-pagination wow fadeInUp" data-wow-delay="0.6s" style="animation-delay: 0.6s;">
                        <ul class="pagination">
                            <li><a href="#"><i class="fa-solid fa-angle-left"></i></a></li>
                            <li class="active"><a href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#"><i class="fa-solid fa-angle-right"></i></a></li>
                        </ul>
                    </div>
                    <!-- Page Pagination End -->
                </div>
            </div>
        </div>
    </div>

@endsection
