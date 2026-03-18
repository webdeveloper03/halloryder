<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\VendorWallet;
use App\Models\VendorWalletPayment;
use App\Models\WalletTransaction;
use Auth;
use Illuminate\Support\Facades\Validator;
use LoveyCom\CashFree\PaymentGateway\Order as CashFreeOrder;
use Razorpay\Api\Api;
use Exception;
use Helper;
use DB;
use Mail;
use App\Mail\VendorPaymentMail;
use Str;

class WalletController extends Controller
{
    public function index()
    {  
        $data['wallet'] = VendorWallet::where('vendor_id', Auth::guard('vendor')->user()->id)->first();
        $data['wallet_transactions'] = WalletTransaction::where('vendor_id', Auth::guard('vendor')->user()->id)->orderBy('id', 'DESC')->get();
        $data['payment_transactions'] = VendorWalletPayment::where('vendor_id', Auth::guard('vendor')->user()->id)->orderBy('id', 'DESC')->get();
        $data['title'] = "Wallet";
        return view('vendor.wallet.index', $data);
    }

    public function add_wallet_balance(Request $request)
    {
        $rules =  [
            'amount' => 'required',
        ];
        $messages = [
            'amount.required' => 'Please enter the amount',
        ];
        $request->validate($rules,$messages);
        try 
        {
            
            $wallet = VendorWallet::firstOrCreate(['vendor_id' => Auth::guard('vendor')->user()->id]);
            
            $vendor_payment = new VendorWalletPayment();
            $vendor_payment->payment_uuid = Str::uuid();
            $vendor_payment->vendor_id = Auth::guard('vendor')->user()->id;
            $vendor_payment->vendor_wallet_id = $wallet->id;
            $vendor_payment->wallet_amount = $request->amount;
            $vendor_payment->payment_type = 1;
            $vendor_payment->payment_method = 'Cashfree';
            $vendor_payment->save();
            
            $cash_free_order = new CashFreeOrder();
            $od["orderId"] = $vendor_payment->payment_uuid;
            $od["orderAmount"] = $request->amount;
            $od["orderNote"] = $vendor_payment->payment_uuid;
            $od["customerPhone"] = Auth::guard('vendor')->user()->phone_number;
            $od["customerName"] = Auth::guard('vendor')->user()->name;
            $od["customerEmail"] = Auth::guard('vendor')->user()->email;
            $od["returnUrl"] = @route('website.cash-free-vendor-response-page');
            $od["notifyUrl"] = @route('website.cash-free-vendor-response-page');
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
    
    public function cashFreeVendorResponse(Request $request)
    {
        try 
        {
            $transaction = VendorWalletPayment::where('payment_uuid', $request->orderId)->first();
            if(!is_null($transaction)){
                Auth::guard('vendor')->loginUsingId($transaction->vendor_id);
                $user = Vendor::find($transaction->vendor_id);
                if($request->txStatus == 'SUCCESS'){
                    
                    $wallet = VendorWallet::firstOrCreate(['vendor_id' => Auth::guard('vendor')->user()->id]);
                    $wallet->increment('balance', $transaction->wallet_amount);
                    
                    $transaction->payment_status = 1;
                    $transaction->payment_method = "Cashfree";
                    $transaction->reference_id = $request->referenceId;
                    $transaction->payment_details = json_encode($_POST);
                    $transaction->save();
                    
                    $wallet_transaction = new WalletTransaction();
                    $wallet_transaction->vendor_id = Auth::guard('vendor')->user()->id;
                    $wallet_transaction->type = 1;
                    $wallet_transaction->amount = $transaction->wallet_amount;
                    $wallet_transaction->vendor_payment_id = $transaction->id;
                    $wallet_transaction->save();
                    
                    return redirect()->route('vendor.dashboard-page')->with('success','Payment completed!');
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
                    return redirect()->route('vendor.dashboard-page')->with('success','Payment cancelled!');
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
                    return redirect()->route('vendor.dashboard-page')->with('success','Payment Failed!');
                }else{
                    return redirect()->route('vendor.dashboard-page')->with('success','Payment Pending!');
                }
            }
            else{
                return redirect()->route('vendor.index-page')->with('error', 'Payment not found!');
            }
        } catch (Exception $e) {
            return redirect()->route('vendor.index-page')->with('error',$e->getMessage());
        }
    }
    
    public function add_wallet_balance_old(Request $request)
    {
        $rules =  [
            'amount' => 'required',
            'razorpay_payment_id' => 'required',
        ];
        $messages = [
            'amount.required' => 'Please enter the amount',
            'razorpay_payment_id.required' => 'Razorpay payment id is required',
        ];
        $franchise_validator = Validator::make($request->all(),$rules,$messages);
        if ($franchise_validator->fails()) {
            return response()->json([
                'error' => implode(",",$franchise_validator->messages()->all())
            ]);
        }
        try 
        {
            
            $wallet = VendorWallet::firstOrCreate(['vendor_id' => Auth::guard('vendor')->user()->id]);
            
            $vendor_payment = new VendorWalletPayment();
            $vendor_payment->vendor_id = Auth::guard('vendor')->user()->id;
            $vendor_payment->vendor_wallet_id = $wallet->id;
            $vendor_payment->wallet_amount = $request->amount;
            $vendor_payment->payment_type = 1;
            $vendor_payment->payment_method = 'Razorpay';
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $input = $request->all();
            $payment = $api->payment->fetch($input['razorpay_payment_id']);
            if(count($input)  && !empty($input['razorpay_payment_id']))
            {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>($request->amount * 100)));
                $vendor_payment->reference_id = $input['razorpay_payment_id'];
                $vendor_payment->payment_status = 1;
                $wallet->increment('balance', $request->amount);

                $wallet_transaction = new WalletTransaction();
                $wallet_transaction->vendor_id = Auth::guard('vendor')->user()->id;
                $wallet_transaction->type = 1;
                $wallet_transaction->amount = $request->amount;
                $wallet_transaction->vendor_payment_id = 1;
                $wallet_transaction->save();
            }
            else
            {
                $vendor_payment->payment_status = 4;
            }
            $vendor_payment->save();


            $order_data['name'] = Auth::guard('vendor')->user()->name;
            $order_data['payment_details'] = $vendor_payment;
            // Mail::to(Auth::guard('vendor')->user()->email)->send(new VendorPaymentMail($order_data));
            return response()->json(['status'=>"success",'success' =>'Balance added to wallet successfully']);
        } catch (Exception $e) {
           return response()->json(['status'=>"error",'error' => 'Server Error']);
        }
    }

}
