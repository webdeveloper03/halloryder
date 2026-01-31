<form action="{{@route('driver.active-rides-update-payment-page',['id'=>$payment->id])}}" method="POST">
    @csrf
    <div class="form-group">
        <label class="control-label">Payment Status</label>
        <select class="form-control selectbox" id="payment_status" name="payment_status">
            <option value="">Select</option>
            <option value="1" @if($payment->payment_status == 1) selected @endif>Success</option>
            <option value="2" @if($payment->payment_status == 2) selected @endif>Pending</option>
            <option value="3" @if($payment->payment_status == 3) selected @endif>Cancelled</option>
            <option value="4" @if($payment->payment_status == 4) selected @endif>Failed</option>
        </select>
    </div>
    <div class="form-group d-none payment_mode">
        <label class="control-label">Payment Status</label>
        <select class="form-control selectbox" id="payment_mode" name="payment_mode">
            <option value="">Select</option>
            <option value="1">Online Payment</option>
            <option value="2">Cash</option>
        </select>
    </div>
    <div class="form-group online_payment_mode d-none">
        <label class="control-label">Payment Method</label>
        <input type="text" class="form-control" placeholder="Payment Method" id="payment_method" name="payment_method" />
    </div>
    <div class="form-group online_payment_mode d-none">
        <label class="control-label">Reference Id</label>
        <input type="text" class="form-control" placeholder="Reference Id" id="reference_id" name="reference_id" />
    </div>
    <div class="form-group">
        <div class="text-center">
            <button class="btn btn-success">Submit</button>
        </div>
    </div>
</form>