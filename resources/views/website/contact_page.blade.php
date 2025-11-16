@extends('theme.frontend.master')

@section('title')
    Contact Us
@endsection

@section('content')
    <!--==============================
    Breadcumb
    ============================== -->
    <div class="breadcumb-wrapper " data-bg-src="{{asset('frontend/assets/img/bg/breadcumb-bg.jpg')}}">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">Contact Us</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
    <!--==============================
    Contact Area
    ==============================-->
    @php
        $settings = App\Models\Setting::first();
    @endphp
    <div class="contact-area space space-extra-bottom overflow-hidden">
        <div class="container">
            <div class="contact-wrapp2 mb-60 smoke-bg">
                <div class="contact-infobox-top">
                    <div class="row align-items-center justify-content-between text-center">
                        <div class="col-xl-3 col-lg-3">
                            <div class="contact-shape-left text-sm-start">
                                <img src="{{asset('frontend/assets/img/shape/contact-shape_2_1.png')}}" alt="">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="title-area contact-titlebox2 text-center">
                                <span class="sub-title">Work With Us</span>
                                <h3 class="sec-title">Contact Information</h3>
                                <p class="sec-text">Thank you for your interest in {{ $settings->website_name }}.
                                    We understand the importance of approaching each work integrally and believe in the power of simple.</p>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3">
                            <div class="contact-shape-right text-sm-end">
                                <img src="{{asset('frontend/assets/img/shape/contact-shape_2_2.png')}}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="contact-infobox-bottom d-xl-flex align-items-center justify-content-between">
                    <div class="about-contact-grid inner-style">
                        <span class="about-contact-icon">
                            <i class="fa-solid fa-headphones-simple"></i>
                        </span>
                        <div class="about-contact-details">
                            <span class="sec-text">Call Us For Query</span>
                            <p class="about-contact-details-text">
                                <a href="tel:{{ $settings->website_phone }}">{{ $settings->website_phone }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="about-contact-grid inner-style">
                        <span class="about-contact-icon">
                            <i class="fa-light fa-envelope-open-text"></i>
                        </span>
                        <div class="about-contact-details">
                            <span class="sec-text">Email Us Anytime</span>
                            <p class="about-contact-details-text">
                                <a href="mailto:{{ $settings->website_email }}">{{ $settings->website_email }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="about-contact-grid inner-style">
                        <span class="about-contact-icon">
                            <i class="fa-thin fa-map-location-dot"></i>
                        </span>
                        <div class="about-contact-details">
                            <span class="sec-text">Visit Our Office</span>
                            <p class="about-contact-details-text">
                                <a href="#">{{ $settings->address_line1 }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-form-wrapp2">
                <div class="row">
                    <div class="col-xl-7 order-1 order-xl-0">
                        {{-- Success Alert --}}
                        @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        <div class="contact-formbox">
                            <form action="{{ route('contact.message') }}" method="POST" class="contact-form" id="contactUSForm">
                                @csrf
                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <input type="text" class="form-control" name="name" id="name3" placeholder="Your Name">
                                        <img src="{{asset('frontend/assets/img/icon/user.svg')}}" alt="">
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Email Address">
                                        <img src="{{asset('frontend/assets/img/icon/mail.svg')}}" alt="">
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone Number">
                                        <img src="{{asset('frontend/assets/img/icon/call.svg')}}" alt="">
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <select name="subject" id="subject" class="form-select nice-select">
                                            <option value="Select Subject" selected disabled>Select Subject</option>
                                            <option value="Django Development">Django Development</option>
                                            <option value="JavaScript Development">JavaScript Development</option>
                                            <option value="UiUx Design">UiUx Design</option>
                                            <option value="App Development">App Development</option>
                                            <option value="Software Management">Software Management</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-12">
                                        <textarea name="message" id="message" cols="30" rows="3" class="form-control" placeholder="Your Message"></textarea>
                                        <img src="{{asset('frontend/assets/img/icon/chat.svg')}}" alt="">
                                        @if ($errors->has('message'))
                                            <span class="text-danger">{{ $errors->first('message') }}</span>
                                        @endif
                                        {{-- @if ($errors->has('g-recaptcha-response'))
                                            <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                        @endif --}}
                                    </div>
                                    <div class="form-btn col-12">
                                        <button type="submit" class="th-btn">
                                            Send Message <img src="{{asset('frontend/assets/img/icon/plane4.svg')}}" alt="">
                                        </button>
                                    </div>
                                </div>
                                <p class="form-messages mb-0 mt-3"></p>
                            </form>
                        </div>
                    </div>
                    <div class="col-xl-5 order-0 order-xl-1">
                        <div class="contact-thumb">
                            <img src="{{asset('frontend/assets/img/normal/contact-2-img.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--==============================
    Faq Area
    ==============================-->
    @include('theme.frontend.home.faq_section')

    <!--==============================
    Map Area
    ==============================-->
    <div class="contact-map style2 mb-3">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.1665643449264!2d37.06988898387795!3d-1.0356416326895903!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f4e859d03ef59%3A0x5876c07771b7e9ba!2sJohana%20Center!5e0!3m2!1sen!2ske!4v1763123335599!5m2!1sen!2ske" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Google reCaptcha -->
    <script src="https://www.google.com/recaptcha/api.js"></script>

    <script type="text/javascript">
    $('#contactUSForm').submit(function(event) {
            event.preventDefault();

            grecaptcha.ready(function() {
                grecaptcha.execute("{{ env('GOOGLE_RECAPTCHA_KEY') }}", {action: '{{ route('contact.message') }}'}).then(function(token) {
                    $('#contactUSForm').prepend('<input type="hidden" name="g-recaptcha-response" value="' + token + '">');
                    $('#contactUSForm').unbind('submit').submit();
                });;
            });
        });
    </script> --}}
@endsection
