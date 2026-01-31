<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Str;
use App\Models\DriverPayout;
use Exception;
use Helper;
use Carbon\Carbon;
use DataTables;

class PayoutsController extends Controller
{
    public function index()
    {
        $driver_payouts = DriverPayout::where('driver_id',auth()->guard('driver')->user()->id)->get();
        $total_payouts = [];
        $paid_payouts = [];
        $pending_payouts = [];
        foreach($driver_payouts as $driver_payout){
            $total_payouts[$driver_payout->payout_amount] = $driver_payout->payout_amount;
            if($driver_payout->payout_status == 1){
                $pending_payouts[$driver_payout->payout_amount] = $driver_payout->payout_amount;
            }elseif($driver_payout->payout_status == 2){
                $paid_payouts[$driver_payout->payout_amount] = $driver_payout->payout_amount;
            }
        }
        $data['paid_payouts'] = array_sum($paid_payouts);
        $data['pending_payouts'] = array_sum($pending_payouts);
        $data['total_payouts'] = $total_payouts;
        $data['title'] = "Payouts";
        return view('driver.payouts.index', $data);
    }   

    public function get_driver_payouts(Request $request)
    {
        if ($request->ajax()) {
            $data = DriverPayout::where('driver_id', '=', auth()->guard('driver')->user()->id)->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->addColumn('ride_date', function($row){
                    $ride_date = 'NA';
                    if(isset($row->ride_details->date) && !is_null($row->ride_details->date)){
                        $ride_date = $row->ride_details->date;
                    }
                    return $ride_date;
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
                ->addColumn('booking_id', function($row){
                    $view_url = '<a href="'.@route('driver.view-active-rides-page',['id' => $row->ride_details->id]).'" >'.$row->ride_details->ride_uid.'</a>';
                    return $view_url;
                })
                ->addColumn('payout_amount', function($row){
                    $payout_amount = 'NA';
                    if(isset($row->payout_amount) && !is_null($row->payout_amount)){
                        $payout_amount = $row->payout_amount;
                    }
                    return $payout_amount;
                })
                ->rawColumns(['action','booking_id','payout_status'])
                ->make(true);
        }
    }
}
