@extends('layouts.admin.app')
@section('content')
<div class="page-inner">
	<div class="page-header">
		<h4 class="page-title">Unpaid Franchise Payouts</h4>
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
				<a href="{{  @route('admin.driver-payouts-index-page') }}">Franchise Payouts</a>
			</li>
			<li class="separator">
				<i class="flaticon-right-arrow"></i>
			</li>
			<li class="nav-item">
				<a href="#">Unpaid Franchise Payouts</a>
			</li>
		</ul>
	</div>
	<div class="row">
		<div class="col-md-12">
            @include('layouts.admin.includes.validation_errors')
			<div class="card">
				<div class="card-header">
					<div class="d-flex">
						<h4 class="card-title w-100">Franchise</h4>
					</div>
				</div>
				<div class="card-body">
					<form>
                        <div class="row justify-content-center">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="driver">Franchise</label>
                                    <select class="form-control selectbox" id="franchise" name="franchise">
                                        <option value="">Select</option>
                                        @foreach($franchises as $franchise1)
                                            <option value="{{ $franchise1->id }}" @if(Request::get('franchise') == $franchise1->id) selected @endif>{{ $franchise1->name }}</option> 
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-primary mt-4" id="fetch_driver_details">Fetch Franchise Details</button>
                            </div>
                        </div>
                    </form>
				</div>
			</div>
		</div>
        @if(isset($franchise) && !is_null($franchise))
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex">
                            <h4 class="card-title w-100">Franchise Details</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered w-100">
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $franchise->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $franchise->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $franchise->phone_number }}</td>
                                </tr>
                                <tr>
                                    <th>Total Unpaid Payouts</th>
                                    <td>{{ count($unpaid_payouts) ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <th>Total Unpaid Payout Amount</th>
                                    <td>{{ array_sum(array_column($unpaid_payouts->toArray(), 'payout_amount')) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex">
                            <h4 class="card-title w-100">Franchise Account Details</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered w-100">
                                <tr>
                                    <th>Account Holder Name</th>
                                    <td>{{ $franchise->account_name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Account Number</th>
                                    <td>{{ $franchise->account_number ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>IFSC Code</th>
                                    <td>{{ $franchise->account_ifsc ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Name</th>
                                    <td>{{ $franchise->account_bank ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Bank Branch</th>
                                    <td>{{ $franchise->account_branch ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Account UPI ID</th>
                                    <td>{{ $franchise->account_upi ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Aaadhaar</th>
                                    <td>{{ $franchise->aadhar_number ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Pan Number</th>
                                    <td>{{ $franchise->pan_card ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if(isset($unpaid_payouts) && !is_null($unpaid_payouts))
            <div class="col-md-12">
                <form id="ecomm-form" action="{{ @route('admin.franchise-payouts-pay-now') }}" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="franchise_id" value="{{ $franchise->id }}">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex">
                                <h4 class="card-title w-100">Unpaid Franchise Payouts</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered yajra-datatable w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Payout Amount</th>
                                            <th>Booking ID</th>
                                            <th>Booking Date</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($unpaid_payouts) && count($unpaid_payouts) > 0)
                                            @foreach($unpaid_payouts as $key => $payout)
                                                <tr>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="checkbox" name="payout_ids[]" class="form-control" required data-msg-required="Please select the payout" class="payouts" value="{{ $payout->id }}">
                                                        </div>
                                                    </td>
                                                    <td>{{ ($payout->payout_amount) }}</td>
                                                    <td>{{ $payout->ride_details->ride_uid }}</td>
                                                    <td>{{ date('d M, Y', strtotime($payout->ride_details->date)) }}</td>
                                                    <td>{{ date('d M, Y h:i A', strtotime($payout->created_at)) }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No unpaid payouts found.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="payment_method" id="payment_method" class="form-control" placeholder="Enter Payment Method" required data-msg-required="Please enter the payment method"/>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="payment_reference" id="payment_reference" class="form-control" placeholder="Enter Payment Reference" required data-msg-required="Please enter the payment reference"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            @csrf
                            <button type="submit" class="btn btn-primary" id="ecomm-btn">Pay Now</button>
                        </div>
                    </div>
                </form>
            </div>
        @endif
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
   $('#ecomm-form').validate({
      errorElement: 'span',
      errorPlacement: function (error, element) {
         error.addClass('invalid-feedback');
         element.closest('.form-group').append(error);
      },
      highlight: function (element, errorClass, validClass) {
         $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
         $(element).removeClass('is-invalid');
      },
      submitHandler: function (form) {
         _form_data('ecomm-form', 'ecomm-btn');
         form.submit();
      }
   });
</script>
@endsection