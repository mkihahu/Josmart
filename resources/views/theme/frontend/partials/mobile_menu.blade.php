<div class="th-menu-wrapper onepage-nav">
    <div class="th-menu-area text-center">
        <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href="index.html"><img src="{{asset('frontend/assets/img/logo2.svg')}}" alt="Atek"></a>
        </div>
        <div class="th-mobile-menu">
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
        </div>
    </div>
</div>
