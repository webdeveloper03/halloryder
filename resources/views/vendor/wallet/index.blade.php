@extends('layouts.vendor.app')
@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Wallet</h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="{{ @route('vendor.dashboard-page') }}">
                    <i class="flaticon-home"></i>
                </a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                Wallet
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">Wallet</a>
            </li>
        </ul>
    </div>
    <div class="row justify-content-center">
		<div class="col-sm-6 col-md-3">
			<div class="card card-stats card-round">
				<div class="card-body ">
					<div class="row align-items-center">
						<div class="col-icon">
							<div class="icon-big text-center icon-success bubble-shadow-small">
								<i class="fas fa-wallet"></i>
							</div>
						</div>
						<div class="col col-stats ml-3 ml-sm-0">
							<div class="numbers">
								<p class="card-category">Wallet Balance</p>
								@if(isset($wallet) && !is_null($wallet))
									<h4 class="card-title">{{$wallet->balance}}</h4>
								@else
									<h4 class="card-title">0</h4>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h4 class="card-title w-100">Wallet Transactions</h4>
                        <a href="javascript:void(0);" class="btn btn-primary btn-sm add_wallet">Add Balance&nbsp;<i class="fas fa-wallet"></i></a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered yajra-datatable w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Created Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($wallet_transactions) && count($wallet_transactions) > 0)
                                    @foreach($wallet_transactions as $key => $wallet_transaction)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $wallet_transaction->amount }}</td>
                                            <td>
                                                @if($wallet_transaction->type == 'credit')
                                                    Credit
                                                @elseif($wallet_transaction->type == 'debit')
                                                    Debit
                                                @endif
                                            </td>
                                            <td>{{ date('d M Y', strtotime($wallet_transaction->created_at)) }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h4 class="card-title w-100">Payment Transactions</h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered yajra-datatable w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Reference ID</th>
                                    <th>Payment Status</th>
                                    <th>Created Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($payment_transactions) && count($payment_transactions) > 0)
                                    @foreach($payment_transactions as $key => $payment_transaction)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ number_format($payment_transaction->wallet_amount,2) }}</td>
                                            <td>
                                                {{$payment_transaction->payment_method}}
                                            </td>
                                            <td>
                                                {{$payment_transaction->reference_id ?? '-'}}
                                            </td>
                                            <td>
                                                @if($payment_transaction->payment_status == 1)
                                                    <span class="badge badge-success">Success</span>
                                                @elseif($payment_transaction->payment_status == 2)
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($payment_transaction->payment_status == 3)
                                                    <span class="badge badge-danger">Cancelled</span>
                                                @elseif($payment_transaction->payment_status ==4)
                                                    <span class="badge badge-danger">Failed</span>
                                                @endif
                                            </td>
                                            <td>{{ date('d M Y', strtotime($payment_transaction->created_at)) }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="wallet_modal">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add Balance To Wallet</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body slap_modal">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ @route("vendor.add-wallet-balance-page") }}" method="POST" id="wallet_form">
                                @csrf
                                <div class="form-group">
                                    <label for="amount">Wallet Amount <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="amount" name="amount" data-msg-required="Please enter the wallet amount" placeholder="Enter Wallet Amount" required>
                                </div>
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-primary submit_btn">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
<script src="{{ URL::asset('sweetalert2.js') }}"></script>
<script type="text/javascript">
    $('.yajra-datatable').DataTable();
</script>
<script>
	$(document).on('click','.add_wallet',function(){
		$('#wallet_modal').modal({
            backdrop:'static',
            keyboard: false,
            show :true,
        });
	});
</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var RAZORPAY_KEY = "{{ env('RAZORPAY_KEY') }}";
</script>
<script>
    $('#wallet_form').validate({
        errorElement: 'span',
        errorClass : 'text-danger',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            // $form = form;
            // make_payment();
            $('.submit_btn').text('Loading...');
            $('.submit_btn').attr('disabled',true);
            form.submit();
        }
    });
</script>
<script>
    // function make_payment() {
    //     $('#wallet_modal').modal('hide');
    //     Swal.fire({
    //         title: 'Please Wait!',
    //         html: 'Processing...',
    //         allowOutsideClick: false,
    //         showCancelButton: false,
    //         showConfirmButton: false,
    //         onBeforeOpen: () => {
    //             Swal.showLoading()
    //         },
    //     });

    //     var amount = $('#amount').val();
    //     var sub_tot_amount = $('#amount').val();
    //     var total_amount = amount * 100;
    //     var name = '{{Auth::guard("vendor")->user()->name}}';
    //     var email = '{{Auth::guard("vendor")->user()->email}}';
    //     var $_phone_number = '{{Auth::guard("vendor")->user()->phone_number}}';
    //     var logo = null;
    //     var options = {
    //         "key": RAZORPAY_KEY,
    //         "amount": total_amount,
    //         "currency": "INR",
    //         "name": name,
    //         "description": "Payment " + $("meta[name='site_name']").attr("content"),
    //         "image": logo,
    //         "order_id": "",
    //         "modal": {
    //             "ondismiss": function(){
    //                 window.location.reload();
    //             }
    //         },
    //         "handler": function(response) {
    //             $("#razorpay_payment_id").val(response.razorpay_payment_id);
    //             $.ajax({
    //                 type: 'POST',
    //                 url  : '{{ @route("vendor.add-wallet-balance-page") }}',
    //                 data: $('#wallet_form').serialize(),
    //                 success: function(data) {
    //                     // console.log(data);
    //                     if(data.status === 'success'){
    //                         Swal.fire({
    //                             title: "Success",
    //                             text: data.success,
    //                             icon: "success"
    //                         });
    //                         setTimeout(function() {
    //                             swal.close();
    //                             window.location.reload();
    //                         }, 3000);
    //                     }else{
    //                         Swal.fire({
    //                             title: "Sorry",
    //                             text: data.error,
    //                             icon: "error"
    //                         });
    //                         setTimeout(function() {
    //                             swal.close();
    //                             window.location.reload();
    //                         }, 3000);
    //                     }
    //                 },
    //                 statusCode: {
    //                     500: function() {
    //                         Swal.fire({
    //                             title: "Sorry",
    //                             text: "SERVER ERROR",
    //                             icon: "error"
    //                         });
    //                         setTimeout(function() {
    //                             swal.close();
    //                             window.location.reload();
    //                         }, 3000);
    //                     } 
    //                 }
    //             });
    //         },
    //         "prefill": {
    //             "name": name,
    //             "email": email,
    //         },
    //         "theme": {
    //             "color": "#F37254"
    //         }
    //     };
    //     var rzp1 = new Razorpay(options);
    //     rzp1.open();
    // }
</script>
@endsection
