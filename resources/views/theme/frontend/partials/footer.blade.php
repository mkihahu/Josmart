<footer class="footer-wrapper bg-title footer-layout2 footer-layout5 space-top">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-6 col-xl-3">
                    <div class="widget footer-widget">
                        <div class="th-widget-about">
                            <div class="about-logo">
                                <a href="{{ route('home') }}"><img src="{{asset('frontend/assets/img/logo.png')}}" alt="Josmart"></a>
                            </div>
                            <p class="about-text">We manage your IT, so you can manage your business.<br>Take charge of your business with innovative IT solutions.</p>
                            <div class="th-social">
                                <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                                <a href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                                <a href="https://www.whatsapp.com/"><i class="fab fa-whatsapp"></i></a>
                                <a href="https://instagram.com/"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-auto">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">Useful Link</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">

                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about') }}">About us</a></li>
                                <li><a href="{{ route('services') }}">Our Service</a></li>
                                <li><a href="contact.html">Terms of Service</a></li>
                                <li><a href="service.html">News & Media</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">Get In Touch</h3>
                        @php
                            $settings = App\Models\Setting::find(1);
                        @endphp
                        <div class="th-widget-contact">
                            <div class="info-box_text">
                                <div class="icon">
                                    <img src="{{asset('frontend/assets/img/icon/phone.svg')}}" alt="img">
                                </div>
                                <div class="details">
                                    <p><a href="tel:{{$settings->website_phone}}" class="info-box_link">{{$settings->website_phone}}</a></p>
                                    <p><a href="tel:{{$settings->support_phone}}" class="info-box_link">{{$settings->support_phone}}</a></p>
                                </div>
                            </div>
                            <div class="info-box_text">
                                <div class="icon">
                                    <img src="{{asset('frontend/assets/img/icon/envelope.svg')}}" alt="img">
                                </div>
                                <div class="details">
                                    <p><a href="mailto:{{$settings->website_email}}" class="info-box_link">{{$settings->website_email}}</a></p>
                                    <p><a href="mailto:{{$settings->support_email}}" class="info-box_link">{{$settings->support_email}}</a></p>
                                </div>
                            </div>
                            <div class="info-box_text">
                                <div class="icon"><img src="{{asset('frontend/assets/img/icon/location-dot.svg')}}" alt="img"></div>
                                <div class="details">
                                    <p><a href="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.1665643449264!2d37.06988898387795!3d-1.0356416326895903!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f4e859d03ef59%3A0x5876c07771b7e9ba!2sJohana%20Center!5e0!3m2!1sen!2ske!4v1763123335599!5m2!1sen!2ske"
                                        target="_blank">{{ $settings->address_line1 }} {{ $settings->city }}, {{ $settings->country }}.</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="widget mb-0 footer-widget ps-xl-3 ms-xl-3">
                        <h4 class="widget_title ">Latest Newsletter</h4>
                        <div class="newsletter-widget">
                            <div class="footer-search-contact mt-30">
                                <form>
                                    <input class="form-control" type="email" placeholder="Enter Email">
                                </form>
                                <div class="footer-btn mt-20">
                                    <button type="submit" class="th-btn btn-fw th-radius style1">
                                        Subscribe Now <img src="{{asset('frontend/assets/img/icon/regular-plane.svg')}}" alt="">
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-wrap">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6">
                    <p class="copyright-text">&copy; <script>document.write(new Date().getFullYear())</script><a href="{{ route('home') }}"> {{ $settings->website_name }}</a>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end d-none d-md-block">
                    <div class="footer-links">
                        <ul>
                            <li><a href="{{ route('termsOfService') }}">Terms &amp; Conditions</a></li>
                            <li><a href="#">Careers</a></li>
                            <li><a href="{{ route('privacyPolicy') }}">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
