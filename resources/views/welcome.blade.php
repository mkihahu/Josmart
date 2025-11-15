@extends('theme.frontend.master')

@section('content')
    <!--==============================
    Hero Area
    ==============================-->
    @include('theme.frontend.home.hero_section')

    <!--======== / Hero Section ========--><!--==============================

    Category Area
    ==============================-->
    @include('theme.frontend.home.category_section')

    <!--==============================
    About Area
    ==============================-->
    @include('theme.frontend.home.about_section')

    <!--==============================
    Servce Area
    ==============================-->
    @include('theme.frontend.home.services_section')

    <!--==============================
    Brand Area
    ==============================-->
    @include('theme.frontend.home.brand_section')

    <!--==============================
    Choose Area
    ==============================-->
    @include('theme.frontend.home.choose_section')

    <!--==============================
    Counter Area
    ==============================-->
    @include('theme.frontend.home.counter_section')

    <!--==============================
    Case Area
    ==============================-->
    {{-- @include('theme.frontend.home.case_section') --}}

    <!--==============================
    Project Area
    ==============================-->
    @include('theme.frontend.home.project_section')

    <!--==============================
    team Area
    ==============================-->
    @include('theme.frontend.home.team_section')

    <!--==============================
    Cta Area
    ==============================-->
    @include('theme.frontend.home.cta_section')

    <!--==============================
    Faq Area
    ==============================-->
    {{-- @include('theme.frontend.home.faq_section') --}}

    <!--==============================
    Testimonial Area
    ==============================-->
    @include('theme.frontend.home.testimonial_section')

    <!--==============================
    Blog Area
    ==============================-->
    @include('theme.frontend.home.blog_section')

@endsection
