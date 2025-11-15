@extends('theme.frontend.master')

@section('title')
    Blogs and Articles
@endsection

@section('content')
    <!--==============================
    Breadcumb
    ============================== -->
    <div class="breadcumb-wrapper " data-bg-src="{{asset('frontend/assets/img/bg/breadcumb-bg.jpg')}}">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">News & Articles</h1>
                <ul class="breadcumb-menu">
                    <li><a href="index.html">Home</a></li>
                    <li>News & Articles</li>
                </ul>
            </div>
        </div>
    </div>
    <!--==============================
    Blog Area
    ==============================-->
    <section class="th-blog-wrapper space-top space-extra-bottom">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 col-lg-7">
                    <div class="th-blog blog-single has-post-thumbnail">
                        <div class="blog-img">
                            <a href="blog-details.html"><img src="{{asset('frontend/assets/img/blog/blog-s-1-1.jpg')}}" alt="Blog Image"></a>
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a class="author" href="blog.html"><i class="fa-light fa-user"></i>by David Smith</a>
                                <a href="blog.html"><i class="fa-regular fa-calendar"></i>05 May,
                                    2025</a>
                                <a href="blog-details.html"><img src="{{asset('frontend/assets/img/icon/map.svg')}}" alt="">Sea Beach</a>
                            </div>
                            <h2 class="blog-title">
                                <a href="blog-details.html">Top 10 IT Solutions Every Business Needs in 2025</a>
                            </h2>
                            <p class="blog-text">In today’s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach to technology adoption and management.</p>

                            <a href="blog-details.html" class="th-btn style4 th-icon">Read More <i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="th-blog blog-single has-post-thumbnail">
                        <div class="blog-img th-slider" data-slider-options='{"effect":"fade"}'>
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <a href="blog-details.html">
                                        <img src="{{asset('frontend/assets/img/blog/blog-s-1-2.jpg')}}" alt="Blog Image">
                                    </a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="blog-details.html">
                                        <img src="{{asset('frontend/assets/img/blog/blog-s-1-3.jpg')}}" alt="Blog Image">
                                    </a>
                                </div>
                            </div>
                            <button class="slider-arrow slider-prev"><i class="far fa-arrow-left"></i></button>
                            <button class="slider-arrow slider-next"><i class="far fa-arrow-right"></i></button>
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a class="author" href="blog.html"><i class="fa-light fa-user"></i>by David Smith</a>
                                <a href="blog.html"><i class="fa-regular fa-calendar"></i>05 May,
                                    2025</a>
                                <a href="blog-details.html"><img src="{{asset('frontend/assets/img/icon/map.svg')}}" alt="">Sea Beach</a>
                            </div>
                            <h2 class="blog-title"><a href="blog-details.html">Exploring the Benefits of End-to-End IT Solution Services</a>
                            </h2>
                            <p class="blog-text">In today’s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach to technology adoption and management.</p>
                            <a href="blog-details.html" class="th-btn style4 th-icon">Read More <i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="th-blog blog-single blog-2 smoke-bg has-post-thumbnail">
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a class="author" href="blog.html"><i class="fa-light fa-user"></i>by David Smith</a>
                                <a href="blog.html"><i class="fa-regular fa-calendar"></i>05 May,
                                    2025</a>
                                <a href="blog-details.html"><img src="{{asset('frontend/assets/img/icon/map.svg')}}" alt="">Sea Beach</a>
                            </div>
                            <h2 class="blog-title"><a href="blog-details.html">The Impact of AI and Machine Learning on IT Solutions</a>
                            </h2>
                            <p class="blog-text">In today’s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach to technology adoption.</p>
                            <a href="blog-details.html" class="th-btn style4 th-icon">Read More <i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="th-blog blog-single has-post-thumbnail">
                        <div class="blog-img" data-overlay="bg-title" data-opacity="5">
                            <a href="blog-details.html"><img src="{{asset('frontend/assets/img/blog/blog-s-1-2.jpg')}}" alt="Blog Image"></a>
                            <a href="https://www.youtube.com/watch?v=5wOhrU2V-SI" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a class="author" href="blog.html"><i class="fa-light fa-user"></i>by David Smith</a>
                                <a href="blog.html"><i class="fa-regular fa-calendar"></i>05 May,
                                    2025</a>
                                <a href="blog-details.html"><img src="{{asset('frontend/assets/img/icon/map.svg')}}" alt="">Sea Beach</a>
                            </div>
                            <h2 class="blog-title">
                                <a href="blog-details.html">The Benefits of 24/7 IT Support for Growing Businesses</a>
                            </h2>
                            <p class="blog-text">In today’s fast-evolving digital landscape, businesses need a clear IT strategy to align technology with their long-term goals. IT Strategy & Planning services help organizations optimize resources, improve efficiency, enhance security, and drive innovation through a structured approach to technology adoption and management.</p>
                            <a href="blog-details.html" class="th-btn style4 th-icon">Read More <i class="fa-light fa-arrow-right-long"></i></a>
                        </div>
                    </div>

                    <div class="th-pagination mt-60 ">
                        <ul>
                            <li><a class="active" href="blog.html">1</a></li>
                            <li><a href="blog.html">2</a></li>
                            <li><a href="blog.html">3</a></li>
                            <li><a href="blog.html">4</a></li>
                            <li><a class="next-page" href="blog.html"><i class="fa-sharp fa-light fa-arrow-right"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xxl-4 col-lg-5">
                    <aside class="sidebar-area">
                        <div class="widget widget_search  ">
                            <form class="search-form">
                                <input type="text" placeholder="Search">
                                <button type="submit"><i class="far fa-search"></i></button>
                            </form>
                        </div>
                        <div class="widget widget_categories  ">
                            <h3 class="widget_title">Categories</h3>
                            <ul>
                                <li>
                                    <a href="blog.html">IT Strategy & Planning</a>
                                    <span><i class="fa-regular fa-arrow-up-right"></i></span>
                                </li>
                                <li>
                                    <a href="blog.html">Web Developments</a>
                                    <span><i class="fa-regular fa-arrow-up-right"></i></span>
                                </li>
                                <li>
                                    <a href="blog.html">Cloud Consulting</a>
                                    <span><i class="fa-regular fa-arrow-up-right"></i></span>
                                </li>
                                <li>
                                    <a href="blog.html">Machine Learning</a>
                                    <span><i class="fa-regular fa-arrow-up-right"></i></span>
                                </li>
                                <li>
                                    <a href="blog.html">Database Security</a>
                                    <span><i class="fa-regular fa-arrow-up-right"></i></span>
                                </li>
                                <li>
                                    <a href="blog.html">IT Management</a>
                                    <span><i class="fa-regular fa-arrow-up-right"></i></span>
                                </li>
                            </ul>
                        </div>
                        <div class="widget  ">
                            <h3 class="widget_title">Recent Posts</h3>
                            <div class="recent-post-wrap">
                                <div class="recent-post">
                                    <div class="media-img">
                                        <a href="blog-details.html"><img src="{{asset('frontend/assets/img/blog/recent-post-1-1.jpg')}}" alt="Blog Image"></a>
                                    </div>
                                    <div class="media-body">
                                        <div class="recent-post-meta">
                                            <a href="blog.html"><i class="fa-solid fa-calendar-days"></i>22 Sep, 2025</a>
                                        </div>
                                        <h4 class="post-title"><a class="text-inherit" href="blog-details.html">5 Common IT Issues and How to Solve Them</a></h4>
                                    </div>
                                </div>
                                <div class="recent-post">
                                    <div class="media-img">
                                        <a href="blog-details.html"><img src="{{asset('frontend/assets/img/blog/recent-post-1-2.jpg')}}" alt="Blog Image"></a>
                                    </div>
                                    <div class="media-body">
                                        <div class="recent-post-meta">
                                            <a href="blog.html"><i class="fa-solid fa-calendar-days"></i>25 Sep, 2025</a>
                                        </div>
                                        <h4 class="post-title"><a class="text-inherit" href="blog-details.html">Hybrid Cloud Solutions: The Best of Both Worlds</a></h4>

                                    </div>
                                </div>
                                <div class="recent-post">
                                    <div class="media-img">
                                        <a href="blog-details.html"><img src="{{asset('frontend/assets/img/blog/recent-post-1-3.jpg')}}" alt="Blog Image"></a>
                                    </div>
                                    <div class="media-body">
                                        <div class="recent-post-meta">
                                            <a href="blog.html"><i class="fa-solid fa-calendar-days"></i>27 Sep, 2025</a>
                                        </div>
                                        <h4 class="post-title"><a class="text-inherit" href="blog-details.html">Top 10 IT Solutions Every Business.</a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="widget widget_tag_cloud  ">
                            <h3 class="widget_title">Popular Tags</h3>
                            <div class="tagcloud">
                                <a href="blog.html">Advice</a>
                                <a href="blog.html">Technology</a>
                                <a href="index.html">Atek</a>
                                <a href="blog.html">Ux/Ui</a>
                                <a href="blog.html">Consulting</a>
                                <a href="blog.html">Solution</a>
                                <a href="blog.html">Health</a>
                                <a href="blog.html">IT Solution</a>
                                <a href="blog.html">Cloud</a>
                            </div>
                        </div>
                        <div class="widget widget_banner  " data-bg-src="{{asset('frontend/assets/img/bg/widget_banner.jpg')}}">
                            <div class="widget-banner position-relative text-center">
                                <span class="icon"><i class="fa-solid fa-phone"></i></span>
                                <span class="text">Need Help? Call Here</span>
                                <a class="phone" href="tel:+25669872564">+256 6987 2564</a>
                                <a href="contact.html" class="th-btn style6">Get A Quote <i class="fa-light fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection
