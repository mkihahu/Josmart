<header class="th-header header-layout1">
    <div class="header-top">
        <div class="container th-container">
            <div class="row justify-content-center justify-content-xl-between align-items-center">
                <div class="col-auto d-none d-md-block">
                    <div class="header-links">
                        @php
                            $settings = App\Models\Setting::find(1);
                        @endphp
                        <ul>
                            <li class="d-none d-xl-inline-block"><i class="fa-sharp fa-regular  fa-location-dot"></i>
                                <span>{{ $settings->address_line1 }} {{ $settings->city }}, {{ $settings->country }}.</span>
                            </li>
                            <li class="d-none d-xl-inline-block"><i class="fa-regular fa-clock"></i>
                                <span>Mon to Saturday: 8.00 am - 7.00 pm</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="header-right style2">
                        <div class="header-links">
                            <ul>
                                @auth
                                    <li class="d-none d-md-inline-block"><a href="{{ route('admin.dashboard') }}" target="_blank">Dashboard</a></li>
                                @else
                                    <li class="d-none d-md-inline-block"><a href="{{ route('login') }}">Login</a></li>
                                @endauth
                                <li class="d-none d-md-inline-block"><a href="{{ route('faqs') }}">FAQ</a></li>
                                <li class="d-none d-md-inline-block"><a href="{{ route('contact') }}">Support</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sticky-wrapper">
        <!-- Main Menu Area -->
        <div class="menu-area">
            <div class="container th-container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="index.html">
                                <img src="{{asset('frontend/assets/img/logo.png')}}" alt="Josmart">
                            </a>
                        </div>
                    </div>
                    <div class="col-auto me-xxl-auto">
                        <nav class="main-menu d-none d-xl-inline-block">
                            <ul>
                                <li class="menu-item">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('about') }}">About Us</a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('services') }}">Our Services</a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('portfolio') }}">Portfolio</a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('blog') }}">Blog</a>
                                </li>
                                <li class="menu-item">
                                    <a href="{{ route('contact') }}">Contact us</a>
                                </li>
                            </ul>
                        </nav>
                        <button type="button" class="th-menu-toggle d-block d-xl-none"><i class="far fa-bars"></i></button>
                    </div>
                    <div class="col-auto d-none d-xl-block">
                        <div class="header-button">
                            <button type="button" class="icon-btn searchBoxToggler">
                                <img src="{{asset('frontend/assets/img/icon/search.svg')}}" alt="icon">
                            </button>
                            <a href="{{ route('contact') }}" class="th-btn th-icon">Get In Touch <i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="logo-bg" data-mask-src="{{asset('frontend/assets/img/logo_bg_mask.png')}}"></div>
        </div>
    </div>
</header>
@include('theme.frontend.partials.modal')
