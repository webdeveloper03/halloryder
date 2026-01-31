@extends('layouts/website/app')
@section('content')

{{-- 1. Hero Section (Unchanged) --}}
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>

{{-- 2. Choose Your Ride Section (Unchanged) --}}
@if(isset($car_types) && $car_types->count() > 0)
    <section class="choose-your-ride py-30px bg-theme-yellow">
        <div class="container-fluid">
            <h2 class="text-capitalize font-21px font-CD-Medium lh-26px mb-10px">Choose your Ride</h2>
            <div class="row">
                @foreach($car_types as $car_type)
                    <div class="col-6">
                        <div class="ride-box">
                            <a href="{{@route('website.booking-page',['ride_type'=>$car_type->type_slug])}}">
                                @if(!is_null($car_type->type_image))
                                    <img src="{{asset($car_type->type_image)}}" alt="{{$car_type->type_name}}" class="img-fluid" >
                                @else
                                    <img src="{{asset('assets/img/ride-1.png')}}" alt="{{$car_type->type_name}}" class="img-fluid" />
                                @endif
                            </a>
                            <div class="d-flex mt-10px">
                                <a href="{{@route('website.booking-page',['ride_type'=>$car_type->type_slug])}}">
                                    <h6 class="m-0 lh-20px text-capitalize">{{$car_type->type_name}}</h6>
                                </a>
                                <a href="{{@route('website.booking-page',['ride_type'=>$car_type->type_slug])}}" class="d-block ms-auto">
                                    <img src="{{asset('assets/img/arrow-right.svg')}}" alt="" class="flex-shrink-0 img-fluid arrow-icon" />
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- 3. Latest Blogs Section (Unchanged) --}}
@if(isset($blog_lists) && $blog_lists->count() > 0)
    <section class="latest-blogs pb-30px bg-theme-yellow">
        <div class="container-fluid">
            <h2 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Latest Blogs</h2>
            <p class="font-CD-Light font-12px lh-15px mb-10px">Check Our Latest Blogs</p>
            <div class="row overflow-x-auto flex-nowrap pb-3">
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
        </div>
    </section>
@endif

{{-- 4. NEW: Download App Buttons (Added Here) --}}
<section class="download-apps pb-30px bg-theme-yellow">
    <div class="container-fluid">
        <div class="row">
            <div class="col-6">
                {{-- User App Link --}}
                <a href="https://halloryder.selfyclub.com/public/app/user-app.apk" class="btn btn-dark btn-sm w-100 rounded-3" target="_blank">
                    Download User App
                </a>
            </div>
            <div class="col-6">
                {{-- Driver App Link --}}
                <a href="https://halloryder.selfyclub.com/public/app/driver-app.apk" class="btn btn-outline-dark btn-sm w-100 rounded-3" target="_blank">
                    Download Driver App
                </a>
            </div>
        </div>
    </div>
</section>

@endsection