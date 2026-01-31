@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="latest-blogs pb-30px bg-theme-yellow min-vh-100 h-100 pt-30px">
    <div class="container-fluid">
        @if(isset($blog_lists) && $blog_lists->count() > 0)
        <h2 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Latest Blogs</h2>
        <p class="font-CD-Light font-12px lh-15px mb-10px">Check Our Latest Blogs</p>
        <div class="row pb-3">
            @foreach($blog_lists as $blog_list)
                <div class="col-6">
                    <div class="blog-box">
                        <div class="position-relative">
                            <img src="{{asset($blog_list->blog_featured_image)}}" alt="" class="img-fluid" />
                            <span class="date-blog">{{$blog_list->created_at->format('M d, Y')}}</span>
                        </div>
                        <div class="mt-10px">
                            <a href="{{@route('website.blog-details-page',['slug'=>$blog_list->blog_slug])}}" class="text-theme-black tdh">
                                <h6 class="m-0 title-blog">{{$blog_list->blog_title}}</h6>
                                <p>{{substr(strip_tags($blog_list->blog_description),0,100)}}...</p>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection