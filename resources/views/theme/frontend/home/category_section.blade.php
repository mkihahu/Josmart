<section class="category-area3 space">
    @php
        $title = App\Models\Title::find(1)
    @endphp
    <div class="container th-container">
        <div class="row justify-content-center">
            <div class="col-xl-6">
                <div class="title-area text-center mb-55">
                    <span class="sub-title text-anime-style-2">Our Features</span>
                    {{-- <h2 class="sec-title text-anime-style-3">Features of High-Quality Tech Support Services</h2> --}}
                    <h2 id="features-title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-id="{{ $title->id }}"
                        class="sec-title">{{ $title->features }} </h2>
                </div>
            </div>
        </div>
        <div class="slider-area category-style-3">
            <div class="swiper th-slider has-shadow category-slider3" id="categorySlider3" data-slider-options='{"breakpoints":{"0":{"slidesPerView":1},"576":{"slidesPerView":"1"},"768":{"slidesPerView":"2"},"992":{"slidesPerView":"3"},"1200":{"slidesPerView":"3"},"1400":{"slidesPerView":"5"}}}'>
                <div class="swiper-wrapper">
                    @php
                        $features = App\Models\Feature::all();
                    @endphp
                    @foreach($features as $feature)
                    <div class="swiper-slide">
                        <div class="category-card single2">
                            <div class="box-img global-img">
                                <a href="#"><img src="{{asset('/uploads/feature/images/'. $feature->image)}}" alt="Image"></a>
                            </div>
                            <h3 class="box-title"><a href="#">{{ $feature->name }}</a></h3>
                            <span class="category-text">{{ $feature->description }}</span>
                        </div>
                    </div>
                    @endforeach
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
        const titleElement = document.getElementById('features-title');

        function saveSliderData(element) {
            let featuresId = element.dataset.id;
            let field = element.id === 'features-title' ? 'features' : '';
            let newValue = element.innerText.trim();

            fetch(`admin/edit-features/${featuresId}`, {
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
