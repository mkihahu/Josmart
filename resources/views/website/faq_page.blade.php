@extends('theme.frontend.master')

@section('title')
    FAQs
@endsection

@section('content')
    <!--==============================
    Breadcumb
    ============================== -->
    <div class="breadcumb-wrapper " data-bg-src="{{asset('frontend/assets/img/bg/breadcumb-bg.jpg')}}">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">FAQS</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>FAQs</li>
                </ul>
            </div>
        </div>
    </div>
    <!--==============================
    Faq Area
    ==============================-->
    @include('theme.frontend.home.faq_section')

@endsection
