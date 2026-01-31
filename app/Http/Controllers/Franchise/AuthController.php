<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Franchise;
use App\Models\FranchisePrice;
use App\Models\FranchisePayment;
use App\Models\CityMaster;
use App\Models\StateMaster;
use App\Models\City;
use App\Models\State;
use App\Models\CityPinCode;
use App\Mail\PasswordResetMail;
use App\Mail\FranchiseCreationMail;
use App\Mail\FranchisePaymentMail;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;
use Mail;
use Str;
use DB;
use Auth;
use Exception;
use Helper;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Login';
        return view('franchise/auth/login', $data);
    }

    public function checkLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::guard('franchise')->attempt(['email' => $request->email, 'password' => $request->password])){
            if(Auth::guard('franchise')->user()->franchise_status == 1){
                return redirect()->route('franchise.dashboard-page')->with('success', 'Welcome Back '.Auth::guard('franchise')->user()->name.' !');
            }else{
                Auth::guard('franchise')->logout();
                return redirect()->route('franchise.login-page')->with('error', "Your account is disabled, Admin will approve shortly");
            }
        }else{
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Invalid email or password',
                ]);
        }
    }

    public function signUp(Request $request)
    {
        $data['state_master_lists'] = StateMaster::where('state_status',1)->where('country_code','IN')->get();
        $data['state_lists'] = State::where('state_status',1)->get();
        $data['title'] = 'Sign Up Page';
        return view('franchise/auth/signUp',$data);
    }

    public function register(Request $request)
    {
        $rules =  [
            'name' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'fr_state_id' => 'required',
            'fr_city_id' => 'required',
            'city_pin_id' => 'required',
            'postal' => 'required',
            'phone_number' => [
                'required',
                'digits:10',
                'numeric',
                Rule::unique('franchises')
                ->where(function($query) use($request){
                    $query->where('phone_number', $request->phone_number);
                }),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('franchises')
                ->where(function($query) use($request){
                    $query->where('email', $request->email);
                }),
            ],
            'password' => 'required|confirmed',
            'password_confirmation' => 'required',
            'address' => 'required',
            'pan_card' => 'required',
            'aadhar_number' => 'required',
        ];
        $messages = [
            'name.required' => 'Please enter the first name',
            'phone_number.required' => 'Please enter the phone number',
            'phone_number.unique' => 'This phone number already exists',
            'last_name.required' => 'Please enter the last name',
            'email.required' => 'Please enter the email address',
            'email.unique' => 'This email already exists',
            'password.required' => 'Please enter the password',
            'password.confirmed' =>'Password not matched with confirm password',
            'address.required' => 'Please enter the address',
            'pan_card.required' => 'Please enter the pan number',
            'aadhar_number.required' => 'Please enter the aadhar number',
            'state_id.required' => 'Please select the state',
            'city_id.required' => 'Please select the city',
            'postal.required' => 'Please enter the postal',
            'city_pin_id.required' => 'Please select the pin code',
            'fr_state_id.required' => 'Please select the franchise state',
            'fr_city_id.required' => 'Please select the franchise city',
        ];
        $franchise_validator = Validator::make($request->all(),$rules,$messages);
        if ($franchise_validator->fails()) {
            return response()->json([
                'error' => implode(",",$franchise_validator->messages()->all())
            ]);
        }
        try 
        {
            $ins_user['name'] = $request->name;
            $ins_user['email'] = $request->email;
            $ins_user['phone_number'] = $request->phone_number;
            $ins_user['address'] = $request->address;
            $ins_user['postal'] = $request->postal;
            $ins_user['pan_card'] = $request->pan_card;
            $ins_user['aadhar_number'] = $request->aadhar_number;
            $ins_user['state'] = $request->state_id;
            $ins_user['city'] = $request->city_id;
            $ins_user['fr_state_id'] = $request->fr_state_id;
            $ins_user['fr_city_id'] = $request->fr_city_id;
            $ins_user['city_pin_id'] = $request->city_pin_id;
            $ins_user['password'] = Hash::make($request->password);
            if($request->hasFile('aadhaar_document')){
                $ins_user['aadhaar_document'] = Helper::uploadImage($request,'aadhaar_document');
            }
            if($request->hasFile('pan_document')){
                $ins_user['pan_document'] = Helper::uploadImage($request,'pan_document');
            }
            $ins_user['franchise_status'] = 0;
            $ins_user['created_by'] = 1;
            $ins_user['updated_by'] = 1;
            $franchise = Franchise::create($ins_user);
            
            $data['name'] = $request->name;
            // Mail::to($request->email)->send(new FranchiseCreationMail($data));
            
            $franchise_payment = new FranchisePayment();
            $franchise_payment->franchise_id = $franchise->id;
            $franchise_payment->price_id = $request->price_id;
            $franchise_payment->total_amount = $request->total_amount;
            $franchise_payment->paid_amount = $request->total_amount;
            $franchise_payment->payment_type = 2;
            $franchise_payment->payment_method = 'Razorpay';
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $input = $request->all();
            $payment = $api->payment->fetch($input['razorpay_payment_id']);
            if(count($input)  && !empty($input['razorpay_payment_id']))
            {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>($request->total_amount * 100)));
                $franchise_payment->reference_id = $input['razorpay_payment_id'];
                $franchise_payment->payment_status = 1;
            }
            else
            {
                $franchise_payment->payment_status = 4;
            }
            $franchise_payment->save();
            $order_data['name'] = $franchise->name;
            $order_data['payment_details'] = $franchise_payment;
            // Mail::to($franchise->email)->send(new FranchisePaymentMail($order_data));
            return response()->json(['status'=>"success",'success' =>'Account created successfully, Admin will approve shortly']);
        } catch (Exception $e) {
           return response()->json(['status'=>"error",'error' => 'Server Error']);
        }
    }

    public function forgotPasswordEmail(Request $request)
    {
        $data['title'] = 'Forgot Password';
        return view('franchise.auth.forgot-password-email', $data);
    }

    public function forgotPasswordEmailCheck(Request $request)
    {
        $request->validate([
            'email' => 'required',
        ]);
        $findUser = Franchise::where('email', $request->email);
        if($findUser->count() > 0)
        {
            try 
            {
                $token = Str::uuid();
                $ins_token['email'] = $request->email;
                $ins_token['token'] = $token;
                DB::table('franchise_password_resets')->insert($ins_token);
                $data['name'] = $findUser->first()->name;
                $data['link'] = @route('franchise.forgot-password-page',['token' => $token]);
                // Mail::to($findUser->first()->email)->send(new PasswordResetMail($data));
                return redirect()->route('franchise.forgot-password-email-page')->with('success', "Password reset link sent successfully");
            } catch (Exception $e) {
                return redirect()->route('franchise.forgot-password-email-page')->with('error', "Oops something went wrong");
            }
        }
        else
        {
            return redirect()->route('franchise.login-page')->with('error', 'User not found please register your account');
        }
    }

    public function forgotPassword(Request $request, $token)
    {
        $token = DB::table('franchise_password_resets')->where('token', $token);
        if($token->count() == 0){
            return redirect()->route('franchise.forgot-password-email-page')->with('error', "Invalid token");
        }
        $findUser = Franchise::where('email',$token->first()->email)->first();
        if(is_null($findUser)){
            return redirect()->route('franchise.forgot-password-email-page')->with('error', "Franchise not found");
        }
        $data['title'] = 'Forgot Password';
        $data['user'] = $findUser->first();
        return view('franchise.auth.forgot-password', $data);
    }

    public function updateForgotPassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required',
            'confirm_password' => 'required',
        ]);
        $findUser = Franchise::where('email', $request->email);
        if($findUser->count() > 0)
        {
            try 
            {
                $findUser->update(['password'=>Hash::make($request->confirm_password)]);
                return redirect()->route('franchise.login-page')->with('success', "Password updated successfully");
            } catch (Exception $e) {
                return redirect()->route('franchise.forgot-password-page',['token' => base64_encode($findUser->first()->id)])->with('error', "Oops something went wrong");
            }
        }else{
            return redirect()->route('franchise.login-page')->with('error', 'User not found please register your account');
        }
    }

    public function getCityList(Request $request)
    {
        $whr_city['state_id'] = $request->state_id;
        $whr_city['city_status'] = 'active';
        $cities = CityMaster::where($whr_city)->get();
        $options = '<option value="">Select City</option>';
        if($cities->count() > 0){
            foreach($cities as $city){
                $options.= '<option data-city_name="'.$city->city_name.'" value="'.$city->id.'">'.$city->city_name.'</option>';
            }
        }
        return $options;
    }

    public function getFranchiseCity(Request $request)
    {
        $whr_city['state_id'] = $request->state_id;
        $whr_city['city_status'] = 1;
        $cities = City::where($whr_city)->get();
        $options = '<option value="">Select City</option>';
        if($cities->count() > 0){
            foreach($cities as $city){
                $options.= '<option data-city_name="'.$city->city_name.'" value="'.$city->id.'">'.$city->city_name.'</option>';
            }
        }
        return $options;
    }

    public function getPinCode(Request $request)
    {
        $pin_code_ids = [];
        foreach(Franchise::get() as $franchise){
            $pin_code_ids[$franchise->city_pin_id] = $franchise->city_pin_id;
        }
        $whr_city['city_id'] = $request->city_id;
        $whr_city['pin_code_status'] = 1;
        $city_pin_codes = CityPinCode::where($whr_city)->whereNotIn('id',$pin_code_ids)->get();
        $options = '<option value="">Select Pin Code</option>';
        if($city_pin_codes->count() > 0){
            foreach($city_pin_codes as $city_pin_code){
                $options.= '<option data-pin_code="'.$city_pin_code->pin_code.'" value="'.$city_pin_code->id.'">'.$city_pin_code->pin_code.'</option>';
            }
        }
        return $options;
    }

    public function getFranchisePrice(Request $request)
    {
        $whr_price['state_id'] = $request->state_id;
        $whr_price['city_id'] = $request->city_id;
        $whr_price['pin_code_id'] = $request->city_pin_id;
        $whr_price['price_status'] = 1;
        $franchise_price = FranchisePrice::where($whr_price)->first();
        if(isset($franchise_price) && !is_null($franchise_price)){
            $success_resp['price_id'] = $franchise_price->id;
            $success_resp['franchise_cost'] = $franchise_price->franchise_cost;
            $success_resp['franchise_available'] = true;
        }else{
            $success_resp['price_id'] = NULL;
            $success_resp['franchise_cost'] = NULL;
            $success_resp['franchise_available'] = false;
        }
        return response()->json($success_resp);
    }
}