@php
    $settings = App\Models\Setting::first();
@endphp
<div class="contact-area3 bg-top-center space-top overflow-hidden" data-bg-src="{{asset('frontend/assets/img/bg/contact_bg_8.jpg')}}">
    <div class="container">
        <div class="row gy-4 justify-content-between">
            <div class="col-lg-6">
                <div class="title-area contact8-titlebox">
                    <span class="sub-title text-white text-anime-style-2">Need help?</span>
                    <h2 class="sec-title text-white text-anime-style-3">Easy solutions for all Data problems, keep business & ensure high availability.</h2>
                </div>
                <div class="contact-action wow fadeInUp">
                    <a href="contact.html" class="th-btn style7 th-radius th-icon">Contact With Us <i class="fa-light fa-arrow-right-long"></i></a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact8-form-area ms-xl-5">
                    <form action="{{ route('contact.message') }}" method="POST" class="contact-form" id="contactUSForm">
                        @csrf
                        {{-- Success Alert --}}
                        @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">X</button>
                            </div>
                        @endif
                        {{-- End Success Alert --}}
                        <div class="row">
                            <div class="form-group col-12">
                                <input type="text" class="form-control" name="name" id="name3" placeholder="First Name">
                                <img src="{{asset('frontend/assets/img/icon/user.svg')}}" alt="">
                            </div>
                            <div class="form-group col-12">
                                <input type="email" class="form-control" name="email3" id="email3" placeholder="Your Mail">
                                <img src="{{asset('frontend/assets/img/icon/mail.svg')}}" alt="">
                            </div>
                            <div class="form-group col-12">
                                <select name="subject" id="subject" class="form-select nice-select">
                                    <option value="Select Subject" selected disabled>Select Subject</option>
                                    <option value="Django Development">Django Development</option>
                                    <option value="JavaScript Development">JavaScript Development</option>
                                    <option value="Uixi Design">Uixi Design</option>
                                    <option value="App Development">App Development</option>
                                    <option value="Software Management">Software Management</option>
                                </select>
                            </div>
                            <div class="form-group col-12">
                                <textarea name="message" id="message" cols="30" rows="3" class="form-control" placeholder="Your Message"></textarea>
                                <img src="{{asset('frontend/assets/img/icon/chat.svg')}}" alt="">
                            </div>
                        </div>
                        <p class="form-messages mb-0 mt-3"></p>
                        <div class="form-btn-wrapp">
                            <div class="form-btn">
                                <button type="submit" class="th-btn style5 th-radius">Send Message <img src="{{asset('frontend/assets/img/icon/plane3.svg')}}" alt=""></button>
                            </div>
                            <div class="contact-info">
                                <p class="contact-info_link"><a href="tel:{{ $settings->website_phone }}">{{ $settings->website_phone }}</a></p>
                                <div class="contact-info_icon">
                                    <a href="tel:+0123456789"><img src="{{asset('frontend/assets/img/icon/call.svg')}}" alt=""></a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
