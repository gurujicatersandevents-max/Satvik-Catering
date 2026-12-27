<!DOCTYPE html>
<html lang="en">
<head>
<title>@yield('title', 'Satvik Catering - Event Catering & Wedding Chef')</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
<meta name="description" content="">
<meta name="keywords" content="">
<meta name="author" content="AwaikenThemes">
<link rel="stylesheet" href="{{ asset('css/google-fonts.css') }}"><link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/favicon.png') }}">
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/slicknav.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">
<link href="{{ asset('css/all.min.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/animate.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('css/mousecursor.css') }}">
<link href="{{ asset('css/custom.css') }}" rel="stylesheet" media="screen">
<link rel="stylesheet" href="{{ asset('css/php-adapter.css') }}"><noscript><style>.preloader{display:none!important}.wow,.reveal{visibility:visible!important;opacity:1!important}</style></noscript></head>
<body>
@include('frontend.components.preloader')
@include('frontend.components.header')
@yield('content')
@include('frontend.components.footer')
@include('frontend.components.video-modal')
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/validator.min.js') }}"></script>
<script src="{{ asset('js/jquery.slicknav.js') }}"></script>
<script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('js/counter.min.js') }}"></script>
<script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/lenis.min.js') }}"></script>
<script src="{{ asset('js/parallaxie.js') }}"></script>
<script src="{{ asset('js/gsap.min.js') }}"></script>
<script src="{{ asset('js/magiccursor.js') }}"></script>
<script src="{{ asset('js/SplitText.min.js') }}"></script>
<script src="{{ asset('js/ScrollTrigger.min.js') }}"></script>
<script src="{{ asset('js/jquery.mb.YTPlayer.min.js') }}"></script>
<script src="{{ asset('js/wow.min.js') }}"></script>
<script src="{{ asset('js/function.js') }}"></script>
<script src="{{ asset('js/php-adapter.js') }}"></script>
</body>
</html>
