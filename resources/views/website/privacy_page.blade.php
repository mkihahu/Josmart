@extends('theme.frontend.master')

@section('title')
   Privacy Policy
@endsection
@section('content')
    <div class="breadcumb-wrapper " data-bg-src="{{asset('frontend/assets/img/bg/breadcumb-bg.jpg')}}">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">Privacy Policy</h1>
                <ul class="breadcumb-menu">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Privacy Policy</li>
                </ul>
            </div>
        </div>
    </div>
    @php
        $policy = App\Models\Policy::find(1);
    @endphp
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12 col-lg-10">
                    <div class="page-single">
                        <div class="service-img sv-details-img">
                            <img class="w-100" src="{{asset('frontend/assets/img/widget/privacy.jpg')}}" alt="">
                        </div>
                        <div class="page-content sv-content d-block">
                            <h2 class="box-title">{{$policy->title}}</h2>
                            {!! $policy->content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
