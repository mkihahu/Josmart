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
                                <li><a href="about.html">About us</a></li>
                                <li><a href="service.html">Our Service</a></li>
                                <li><a href="contact.html">Terms of Service</a></li>
                                <li><a href="service.html">News & Media</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">Get In Touch</h3>
                        <div class="th-widget-contact">
                            <div class="info-box_text">
                                <div class="icon">
                                    <img src="{{asset('frontend/assets/img/icon/phone.svg')}}" alt="img">
                                </div>
                                <div class="details">
                                    <p><a href="tel:+01234567890" class="info-box_link">+01 234 567 890</a></p>
                                    <p><a href="tel:+09876543210" class="info-box_link">+09 876 543 210</a></p>
                                </div>
                            </div>
                            <div class="info-box_text">
                                <div class="icon">
                                    <img src="{{asset('frontend/assets/img/icon/envelope.svg')}}" alt="img">
                                </div>
                                <div class="details">
                                    <p><a href="mailto:mailinfo00@atek.com" class="info-box_link">mailinfo00@atek.com</a></p>
                                    <p><a href="mailto:support24@atek.com" class="info-box_link">support24@atek.com</a></p>
                                </div>
                            </div>
                            <div class="info-box_text">
                                <div class="icon"><img src="{{asset('frontend/assets/img/icon/location-dot.svg')}}" alt="img"></div>
                                <div class="details">
                                    <p><a href="https://maps.app.goo.gl/QyH2fFoJ9fii93mt7" target="_blank">789 Inner Lane, Holy park, California, USA</a></p>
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
                    <p class="copyright-text">&copy; <script>document.write(new Date().getFullYear())</script><a href="{{ route('home') }}"> Josmart Technologies</a>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end d-none d-md-block">
                    <div class="footer-links">
                        <ul>
                            <li><a href="about.html">Terms &amp; Conditions</a></li>
                            <li><a href="about.html">Careers</a></li>
                            <li><a href="about.html">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
