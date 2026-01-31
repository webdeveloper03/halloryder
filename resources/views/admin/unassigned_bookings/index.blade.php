@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Unassigned Bookings</h4>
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
				Unassigned Bookings
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Unassigned Bookings List</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Unassigned Bookings List</h4>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered yajra-datatable w-100">
					        <thead>
					            <tr>
					                <th>No</th>
					                <th>User</th>
					                <th>Booking Date</th>
					                <th>Pick Location</th>
					                <th>Drop Location</th>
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
			url  : "{{ @route('admin.get-unassigned-bookings') }}",
			type : 'POST'
		},
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'user_name', name: 'user_name'},
            {data: 'created_at', name: 'created_at'},
            {data: 'pickup_location', name: 'pickup_location'},
            {data: 'drop_location', name: 'drop_location'},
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