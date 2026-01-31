@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Franchise Prices</h4>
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
				<a href="{{  @route('admin.franchise-prices-index-page') }}">Franchise Prices</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Franchise Prices Listing</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Franchise Prices Listing</h4>
						<a href="{{  @route('admin.create-franchise-prices-page') }}" class="btn btn-primary btn-sm">Add New</a>
					</div>
				</div>
				<div class="card-body">
					{{-- <div class="card">
						<div class="card-header">
							<h4 class="card-title w-100">Filter</h4>
						</div>
						<div class="card-body">
							<div class="row justify-content-center">
								<div class="col-md-4">
									<div class="form-group">
										<label>Vehicle Type <span class="required-label">*</span></label>
										<select class="form-control selectbox" id="car_type_id" onchange="filter_options();" name="car_type_id" required data-msg-required="Please select the car type">
											<option value="">Select Car Type</option>
											@if(isset($car_types) && $car_types->count() > 0)
												@foreach($car_types as $car_type)
													<option value="{{$car_type->id}}">{{$car_type->type_name}}</option>
												@endforeach
											@endif
										</select>
									</div>
								</div>
							</div>
						</div>
					</div> --}}
					<div class="table-responsive mt-3">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>City</th>
					                <th>State</th>
					                <th>Pin Code</th>
					                <th>Franchise Cost</th>
					                <th>Created Date</th>
					                <th>Price Status</th>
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
@endsection
@section('script')
<script type="text/javascript">
  var table = $('.yajra-datatable').DataTable({
    	dom: 'Bfrtip',
    	buttons: [
			{
				extend: 'excel',
				footer: false,
				exportOptions: {
					columns: [0,1,2,3,4,5,6,7,8,9,10]
				}
			},
            'copyHtml5',
            // 'excelHtml5',
            'pdfHtml5',
            'csvHtml5',
			'pageLength'
        ],
		lengthMenu: [
			[10,100,200,300,400, -1],
			[10,100,200,300,400, 'All']
		],
		'aoColumnDefs': [{
         'bSortable': false,
         'aTargets': [-1] // 1st one, start by the right /
            }],
        processing: true,
        serverSide: true,
        ajax: {
			url  : "{{ @route('admin.get-franchise-prices-page') }}",
			type : 'POST',
			'data' : function(data){
				var token =  "{{ csrf_token() }}";
				data._token = token;
			},
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'city_name', name: 'city_name'},
            {data: 'state_name', name: 'state_name'},
            {data: 'pin_code', name: 'pin_code'},
            {data: 'franchise_cost', name: 'franchise_cost'},
            {data: 'created_at', name: 'created_at'},
            {data: 'price_status', name: 'price_status'},
            {
                data: 'action', 
                name: 'action', 
                orderable: true, 
                searchable: true
            },
        ]
    });
    $('.dt-button').addClass('btn btn-primary btn-sm text-white');
	function filter_options(){
		table.draw();
	}
</script>
<script>
	$(document).on('change','#car_type_id',function(){
		$.ajax({
			url  : '{{@route("admin.ajax-get-ride-price-cars")}}',
			type : 'POST',
			data : { id : $(this).val() },
			success : function(html){
				$('#car_id').html(html);
				selectRefresh();
			}
		});
	});
</script>
@endsection