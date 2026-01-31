<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Driver;
use App\Models\DriverPayout;
use App\Models\FranchisePayout;
use Exception;
use Helper;
use Carbon\Carbon;

class DriverPayoutsController extends Controller
{
    public function index(Request $request){
        $data['title'] = "Driver Payouts";
        return view('admin.driver-payouts.index', $data);
    }

    public function get_driver_payouts(Request $request)
    {
        if ($request->ajax()) {
            $data = DriverPayout::with('driver_details','ride_details')->latest()->get();
            return datatables()->of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->addColumn('driver_name', function($row){
                    $driver_name = 'NA';
                    if(isset($row->driver_details->name) && !is_null($row->driver_details->name)){
                        $driver_name = $row->driver_details->name;
                    }
                    return $driver_name;
                })
                ->addColumn('ride_date', function($row){
                    $ride_date = 'NA';
                    if(isset($row->ride_details->date) && !is_null($row->ride_details->date)){
                        $ride_date = $row->ride_details->date;
                    }
                    return $ride_date;
                })
                ->addColumn('ride_id', function($row){
                    $ride_id = 'NA';
                    if(isset($row->ride_details->ride_uid) && !is_null($row->ride_details->ride_uid)){
                        $ride_id = $row->ride_details->ride_uid;
                    }
                    return $ride_id;
                })
                ->editColumn('payout_status', function($row){ 
                    if($row->payout_status == 1){
                        $status = '<label class="badge badge-warning text-white">Pending</label>';
                    }elseif($row->payout_status == 2){
                        $status = '<label class="badge badge-success text-white">Paid</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">NA</label>';
                    }
                    return $status;
                })
                ->rawColumns(['payout_status'])
                ->make(true);
        }
    }

    public function paid_payouts(Request $request){
        $data['title'] = "Driver Paid Payouts";
        return view('admin.driver-payouts.paid_payouts', $data);
    }

    public function get_driver_paid_payouts(Request $request)
    {
        if ($request->ajax()) {
            $data = DriverPayout::with('driver_details','ride_details')->where('payout_status',2)->latest()->get();
            return datatables()->of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->editColumn('payment_date', function($data){ 
                    if(isset($data->payment_date) && !is_null($data->payment_date)){
                        $formatedDate = $data->payment_date; 
                    }else{
                        $formatedDate = 'NA';
                    }
                    return $formatedDate; 
                })
                ->addIndexColumn()
                ->addColumn('driver_name', function($row){
                    $driver_name = 'NA';
                    if(isset($row->driver_details->name) && !is_null($row->driver_details->name)){
                        $driver_name = $row->driver_details->name;
                    }
                    return $driver_name;
                })
                ->addColumn('ride_id', function($row){
                    $ride_id = 'NA';
                    if(isset($row->ride_details->ride_uid) && !is_null($row->ride_details->ride_uid)){
                        $ride_id = $row->ride_details->ride_uid;
                    }
                    return $ride_id;
                })
                ->editColumn('payout_status', function($row){ 
                    if($row->payout_status == 1){
                        $status = '<label class="badge badge-warning text-white">Pending</label>';
                    }elseif($row->payout_status == 2){
                        $status = '<label class="badge badge-success text-white">Paid</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">NA</label>';
                    }
                    return $status;
                })
                ->rawColumns(['payout_status'])
                ->make(true);
        }
    }   

    public function unpaid_payouts(Request $request){
        if($request->has('driver')){
            $data['driver'] = Driver::find($request->driver);
            $data['unpaid_payouts'] = DriverPayout::where('driver_id',$request->driver)->where('payout_status',1)->get();
        }
        $data['drivers'] = Driver::all();
        $data['title'] = "Unpaid Driver Payouts";
        return view('admin.driver-payouts.unpaid_payouts', $data);
    }   

    public function pay_now(Request $request){
        $request->validate([
            'payment_method' => 'required',
            'payment_reference' => 'required',
            'driver_id' => 'required',
            'payout_ids' => 'required|array',
            'payout_ids.*' => 'exists:driver_payouts,id',
        ]);
        $payout_ids = $request->payout_ids;
        $payouts= DriverPayout::whereIn('id',$payout_ids)->where('driver_id',$request->driver_id)->where('payout_status',1);
        if($payouts->count() == 0){
            return redirect()->back()->with('error', 'No valid unpaid payouts found for the selected driver.');
        }
        $payouts->update(['payout_status' => 2, 'payment_method' =>  $request->payment_method, 'payment_reference' => $request->payment_reference, 'payment_date' => Carbon::now()]);
        return redirect()->back()->with('success', 'Payouts marked as Paid successfully.');
    }
}
