@extends('theme.frontend.master')

@section('title')
    Our Portfolio
@endsection

@section('content')
    <div class="breadcumb-wrapper " data-bg-src="{{asset('frontend/assets/img/bg/breadcumb-bg.jpg')}}">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">Our Portfolio</h1>
                <ul class="breadcumb-menu">
                    <li><a href="index.html">Home</a></li>
                    <li>Projects</li>
                </ul>
            </div>
        </div>
    </div>
    <!--==============================
    Gallery Area
    ==============================-->
    <div class="overflow-hidden space" id="case-study-sec">
        <div class="container">
            <div class="row gy-4">
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner1.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">Web & Mobile Development</a>
                                </h4>
                                <span class="case-subtitle">Development</span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner2.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">UiUx Design</a>
                                </h4>
                                <span class="case-subtitle">Design </span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner3.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">Website Design</a>
                                </h4>
                                <span class="case-subtitle">Management</span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner4.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">WordPress Development</a>
                                </h4>
                                <span class="case-subtitle">Project Analysis</span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner5.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">Game Development</a>
                                </h4>
                                <span class="case-subtitle">Designer</span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner6.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">Python Development</a>
                                </h4>
                                <span class="case-subtitle">Developer</span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner7.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">Java Development</a>
                                </h4>
                                <span class="case-subtitle">Engineer</span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner8.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">Php Development</a>
                                </h4>
                                <span class="case-subtitle">Backend</span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="case-box style2 position-relative">
                        <div class="case-img global-img">
                            <img src="{{asset('frontend/assets/img/project/project-inner9.jpg')}}" alt="case image">
                            <a href="project-details.html" class="icon-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                        <div class="case-content">
                            <div class="media-left">
                                <h4 class="box-title">
                                    <a href="project-details.html">Php Development</a>
                                </h4>
                                <span class="case-subtitle">Backend</span>
                            </div>
                        </div>
                        <div class="case-action">
                            <a href="project.html" class="case-btn"><i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="th-pagination mt-60 mt-60 mb-0 text-center">
                <ul>
                    <li><a class="active" href="blog.html">1</a></li>
                    <li><a href="blog.html">2</a></li>
                    <li><a href="blog.html">3</a></li>
                    <li><a href="blog.html">4</a></li>
                    <li><a class="next-page" href="blog.html"><i class="fa-sharp fa-light fa-arrow-right"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
@endsection
