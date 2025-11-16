<div class="position-relative space overflow-hidden" id="faq-sec">
    <div class="container">
        <div class="row gy-4 align-items-center justify-content-between">
            <div class="col-xl-4 col-lg-4">
                <div class="title-area mb-30">
                    <span class="sub-title">Need Any Help?</span>
                    <h2 class="sec-title">Frequently Asked Question</h2>
                </div>
                <p class="sec-text">If you have an issue or question that requires immediate assistance, you can click the button below to chat live with a Customer Service representative.</p>

                <p class="sec-text">Please allow 06 – 12 business days from the time your package arrives back to us for a refund to be issued.</p>
                <div class="faq4-form mt-30">
                    <form action="{{ route('contact.question') }}" method="POST" class="contact-form" id="contactUSForm">
                        @csrf
                        <h3 class="sec-title mb-25">Have any Question</h3>
                        <div class="row">
                            <div class="col-12 form-group">
                                <input type="text" class="form-control" name="name" id="name3" placeholder="First Name">
                                <img src="{{asset('frontend/assets/img/icon/user.svg')}}" alt="">
                            </div>
                            <div class="form-group col-12">
                                <textarea name="message" id="message" cols="30" rows="3" class="form-control" placeholder="Your Message"></textarea>
                                <img src="{{asset('frontend/assets/img/icon/chat.svg')}}" alt="">
                            </div>
                            <div class="form-btn col-12">
                                <button type="submit" class="th-btn style3">Ask Question Now</button>
                            </div>
                        </div>
                        <p class="form-messages mb-0 mt-3"></p>
                    </form>
                    {{-- Success Alert --}}
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    {{-- End Success Alert --}}
                </div>
            </div>
            <div class="col-xl-8 col-lg-8">
                <div class="ps-xl-5 ms-xl-4">
                    <div class="accordion" id="faqAccordion">
                        @php
                        $faqs = App\Models\FAQ::all();
                        @endphp
                        @foreach($faqs as $faq)
                        <div class="accordion-card style4">
                            <div class="accordion-header" id="collapse-item{{ $faq->question }}">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse{{ $faq->id }}" aria-expanded="false" aria-controls="collapse-1">
                                    {{ $faq->question }} </button>
                            </div>
                            <div id="collapse{{ $faq->id }}" class="accordion-collapse collapse" aria-labelledby="collapse-item-1" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p class="faq-text">{{ $faq->answer }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
