<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title') Josmart Technologies - IT Solutions and Service</title>
    <meta name="author" content="Atek">
    <meta name="description" content="Atek - It Business and Consulting Service Html Template">
    <meta name="keywords" content="Atek - It Business and Consulting Service Html Template">
    <meta name="robots" content="INDEX,FOLLOW">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicons - Place favicon.ico in the root directory -->
    <link rel="apple-touch-icon" sizes="57x57" href="{{asset('frontend/assets/img/favicons/apple-icon-57x57.png')}}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{asset('frontend/assets/img/favicons/apple-icon-60x60.png')}}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{asset('frontend/assets/img/favicons/apple-icon-72x72.png')}}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('frontend/assets/img/favicons/apple-icon-76x76.png')}}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{asset('frontend/assets/img/favicons/apple-icon-114x114.png')}}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{asset('frontend/assets/img/favicons/apple-icon-120x120.png')}}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{asset('frontend/assets/img/favicons/apple-icon-144x144.png')}}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{asset('frontend/assets/img/favicons/apple-icon-152x152.png')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('frontend/assets/img/favicons/apple-icon-180x180.png')}}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{asset('frontend/assets/img/favicons/android-icon-192x192.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('frontend/assets/img/favicons/favicon-32x32.png')}}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{asset('frontend/assets/img/favicons/favicon-96x96.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('frontend/assets/img/favicons/favicon-16x16.png')}}">
    <link rel="manifest" href="{{asset('frontend/assets/img/favicons/manifest.json')}}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{asset('frontend/assets/img/favicons/ms-icon-144x144.png')}}">
    <meta name="theme-color" content="#ffffff">

    <!--==============================
	  Google Fonts
	============================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <!--==============================
	    All CSS File
	============================== -->
    <!--==============================
	    All CSS File
	============================== -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{asset('frontend/assets/css/bootstrap.min.css')}}">
    <!-- Fontawesome Icon -->
    <link rel="stylesheet" href="{{asset('frontend/assets/css/fontawesome.min.css')}}">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{asset('frontend/assets/css/magnific-popup.min.css')}}">

    <!-- Swiper css -->
    <link rel="stylesheet" href="{{asset('frontend/assets/css/swiper-bundle.min.css')}}">

    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="{{asset('frontend/assets/css/style.css')}}">

</head>

<body>

    <!--[if lte IE 9]>
    	<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  	<![endif]-->


    <!--********************************
   		Code Start From Here
	******************************** -->

    <!-- <div class="cursor-follower"></div> -->

    <!-- slider drag cursor -->
    <div class="slider-drag-cursor d-flex align-items-center justify-content-between">
        <span class="drag-icon-left"><img src="{{asset('frontend/assets/img/icon/drag-arrow-left.svg')}}" alt=""></span>
        DRAG
        <span class="drag-icon-right">
            <img src="{{asset('frontend/assets/img/icon/drag-arrow-right.svg')}}" alt="">
        </span>
    </div>


    <!--==============================
     Preloader
  ==============================-->
    <div class="preloader ">
        <button class="th-btn preloaderCls">Cancel Preloader </button>
        <div class="preloader-inner">
            <img src="{{asset('frontend/assets/img/logo-icon3.svg')}}" alt="img">
            <span class="loader">
                Josmart
                <span class="loading-text">Josmart</span>
            </span>
        </div>
    </div>
    <!--==============================
    Sidemenu
    ============================== -->
    @include('theme.frontend.partials.sidemenu')

    <!--==============================
    Mobile Menu
    ============================== -->
    @include('theme.frontend.partials.mobile_menu')

    <!--==============================
    Header Area
    ==============================-->
    @include('theme.frontend.partials.header')

    <!--==============================
    Content Area
    ==============================-->

    @yield('content')


    <!--==============================
	Footer Area
    ==============================-->
    @include('theme.frontend.partials.footer')

    <!--********************************
			Code End  Here
	******************************** -->

    <!-- Scroll To Top -->
    <div class="scroll-top">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
            </path>
        </svg>
    </div>

    <!--==============================
    modal Area
    ==============================-->

    <!--==============================
    All Js File
    ============================== -->
    <!-- Jquery -->
    <script src="{{asset('frontend/assets/js/vendor/jquery-3.7.1.min.js')}}"></script>
    <!-- Swiper Js -->
    <script src="{{asset('frontend/assets/js/swiper-bundle.min.js')}}"></script>
    <!-- Bootstrap -->
    <script src="{{asset('frontend/assets/js/bootstrap.min.js')}}"></script>
    <!-- Magnific Popup -->
    <script src="{{asset('frontend/assets/js/jquery.magnific-popup.min.js')}}"></script>
    <!-- Counter Up -->
    <script src="{{asset('frontend/assets/js/jquery.counterup.min.js')}}"></script>
    <!-- circle-progress -->
    <script src="{{asset('frontend/assets/js/circle-progress.js')}}"></script>
    <!-- Range Slider -->
    <script src="{{asset('frontend/assets/js/jquery-ui.min.js')}}"></script>
    <!-- imagesloaded -->
    <script src="{{asset('frontend/assets/js/imagesloaded.pkgd.min.js')}}"></script>
    <!-- isotope -->
    <script src="{{asset('frontend/assets/js/isotope.pkgd.min.js')}}"></script>

    <!-- nice select -->
    <script src="{{asset('frontend/assets/js/nice-select.min.js')}}"></script>
    <!-- wow -->
    <script src="{{asset('frontend/assets/js/wow.min.js')}}"></script>
    <!-- gsap -->
    <script src="{{asset('frontend/assets/js/gsap.min.js')}}"></script>
    <script src="{{asset('frontend/assets/js/ScrollTrigger.min.js')}}"></script>
    <script src="{{asset('frontend/assets/js/SplitText.js')}}"></script>
    <!-- Scroll Trigger -->
    <script src="{{asset('frontend/assets/js/ScrollTrigger.min.js')}}"></script>
    <!-- Lenis Smooth Scroll -->
    <script src="{{asset('frontend/assets/js/lenis.min.js')}}"></script>

    <!-- Main Js File -->
    <script src="{{asset('frontend/assets/js/main.js')}}"></script>
</body>

</html>
