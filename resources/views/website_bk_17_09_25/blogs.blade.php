@extends('layouts/website/app')
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>Blogs</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li class="active">Blogs</li>
        </ul>
    </div>
</div>
<section class="blog-list">
    <div class="container">
        <div class="row">
            <div class="col-md-9 col-sm-9 col-xs-12">
                @if(isset($blog_lists) && $blog_lists->count() > 0)
                    @foreach($blog_lists as $blog_list)
                        <article class="blog-item">
                            <div class="blog-outer">
                                <div class="blog-post video-post">
                                    <figure class="blog-thumb" style="margin-bottom:30px;">
                                        <img src="{{URL::asset($blog_list->blog_featured_image)}}" alt=""/>
                                        <div class="blog-date">
                                            <strong>{{$blog_list->created_at->format('d-m-Y')}}</strong>
                                        </div>
                                        <div class="thumb-inner">
                                            <a href="https://www.youtube.com/embed/HaHqBI3P1f0"><span class="icon-Play icon"></span></a>
                                        </div>
                                    </figure>
                                    <h3>{{$blog_list->blog_title}}</h3>
                                    <div class="blog-text">
                                        <p>{{substr(strip_tags($blog_list->blog_description),0,300)}}...</p>
                                        <a href="{{@route('website.blog-details-page',['slug'=>$blog_list->blog_slug])}}" class="tj-btn2">Read More <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @else
                    <div class="alert alert-warning">
                        No Blogs Found
                    </div>
                @endif
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="tj-sidebar-outer">
                    @if(isset($latest_blog_lists) && $latest_blog_lists->count() > 0)
                        <div class="recent-post widget">
                            <h3>Recent News</h3>
                            <div class="recent-news">
                                <ul>
                                    @foreach($latest_blog_lists as $latest_blog_list)
                                        <li>
                                            <figure>
                                                <a href="{{@route('website.blog-details-page',['slug'=>$latest_blog_list->blog_slug])}}">
                                                    <img src="{{URL::asset($latest_blog_list->blog_featured_image)}}" height="90" width="90" alt=""/>
                                                </a>
                                            </figure>
                                            <div class="detail-box">
                                                <h4><a href="{{@route('website.blog-details-page',['slug'=>$latest_blog_list->blog_slug])}}">{{$latest_blog_list->blog_title}}</a></h4>
                                                <span><i class="far fa-calendar-alt"></i> {{$latest_blog_list->created_at->format('M d, Y')}}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                    @if(isset($category_lists) && $category_lists->count() > 0)
                        <div class="categroies widget">
                            <h3>Categories</h3>
                            <ul class="cats">
                                @foreach($category_lists as $category_list)
                                    <li><a href="{{@route('website.blog-category-page',['slug'=>$category_list->category_slug])}}">{{$category_list->category_name}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
            @if(isset($blog_lists) && $blog_lists->count() > 0)
                {!! $blog_lists->appends($_GET)->links('website.pagination.custom') !!}
            @endif
        </div>
    </div>
</section>
<section class="tj-cal-to-action">
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-sm-4">
                <div class="cta-box">
                    <img src="{{URL::asset('assets/images/cta-icon1.png')}}" alt=""/>
                    <div class="cta-text">
                        <strong>Best Price Guaranteed</strong>
                        <p>Our commitment to you: find the best rates for shared taxis, one-way, and round-trip journeys, ensuring your travel is both economical and efficient</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="cta-box">
                    <img src="{{URL::asset('assets/images/cta-icon2.png')}}" alt=""/>
                    <div class="cta-text">
                        <strong>24/7 Customer Care</strong>
                        <p>We're here for you around the clock, with dedicated support to assist you in booking your ride and ensuring your journey with us is smooth and hassle-free.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="cta-box">
                    <img src="{{URL::asset('assets/images/cta-icon3.png')}}" alt=""/>
                    <div class="cta-text">
                        <strong>Easy Bookings</strong>
                        <p>Booking your ride with us is simple and quick. Our intuitive platform ensures a seamless experience from start to finish, making your travel plans effortless.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection