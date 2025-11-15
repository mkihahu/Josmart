<section class="position-relative bg-top-center overflow-hidden space" id="service-sec" data-bg-src="{{asset('frontend/assets/img/bg/service_bg_1.jpg')}}">
    <div class="container">
        @php
            $title = App\Models\Title::find(1)
        @endphp
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="title-area service-title-box text-center">
                    <span class="sub-title mb-15  text-anime-style-2">What We’re Offering</span>
                    {{-- <h2 class="sec-title  text-anime-style-2">Dealing in all professional IT services</h2> --}}
                    <h2 id="services-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-id="{{ $title->id }}"
                        class="sec-title">{{ $title->services }} </h2>
                    <p class="sec-text mb-50 wow fadeInUp" data-wow-delay=".4s">IT solutions refer to a broad range of services and technologies designed to address <br> specific business needs, streamline operations, and drive growth.</p>
                </div>
            </div>
        </div>
        <div class="slider-area slider-drag-wrap">
            <div class="swiper th-slider has-shadow" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"2"},"1200":{"slidesPerView":"3"},"1300":{"slidesPerView":"4"}}}'>
                <div class="swiper-wrapper">
                    @php
                        $services = App\Models\Service::all();
                    @endphp
                    @foreach($services as $service)
                    <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="{{ url('service/details/'.$service->slug) }}">
                                    <img src="{{asset('/uploads/services/thumbnails/'. $service->thumbnail)}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="{{ url('service/details/'.$service->slug) }}">{{$service->name}}</a>
                                </h3>
                                <p class="service-box_text">{{Str::limit($service->short_description, 80)}}</p>
                                <a class="th-btn style4" href="{{ url('service/details/'.$service->slug) }}">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    {{-- <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="service-details.html">
                                    <img src="{{asset('frontend/assets/img/service/service_img_2.jpg')}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="service-details.html">Web Development</a>
                                </h3>
                                <p class="service-box_text">Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap.</p>
                                <a class="th-btn style4" href="service-details.html">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="service-details.html">
                                    <img src="{{asset('frontend/assets/img/service/service_img_3.jpg')}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="service-details.html">Cloud Consulting</a>
                                </h3>
                                <p class="service-box_text">Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap.</p>
                                <a class="th-btn style4" href="service-details.html">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="service-details.html">
                                    <img src="{{asset('frontend/assets/img/service/service_img_4.jpg')}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="service-details.html">Machine Learning</a>
                                </h3>
                                <p class="service-box_text">Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap.</p>
                                <a class="th-btn style4" href="service-details.html">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="service-details.html">
                                    <img src="{{asset('frontend/assets/img/service/service_img_2.jpg')}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="service-details.html">House Renovation</a>
                                </h3>
                                <p class="service-box_text">Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap.</p>
                                <a class="th-btn style4" href="service-details.html">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="service-details.html">
                                    <img src="{{asset('frontend/assets/img/service/service_img_1.jpg')}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="service-details.html">Material Supply</a>
                                </h3>
                                <p class="service-box_text">Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap.</p>
                                <a class="th-btn style4" href="service-details.html">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="service-details.html">
                                    <img src="{{asset('frontend/assets/img/service/service_img_4.jpg')}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="service-details.html">General Contracting</a>
                                </h3>
                                <p class="service-box_text">Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap.</p>
                                <a class="th-btn style4" href="service-details.html">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="service-details.html">
                                    <img src="{{asset('frontend/assets/img/service/service_img_2.jpg')}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="service-details.html">Architecture Design</a>
                                </h3>
                                <p class="service-box_text">Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap.</p>
                                <a class="th-btn style4" href="service-details.html">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box service-style-1 gsap-cursor">
                            <div class="service-img">
                                <a href="service-details.html">
                                    <img src="{{asset('frontend/assets/img/service/service_img_1.jpg')}}" alt="">
                                </a>
                            </div>
                            <div class="service-content">
                                <h3 class="box-title">
                                    <a href="service-details.html">House Renovation</a>
                                </h3>
                                <p class="service-box_text">Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap.</p>
                                <a class="th-btn style4" href="service-details.html">
                                    Read More <i class="fa-light fa-arrow-right-long"></i>
                                </a>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
        <div class="service-3-btn text-center mt-60">
            <a href="{{ route('services') }}" class="th-btn black-btn th-icon">View All Services <i class="fa-light fa-arrow-right-long"></i></a>
        </div>
    </div>
</section>

<!--======== CSRF TOKEN ========-->
<meta name="csrf-token" content="{{ csrf_token() }}">
<!--********************************
   		Code Start Here
    ******************************** -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const titleElement = document.getElementById('services-title');

        function saveSliderData(element) {
            let servicesId = element.dataset.id;
            let field = element.id === 'services-title' ? 'services' : '';
            let newValue = element.innerText.trim();

            fetch(`admin/edit-services/${servicesId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ [field]: newValue })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log(`${field} updated successfully`);
                }
            })
            .catch((error) => {
                console.error('Error:', error);
            });
        }
        // Auto save on Enter key press
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault(); // Prevent new line
                saveSliderData(event.target);
                event.target.blur(); // Remove focus
            }
        });
        // Auto save on losing focus
        titleElement.addEventListener('blur', function () {
            saveSliderData(titleElement);
        });
    });
</script>
<!--********************************
   		Code End Here
    ******************************** -->
