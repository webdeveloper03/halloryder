@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        @if(!is_null($blog->blog_featured_image))
            <img src="{{asset($blog->blog_featured_image)}}" alt="" class="img-fluid" />
        @else
            <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
        @endif
    </div>
</section>
<section class="latest-blogs pb-30px bg-theme-yellow min-vh-100 h-100 pt-30px">
    <div class="container-fluid">
        <h2 class="text-capitalize font-21px font-CD-Medium lh-26px mb-3">{{$blog->blog_title}}</h2>
        <div class="p-3 shadow-sm rounded mt-3" style="border:1px solid #000;">
            <div class="blog-text">
                <div>
                    {!!$blog->blog_description!!}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection