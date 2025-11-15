<section class="testi-area7 bg-smoke overflow-hidden space" id="testi-sec" data-bg-src="{{asset('frontend/assets/img/bg/map2.png')}}">
    @php
        $title = App\Models\Title::find(1)
    @endphp
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6">
                <div class="title-area mb-40">
                    <span class="sub-title text-anime-style-2">Testimonials</span>
                    {{-- <h2 class="sec-title text-anime-style-3">What Clients Say About us</h2> --}}
                    <h2 id="testimonials-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-id="{{ $title->id }}"
                        class="sec-title">{{ $title->testimonials }} </h2>
                </div>
                <div class="swiper th-slider testiSlide5" id="testiSlide7" data-slider-options='{"effect":"slide","loop":false,"thumbs":{"swiper":".testi-grid2-thumb"}}'>
                    <div class="swiper-wrapper">
                        @php
                            $reviews = App\Models\Review::latest()->get();
                        @endphp
                        @foreach($reviews as $review)
                        <div class="swiper-slide">
                            <div class="testi-grid2">
                                <div class="box-content">
                                    <p class="box-text">“{{$review->content}}”</p>
                                    <h6 class="box-title">{{$review->reviewer_name}}</h6>
                                    <span class="box-desig">{{$review->designation}}</span>
                                    <div class="box-review">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper th-slider testi-grid2-thumb style2" data-slider-options='{"effect":"slide","slidesPerView":"6","spaceBetween":7,"loop":false}'>
                    <div class="icon-box">
                        <button data-slider-prev="#testiSlide7" class="slider-arrow default"><img src="{{asset('frontend/assets/img/icon/right-arrow2.svg')}}" alt=""></button>
                        <button data-slider-next="#testiSlide7" class="slider-arrow default"><img src="{{asset('frontend/assets/img/icon/left-arrow2.svg')}}" alt=""></button>
                    </div>
                    <div class="swiper-wrapper">
                        @foreach($reviews as $review)
                        <div class="swiper-slide">
                            <div class="box-img">
                                <img src="{{asset('/uploads/reviews/avatars/'.$review->avatar)}}" alt="Image">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="testi-image-wrapp2">
                    <div class="testi-img">
                        <img src="{{asset('frontend/assets/img/testimonial/testi-img1.jpg')}}" alt="">
                    </div>
                    <div class="testi-img2">
                        <img src="{{asset('frontend/assets/img/testimonial/testi-img2.jpg')}}" alt="">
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
        const titleElement = document.getElementById('testimonials-title');

        function saveSliderData(element) {
            let testimonialsId = element.dataset.id;
            let field = element.id === 'testimonials-title' ? 'testimonials' : '';
            let newValue = element.innerText.trim();

            fetch(`admin/edit-testimonials/${testimonialsId}`, {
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
