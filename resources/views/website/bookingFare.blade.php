@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="latest-blogs pb-30px bg-theme-yellow min-vh-100 h-100 pt-30px">
    <div class="container-fluid">
        <h2 class="text-capitalize font-21px font-CD-Medium lh-26px mb-3">Booking Fare</h2>
        <div class="table-responsive">
            <table class="table mb-0 bg-transparent" style="border-collapse: collapse;">
                <thead>
                    <tr>
                        <th class="bg-transparent border border-dark rounded-top-start">No</th>
                        <th class="bg-transparent border border-dark">Vehicle Type</th>
                        <th class="bg-transparent border border-dark">Time Slot</th>
                        <th class="bg-transparent border border-dark">Sale Price</th>
                        <th class="bg-transparent border border-dark">Driver Commission</th>
                        <th class="bg-transparent border border-dark">Franchise Commission</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($ride_prices) && $ride_prices->count() > 0)
                        @foreach($ride_prices as $ride_price)
                            <tr>
                                <td class="bg-transparent border border-dark">{{$loop->iteration}}</td>
                                <td class="bg-transparent border border-dark">{{$ride_price->car_type_data->type_name ?? 'NA'}}</td>
                                <td class="bg-transparent border border-dark">
                                    @php
                                        $time_slot = 'NA';
                                        if($ride_price->time_slot == 1){
                                            $time_slot = '<label class="badge bg-success">Morning</label>';
                                        }elseif($ride_price->time_slot == 2){
                                            $time_slot = '<label class="badge bg-info">Afternoon</label>';
                                        }elseif($ride_price->time_slot == 3){
                                            $time_slot = '<label class="badge bg-info">Evening</label>';
                                        }elseif($ride_price->time_slot == 4){
                                            $time_slot = '<label class="badge bg-primary">Night</label>';
                                        }
                                    @endphp 
                                    {!!$time_slot!!}
                                </td>
                                <td class="bg-transparent border border-dark">Rs {{number_format($ride_price->sale_price,2)}} [ Per KM ]</td>
                                <td class="bg-transparent border border-dark">Rs {{number_format($ride_price->driver_commission,2) ?? '0.00'}} [ Per KM ]</td>
                                <td class="bg-transparent border border-dark">Rs {{number_format($ride_price->franchise_commission,2) ?? '0.00'}} [ Per KM ]</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="9" class="text-center bg-transparent border border-dark">
                                No Booking Found
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection