<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use App\Models\Ride;
use App\Models\RideDetail;
use App\Models\Booking;
use App\Models\RideReview;
use App\Models\RidePayment;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use PDF;
use Helper;
use Mail;
use App\Mail\BookingPaymentMail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use LoveyCom\CashFree\PaymentGateway\Order as CashFreeOrder;
use Razorpay\Api\Api;
use DB;
use Exception;

class RideController extends Controller
{
    public function booking_history(Request $request)
    {
        $data['rides'] = Booking::where('user_id',Auth::id())->latest()->paginate(10);
        $data['title'] = 'Booking History';
        return view('user/booking-history/index',$data);
    }

    public function booking_view(Request $request,$booking_id)
    {
        $data['booking'] = Booking::where('id',$booking_id)->where('user_id',Auth::id())->first();
        if(is_null($data['booking'])){
            return redirect()->route('user.booking-history-page')->with('error','Booking not found');
        }
        $data['title'] = 'Booking View';
        $data['booking_id'] = $booking_id;
        return view('user/booking-history/view',$data);
    }

    public function booking_invoice(Request $request,$booking_id)
    {
        $with_arr = [
            'ride_details.payment_details',
            'ride_details.ride_details.driver_details',
            'ride_details.ride_details.car_details',
            'ride_details.ride_details.car_type_details',
        ];
        $booking = Booking::with($with_arr)->where('id',$booking_id)->where('user_id',Auth::id())->first();
        if(is_null($booking)){
            return redirect()->route('user.booking-history-page')->with('error','Booking not found');
        }
        if(is_null($booking['ride_details'])){
            return redirect()->route('user.booking-history-page')->with('error','Ride not assigned');
        }
        $booking = $booking->toArray();
        $whr_pay['ride_id'] = $booking['ride_details']['id'];
        $whr_pay['transaction_type'] = 2;
        $data['extra_charge_payments'] = DB::table('ride_payments')->where($whr_pay)->get();
        $data['booking'] = $booking;
        view()->share('data',$data);
        $ride = null;
        if(isset($booking['ride_details'])){
            $ride = $booking['ride_details'];
        }
        $pdf = PDF::loadView('user.pdfView', $data)->setOptions(['defaultFont' => 'sans-serif']);
        $pdfFileName = '#ride_'.$ride['ride_uid'].'_'.time().'.pdf';
        return $pdf->download($pdfFileName);
    }

    public function booking_review(Request $request)
    {
        $request->validate([
            'rating' => 'required',
            'review' => 'required',
        ],[
            'rating.required' => 'Please select the rating',
            'review.required' => 'Please enter the review',
        ]);

        try 
        {
            $whr['ride_id'] = $request->ride_id;
            $whr['user_id'] = Auth::id();
            $updOrIns['ride_id'] = $request->ride_id;
            $updOrIns['user_id'] = Auth::id();
            $updOrIns['driver_id'] = $request->driver_id;
            $updOrIns['rating'] = $request->rating;
            $updOrIns['review'] = $request->review;
            RideReview::updateOrCreate($whr,$updOrIns);
            return redirect()->route('user.booking-view-page',['booking_id'=>$request->booking_id])->with('success', 'Review updated successfully');
        } catch (Exception $e) {
            return redirect()->route('user.booking-view-page',['booking_id'=>$request->booking_id])->with('error', 'Oops something went wrong');
        }
    }

    public function booking_ajax_review(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required',
            'review' => 'required',
        ],[
            'rating.required' => 'Please select the rating',
            'review.required' => 'Please enter the review',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all()
            ]);
        }

        try 
        {
            $whr['ride_id'] = $request->ride_id;
            $whr['user_id'] = Auth::id();
            $updOrIns['ride_id'] = $request->ride_id;
            $updOrIns['user_id'] = Auth::id();
            $updOrIns['driver_id'] = $request->driver_id;
            $updOrIns['rating'] = $request->rating;
            $updOrIns['review'] = $request->review;
            RideReview::updateOrCreate($whr,$updOrIns);
            return response()->json(['success' => 'Review added successfully.']);
        } catch (Exception $e) {
             return response()->json([
                'error' => [$e->getMessage()]
            ]);
        }
    }

    public function cancelBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ride_id' => 'required',
            'cancel_reason' => 'required',
        ],[
            'ride_id.required' => 'Please select the ride',
            'cancel_reason.required' => 'Please enter the cancel reason',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all()
            ]);
        }

        try 
        {
            $whr['id'] = $request->ride_id;
            $upd['cancel_reason'] = $request->cancel_reason;
            $upd['status'] = 4;
            Ride::where($whr)->update($upd);
            return response()->json(['success' => 'Ride cancelled successfully.']);
        } catch (Exception $e) {
             return response()->json([
                'error' => [$e->getMessage()]
            ]);
        }
    }

    public function rideExtraTimePayment(Request $request)
    {
        $ride_type_validator = Validator::make($request->all(), [
            'ride_id' => 'required',
            'booking_id' => 'required',
            'razorpay_payment_id' => 'required',
            'total_amount' => 'required',
        ],[
            'ride_id.required' => 'Please select the ride',
            'booking_id.required' => 'Please select the booking',
            'razorpay_payment_id.required' => 'Please complete the payment',
            'total_amount.required' => 'Please enter the total amount',
        ]);
        
        if ($ride_type_validator->fails()) {
            return response()->json([
                'error' => $ride_type_validator->errors()->all()
            ]);
        }

        try 
        {
            $whr_ride['id'] = $request->ride_id;
            $ride = Ride::where($whr_ride)->first();

            if(is_null($ride)){
                return response()->json([
                    'error' => 'Ride not found'
                ]);
            }

            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $input = $request->all();
            $payment = $api->payment->fetch($input['razorpay_payment_id']);
            $ride_id = $ride->id;
            $booking_id = $ride->booking_id;
            if(count($input)  && !empty($input['razorpay_payment_id']))
            {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>($request->total_amount * 100)));
                $ride->is_over_km_paid = 1;
                $ride->save();
            
                $ride_payment = new RidePayment();
                $ride_payment->user_id = auth()->user()->id;
                $ride_payment->transaction_type = 2;
                $ride_payment->total_amount = $request->total_amount;
                $ride_payment->ride_id = $ride_id;
                $ride_payment->booking_id = $booking_id;
                $ride_payment->paid_amount = $request->total_amount;
                $ride_payment->reference_id = $input['razorpay_payment_id'];
                $ride_payment->payment_type = 2;
                $ride_payment->payment_method = 'Razorpay';
                $ride_payment->payment_details = json_encode($response,TRUE);
                $ride_payment->payment_status = 1;
                $ride_payment->save();
                $order_data['name'] = Auth::user()->name;
                $order_data['ride'] = Booking::with(['ride_details'])->where('id',$booking_id)->first();
                $order_data['payment_details'] = $ride_payment->toArray();
                $order_data['subject'] = 'Booking Payment';
                $order_data['order_title'] = 'Booking Payment, Completed Successfully';
                // Mail::to(Auth::user()->email)->send(new BookingPaymentMail($order_data));
                return response()->json(['status'=>"success",'success' => 'Ride payment, completed successfully']);
            }
            else
            {
                $ride->is_over_km_paid = 0;
                $ride->save();
                $ride_payment = new RidePayment();
                $ride_payment->user_id = auth()->user()->id;
                $ride_payment->ride_id = $ride_id;
                $ride_payment->booking_id = $booking_id;
                $ride_payment->total_amount = $request->total_amount;
                $ride_payment->paid_amount = $request->total_amount;
                $ride_payment->reference_id = $input['razorpay_payment_id'];
                $ride_payment->payment_type = 2;
                $ride_payment->payment_method = 'Razorpay';
                $ride_payment->payment_status = 4;
                $ride_payment->save();
                return response()->json(['status'=>"success",'success' => 'Ride payment, failed']);
            }
        } catch (Exception $e) {
            return response()->json(['status'=>"error",'error' => 'Server Error']);
        }
    }

    public function bookingPayment(Request $request)
    {
        $ride_type_validator = Validator::make($request->all(), [
            'ride_id' => 'required',
            'payment_id' => 'required',
            'razorpay_payment_id' => 'required',
        ],[
            'ride_id.required' => 'Please select the ride',
            'payment_id.required' => 'Please select the payment',
            'razorpay_payment_id.required' => 'Please complete the payment',
        ]);
        
        if ($ride_type_validator->fails()) {
            return response()->json([
                'error' => $ride_type_validator->errors()->all()
            ]);
        }

        try 
        {
            $whr_ride['id'] = $request->ride_id;
            $ride = Ride::where($whr_ride)->first();

            if(is_null($ride)){
                return response()->json([
                    'error' => 'Ride not found'
                ]);
            }

            $whr_ride_pay['id'] = $request->payment_id;
            $whr_ride_pay['user_id'] = auth()->user()->id;
            $ride_payment = RidePayment::where($whr_ride_pay)->first();

            if(is_null($ride)){
                return response()->json([
                    'error' => 'Payment not found'
                ]);
            }

            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $input = $request->all();
            $payment = $api->payment->fetch($input['razorpay_payment_id']);
            $ride_id = $ride->id;
            $booking_id = $ride->booking_id;
            if(count($input)  && !empty($input['razorpay_payment_id']))
            {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>($request->total_amount * 100)));
                $ride_payment->reference_id = $input['razorpay_payment_id'];
                $ride_payment->payment_type = 2;
                $ride_payment->payment_method = 'Razorpay';
                $ride_payment->payment_details = json_encode($response,TRUE);
                $ride_payment->payment_status = 1;
                $ride_payment->save();
                $order_data['name'] = Auth::user()->name;
                $order_data['ride'] = Booking::with(['ride_details'])->where('id',$booking_id)->first();
                $order_data['payment_details'] = $ride_payment->toArray();
                $order_data['subject'] = 'Booking Payment';
                $order_data['order_title'] = 'Booking Payment, Completed Successfully';
                // Mail::to(Auth::user()->email)->send(new BookingPaymentMail($order_data));
                return response()->json(['status'=>"success",'success' => 'Ride payment, completed successfully']);
            }
            else
            {
                $ride_payment->reference_id = $input['razorpay_payment_id'];
                $ride_payment->payment_type = 2;
                $ride_payment->payment_method = 'Razorpay';
                $ride_payment->payment_status = 4;
                $ride_payment->save();
                return response()->json(['status'=>"success",'success' => 'Ride payment, failed']);
            }
        } catch (Exception $e) {
            return response()->json(['status'=>"error",'error' => 'Server Error']);
        }
    }
    
    public function cashFreePayment(Request $request,$ride_id,$payment_id)
    {
        try 
        {
            $whr_ride['id'] = $request->ride_id;
            $ride = Ride::where($whr_ride)->first();

            if(is_null($ride)){
                return redirect()->back()->with('error','Ride not found');
            }

            $whr_ride_pay['id'] = $request->payment_id;
            $whr_ride_pay['user_id'] = auth()->user()->id;
            $ride_payment = RidePayment::where($whr_ride_pay)->first();

            if(is_null($ride)){
               return redirect()->back()->with('error','Payment not found');
            }
            
            $cash_free_order = new CashFreeOrder();
            $od["orderId"] = $ride_payment->payment_uuid;
            $od["orderAmount"] = $ride_payment->total_amount;
            $od["orderNote"] = $ride_payment->payment_uuid;
            $od["customerPhone"] = Auth::user()->phone_number;
            $od["customerName"] = Auth::user()->name;
            $od["customerEmail"] = Auth::user()->email;
            $od["returnUrl"] = @route('website.cash-free-payment-response-page');
            $od["notifyUrl"] = @route('website.cash-free-payment-response-page');
            $order_create = $cash_free_order->create($od);
            $link = $cash_free_order->getLink($od['orderId']);
            if(property_exists($link,'paymentLink')){
                return redirect($link->paymentLink);    
            }else{
                return redirect()->back()->withInput($request->all())->with('error','Payment gateway error!');
            }
            
        } catch (Exception $e) {
            return redirect()->back()->with('error','something went wrong please try again later.');
        }
    }
    
    public function cashFreePaymentResponse(Request $request)
    {
        try 
        {
            $transaction = RidePayment::where('payment_uuid', $request->orderId)->first();
            if(!is_null($transaction)){
                Auth::loginUsingId($transaction->user_id);
                $user = User::find($transaction->user_id);
                if($request->txStatus == 'SUCCESS'){
                    $transaction->payment_status = 1;
                    $transaction->payment_method = "Cashfree";
                    $transaction->reference_id = $request->referenceId;
                    $transaction->payment_details = json_encode($_POST);
                    $transaction->save();
                    return redirect()->route('user.dashboard-page')->with('success','Payment completed!');
                }elseif($request->txStatus == 'CANCELLED'){
                    // $transaction ->update([
                    //     'payment_status' => 3,
                    //     'payment_method' => "Cashfree",
                    //     'reference_id' => $request->referenceId,
                    //     'payment_details' => json_encode($_POST),
                    // ]);
                    $transaction->payment_status = 3;
                    $transaction->payment_method = "Cashfree";
                    $transaction->reference_id = $request->referenceId;
                    $transaction->payment_details = json_encode($_POST);
                    $transaction->save();
                    return redirect()->route('user.dashboard-page')->with('success','Payment cancelled!');
                }elseif($request->txStatus == 'FAILED'){
                    // $transaction->update([
                    //     'payment_status' => 4,
                    //     'payment_method' => "Cashfree",
                    //     'reference_id' => $request->referenceId,
                    //     'payment_details' => json_encode($_POST),
                    // ]);
                    $transaction->payment_status = 4;
                    $transaction->payment_method = "Cashfree";
                    $transaction->reference_id = $request->referenceId;
                    $transaction->payment_details = json_encode($_POST);
                    $transaction->save();
                    return redirect()->route('user.dashboard-page')->with('success','Payment Failed!');
                }else{
                    return redirect()->route('user.dashboard-page')->with('success','Payment Pending!');
                }
            }
            else{
                return redirect()->route('user.index-page')->with('error', 'Payment not found!');
            }
        } catch (Exception $e) {
            dd($e);
            return redirect()->route('user.index-page')->with('error',$e->getMessage());
        }
    }
}
