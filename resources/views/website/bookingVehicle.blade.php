@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
@if(isset($car_types) && $car_types->count() > 0)
    <section class="choose-your-ride py-30px bg-theme-yellow min-vh-100 h-100">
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
@endsection