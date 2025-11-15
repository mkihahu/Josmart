@extends('theme.frontend.master')

@section('title')
    About Us
@endsection

@section('content')
    <div class="breadcumb-wrapper " data-bg-src="{{asset('frontend/assets/img/bg/breadcumb-bg.jpg')}}">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">About Us</h1>
                <ul class="breadcumb-menu">
                    <li><a href="index.html">Home</a></li>
                    <li>About Us</li>
                </ul>
            </div>
        </div>
    </div>
    <!--==============================
About Area
==============================-->
    @include('theme.frontend.home.about_section')

    <!--==============================
    History Area
    ==============================-->
    @include('website.about.sections.history')

    <!--==============================
    Choose Area
    ==============================-->
    <div class="choose-area space">
        <div class="container">
            <div class="row gy-4 align-items-center flex-row-reverse">
                @include('website.about.sections.why')

            </div>
        </div>
    </div>

    <!--==============================
    Counter Area
    ==============================-->
    @include('theme.frontend.home.counter_section')
    <!--==============================
    team Area
    ==============================-->
    @include('theme.frontend.home.team_section')

    <!--==============================
    Testimonial Area
    ==============================-->
    @include('theme.frontend.home.testimonial_section')

@endsection
