<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Str;
use App\Models\FranchisePayout;
use Exception;
use Helper;
use Carbon\Carbon;
use DataTables;

class PayoutsController extends Controller
{
    public function index()
    {
        $franchise_payouts = FranchisePayout::where('franchise_id',auth()->guard('franchise')->user()->id)->get();
        $total_payouts = [];
        $paid_payouts = [];
        $pending_payouts = [];
        foreach($franchise_payouts as $franchise_payout){
            $total_payouts[$franchise_payout->payout_amount] = $franchise_payout->payout_amount;
            if($franchise_payout->payout_status == 1){
                $pending_payouts[$franchise_payout->payout_amount] = $franchise_payout->payout_amount;
            }elseif($franchise_payout->payout_status == 2){
                $paid_payouts[$franchise_payout->payout_amount] = $franchise_payout->payout_amount;
            }
        }
        $data['paid_payouts'] = array_sum($paid_payouts);
        $data['pending_payouts'] = array_sum($pending_payouts);
        $data['total_payouts'] = $total_payouts;
        $data['title'] = "Payouts";
        return view('franchise.payouts.index', $data);
    }   

    public function get_franchise_payouts(Request $request)
    {
        if ($request->ajax()) {
            $data = FranchisePayout::where('franchise_id', '=', auth()->guard('franchise')->user()->id)->latest()->get();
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
                    $view_url = '<a href="'.@route('franchise.view-bookings-page',['id' => $row->ride_details->id]).'" >'.$row->ride_details->ride_uid.'</a>';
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
