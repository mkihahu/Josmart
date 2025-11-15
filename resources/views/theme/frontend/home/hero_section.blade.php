<div class="th-hero-wrapper hero-1" id="hero">
    <div class="swiper th-slider hero-slider-1" id="heroSlide1" data-slider-options='{"effect":"fade","menu": ["", "", ""],"heroSlide1": {"swiper-container": {"pagination": {"el": ".swiper-pagination", "clickable": true }}}}'>
        <div class="swiper-wrapper">
            @php
                $sliders = App\Models\Slider::all();
            @endphp
            @foreach($sliders as $slider)
            <div class="swiper-slide">
                <div class="hero-inner">
                    <div class="th-hero-bg" data-bg-src="{{asset('uploads/slider/images/'. $slider->image)}}">
                    </div>
                    <div class="hero-1-shape d-none d-lg-block" data-ani="slideinleft" data-ani-delay="0.8s">
                        <img src="{{asset('frontend/assets/img/shape/hero-1-shape.png')}}" alt="hero-shape">
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-9 col-lg-8">
                                <div class="hero-style1">
                                    <span class="sub-title style1" id="slider-subtitle" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-id="{{ $slider->id }}"
                                    data-ani="slideinup" data-ani-delay="0.2s">{{ $slider->subtitle }}</span>
                                    <h1 id="slider-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-id="{{ $slider->id }}"
                                        class="hero-title" data-ani="slideinup" data-ani-delay="0.8s">
                                        {{ $slider->title }} </h1>
                                    <p id="slider-description" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-id="{{ $slider->id }}"
                                        class="hero-text text-white" data-ani="slideinup" data-ani-delay="0.6s">{{ $slider->description }}</p>
                                    <div class="btn-group" data-ani="slideinup" data-ani-delay="1s">
                                        <a href="{{ route('contact') }}" class="th-btn style7 th-icon">
                                            Discover More <i class="fa-light fa-arrow-right-long"></i>
                                        </a>
                                        <a href="service.html" class="th-btn style2 th-icon">
                                            Our Services <i class="fa-light fa-arrow-right-long"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="th-swiper-custom">
            <button data-slider-prev="#heroSlide1" class="slider-arrow slider-prev"><img src="{{asset('frontend/assets/img/icon/right-arrow.svg')}}" alt=""></button>
            <div class="slider-pagination"></div>
            <button data-slider-next="#heroSlide1" class="slider-arrow slider-next"><img src="{{asset('frontend/assets/img/icon/left-arrow.svg')}}" alt=""></button>
        </div>

    </div>
</div>
<!--======== / Hero Section ========-->

<!--==============================
Feature Area
==============================-->
<section class="">
    <div class="feature-list-wrap">
        <div class="feature-area overflow-hidden " id="feature-area">
            <div class="row gx-0 justify-content-center">
                <div class="col-xl-4 col-lg-6">
                    <div class="feature-item d-flex align-items-start">
                        <div class="feature-item_icon">
                            <img src="{{asset('frontend/assets/img/icon/feature_1_1.svg')}}" alt="icon">
                        </div>
                        <div class="media-body">
                            <h3 class="box-title text-anime-style-2">Highly Expert Team</h3>
                            <p class="feature-item_text wow fadeInUp">We provide the most responsive and functional IT design</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6">
                    <div class="feature-item d-flex align-items-start">
                        <div class="feature-item_icon">
                            <img src="{{asset('frontend/assets/img/icon/feature_1_2.svg')}}" alt="icon">
                        </div>
                        <div class="media-body">
                            <h3 class="box-title text-anime-style-2">24/7 Customer Service</h3>
                            <p class="feature-item_text">We provide the most responsive and functional IT design</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6">
                    <div class="feature-item d-flex align-items-start">
                        <div class="feature-item_icon">
                            <img src="{{asset('frontend/assets/img/icon/feature_1_3.svg')}}" alt="icon">
                        </div>
                        <div class="media-body">
                            <h3 class="box-title text-anime-style-2">Competitive Pricing</h3>
                            <p class="feature-item_text">We provide the most responsive and functional IT design</p>
                        </div>
                    </div>
                </div>
            </div>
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
        const titleElement = document.getElementById('slider-title');
        const subtitleElement = document.getElementById('slider-subtitle');
        const descriptionElement = document.getElementById('slider-description');

        function saveSliderData(element) {
            let sliderId = element.dataset.id;
            let field =element.id === 'slider-title' ? 'title' :
                        element.id === 'slider-subtitle' ? 'subtitle' :
                        element.id === 'slider-description' ? 'description' : '';
            let newValue = element.innerText.trim();

            fetch(`admin/edit-slider/${sliderId}`, {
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
        [titleElement, subtitleElement, descriptionElement].forEach(element => {
            element.addEventListener('blur', function () {
                saveSliderData(element);
            });
        });
    });
</script>
<!--********************************
   		Code End Here
    ******************************** -->
