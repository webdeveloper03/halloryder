@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Franchise</h4>
		<ul class="breadcrumbs">
			<li class="nav-home">
				<a href="{{  @route('admin.dashboard-page') }}">
					<i class="flaticon-home"></i>
				</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="{{  @route('admin.franchises-index-page') }}">Franchise</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Franchise View</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-8">
			<div class="card card-with-nav">
                <div class="card-header">
                    <div class="row row-nav-line">
                        <ul class="nav nav-tabs nav-line nav-color-secondary" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#profile" role="tab" id="profile-tab" aria-selected="false">Franchise Details</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#payment" role="tab" id="payment-tab" aria-selected="false">Franchise Payment</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#settings" role="tab" aria-selected="false">Bookings</a></li>
                        </ul>
                    </div>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Name</label>
                                        @if(!is_null($user->name))
                                            <p class="mt-2 mb-0">{{$user->name}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Email</label>
                                        @if(!is_null($user->email))
                                            <p class="mt-2 mb-0">{{$user->email}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Phone Number</label>
                                        @if(!is_null($user->phone_number))
                                            <p class="mt-2 mb-0">{{$user->phone_number}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Address</label>
                                        @if(!is_null($user->address))
                                            <p class="mt-2 mb-0">{{$user->address}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>State</label>
                                        @if(isset($user->state_data) && !is_null($user->state_data->state_name))
                                            <p class="mt-2 mb-0">{{$user->state_data->state_name ?? 'NA'}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>City</label>
                                        @if(isset($user->city_data) && !is_null($user->city_data->city_name))
                                            <p class="mt-2 mb-0">{{$user->city_data->city_name ?? 'NA'}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Postal</label>
                                        @if(!is_null($user->postal))
                                            <p class="mt-2 mb-0">{{$user->postal ?? 'NA'}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Aadhar Number</label>
                                        @if(!is_null($user->aadhar_number))
                                            <p class="mt-2 mb-0">{{$user->aadhar_number}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Pan Number</label>
                                        @if(!is_null($user->pan_card))
                                            <p class="mt-2 mb-0">{{$user->pan_card}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Aadhaar Document</label>
										@if(isset($user->aadhaar_document) && !is_null($user->aadhaar_document))
											<a href="{{ URL::asset($user->aadhaar_document) }}" class="btn-sm mt-2 mb-2 btn btn-info" target="_blank">Aadhaar Document</a>
										@else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group form-group-default">
										<label>Pan Document</label>
										@if(isset($user->pan_document) && !is_null($user->pan_document))
											<a href="{{ URL::asset($user->pan_document) }}" class="btn-sm mt-2 mb-2 btn btn-info" target="_blank">Pan Document</a>
										@else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
									</div>
								</div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Bank Account Name</label>
                                        @if(!is_null($user->account_name))
                                            <p class="mt-2 mb-0">{{$user->account_name}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Bank Account Number</label>
                                        @if(!is_null($user->aadhar_number))
                                            <p class="mt-2 mb-0">{{$user->aadhar_number}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Bank Account IFSC</label>
                                        @if(!is_null($user->account_ifsc))
                                            <p class="mt-2 mb-0">{{$user->account_ifsc}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Bank Name</label>
                                        @if(!is_null($user->account_bank))
                                            <p class="mt-2 mb-0">{{$user->account_bank}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Bank Branch</label>
                                        @if(!is_null($user->account_branch))
                                            <p class="mt-2 mb-0">{{$user->account_branch}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Bank UPI</label>
                                        @if(!is_null($user->account_upi))
                                            <p class="mt-2 mb-0">{{$user->account_upi}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <h3>Franchise Details</h3>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>State</label>
                                        @if(isset($user->fr_state_data) && !is_null($user->fr_state_data->state_name))
                                            <p class="mt-2 mb-0">{{$user->fr_state_data->state_name ?? 'NA'}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>City</label>
                                        @if(isset($user->fr_city_data) && !is_null($user->fr_city_data->city_name))
                                            <p class="mt-2 mb-0">{{$user->fr_city_data->city_name ?? 'NA'}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Postal</label>
                                        @if(isset($user->city_pin_data) && !is_null($user->city_pin_data))
                                            <p class="mt-2 mb-0">{{$user->city_pin_data->pin_code ?? 'NA'}}</p>
                                        @else
                                            <p class="mt-2 mb-0">NA</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered yajra-datatable2 w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Paid Amount</th>
                                            <th>Payment Type</th>
                                            <th>Reference Id</th>
                                            <th>Payment Status</th>
                                            <th>Paid At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!isset($user->franchise_payment))
                                            <tr>
                                                <td colspan="6" class="text-center">No data available in table</td>
                                            </tr>
                                        @endif
                                        @if(isset($user->franchise_payment) && !empty($user->franchise_payment))	
                                            <tr>
                                                <td>1</td>
                                                <td>{{$user->franchise_payment->total_amount}}</td>
                                                <td>{{$user->franchise_payment->payment_method}}</td>
                                                <td>{{$user->franchise_payment->reference_id}}</td>
                                                <td>
                                                    @if($user->franchise_payment->payment_status == 1)
                                                        <span class="badge badge-success">Success</span>
                                                    @elseif($user->franchise_payment->payment_status == 2)
                                                        <span class="badge badge-warning">Pending</span>
                                                    @elseif($user->franchise_payment->payment_status == 3)
                                                        <span class="badge badge-danger">Cancelled</span>
                                                    @elseif($user->franchise_payment->payment_status == 4)
                                                        <span class="badge badge-danger">Failed</span>
                                                    @else
                                                        <span class="badge badge-info">NA</span>
                                                    @endif  
                                                </td>
                                                <td>
                                                    {{$user->franchise_payment->created_at->format('d-m-Y')}}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered yajra-datatable w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Booking Mode</th>
                                            <th>Booking ID</th>
                                            <th>Booking Date</th>
                                            <th>Vehicle</th>
                                            <th>Vehicle Type</th>
                                            <th>Pick Location</th>
                                            <th>Drop Location</th>
                                            <th>Booking Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>            
		</div>
        <div class="col-md-4">
			<div class="card card-profile card-secondary">
				<div class="card-header" style="background-image: url('<?php echo URL::asset("admin-assets/img/blogpost.jpg") ?>')">
					<div class="profile-picture">
						<div class="avatar avatar-xl">
							@if(isset($user->profile_picture) && !is_null($user->profile_picture))
        						<img src="{{ URL::asset($user->profile_picture) }}" alt="..." class="avatar-img rounded-circle">
        					@else
        						<img src="{{ URL::asset('admin-assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
        					@endif
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="user-profile text-center">
						<div class="name">
                            {{ $user->name }}
                        </div>
						<div class="job">
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                            <p>{{ $user->email }}</p>
                        </div>
						<div class="job">
                            <i class="fa fa-phone" aria-hidden="true"></i>
                            <p>{{ $user->phone_number }}</p>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
  $(function () {
    var table = $('.yajra-datatable').DataTable({
    	dom: 'Bfrtip',
    	buttons: [
            'copyHtml5',
            'excelHtml5',
            'pdfHtml5',
            'csvHtml5',
        ],
        processing: true,
        serverSide: true,
        ajax: {
			url  : "{{ @route('admin.get-franchise-rides-page',['id'=>$user->id]) }}",
			type : 'POST'
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'booking_mode', name: 'booking_mode'},
            {data: 'ride_uid', name: 'ride_uid'},
            {data: 'ride_date', name: 'ride_date'},
            {data: 'car_name', name: 'car_name'},
            {data: 'car_type', name: 'car_type'},
            {data: 'pickup_location', name: 'pickup_location'},
            {data: 'drop_location', name: 'drop_location'},
            {data: 'ride_status', name: 'ride_status'},
            {
                data: 'action', 
                name: 'action', 
                orderable: true, 
                searchable: true
            },
        ]
    });
    $('.dt-button').addClass('btn btn-primary btn-sm text-white');
  });
</script>
@endsection