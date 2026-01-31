@extends('layouts/website/app')
@section('content')
<div class="tj-inner-banner">
    <div class="container">
        <h2>{{$blog->blog_title}}</h2>
    </div>
</div>
<div class="tj-breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{@route('website.index-page')}}">Home</a></li>
            <li><a href="{{@route('website.blogs-page')}}">Blogs</a></li>
            <li class="active">{{$blog->blog_title}}</li>
        </ul>
    </div>
</div>
<section class="tj-blog-detail">
    <div class="container">
        <div class="row">
            <div class="blog-detail-outer">
                <div class="col-md-9 col-sm-8 col-xs-12">
                    <div class="blog-outer">
                        <figure class="blog-thumb" style="margin-bottom:30px;">
                            @if(!is_null($blog->blog_featured_image))
                                <img src="{{URL::asset($blog->blog_featured_image)}}" alt=""/>
                            @else
                                <img src="{{URL::asset('assets/images/blog_img1.jpg')}}" alt=""/>
                            @endif
                            <div class="blog-date">
                                <strong>{{$blog->created_at->format('d-m-Y')}}</strong>
                            </div>
                        </figure>
                        <h3>{{$blog->blog_title}}</h3>
                        <div class="blog-text">
                            <div>
                                {!!$blog->blog_description!!}
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="col-md-3 col-sm-4 col-xs-12">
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
                </div>
            </div>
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