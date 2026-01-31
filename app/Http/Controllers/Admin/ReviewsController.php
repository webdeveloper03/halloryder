<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RideReview;
use App\Models\RideDetail;
use App\Models\Ride;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Exception;
use Helper;
use Carbon\Carbon;
use DataTables;
use Auth;

class ReviewsController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Ride Reviews';
        return view('admin/ride-reviews/index',$data);
    }

    public function get_review_rides(Request $request)
    {
        if ($request->ajax()) {
            $data = RideReview::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->addColumn('user_name', function($row){
                    $user_name = 'NA';
                    if(isset($row->user_data->name) && !is_null($row->user_data->name)){
                        $user_name = $row->user_data->name;
                    }
                    return $user_name;
                })
                ->addColumn('driver_name', function($row){
                    $driver_name = 'NA';
                    if(isset($row->driver_data->name) && !is_null($row->driver_data->name)){
                        $driver_name = $row->driver_data->name;
                    }
                    return $driver_name;
                })
                ->addColumn('ride_uid', function($row){
                    $ride_uid = 'NA';
                    if(isset($row->ride_data->ride_uid) && !is_null($row->ride_data->ride_uid)){
                        $ride_uid = $row->ride_data->ride_uid;
                    }
                    return $ride_uid;
                })
                ->editColumn('rating', function($row){ 
                    $rating = 'NA';
                    if(isset($row->rating) && !is_null($row->rating)){
                        $rating = '<div>';
                        for($i=1;$i<=5;$i++){
                            if ($i <= $row->rating){
                                $rating.='<span class="fa fa-star text-warning"></span>';
                            }
                            else{
                                $rating.='<span class="fa fa-star"></span>';
                            }
                        }
                        $rating.='</div>';
                    }
                    return $rating;
                })
                ->addColumn('action', function($row){
                    $view_url = '<a href="'.@route('admin.view-ride-reviews-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Ride Review</a>';
                    return $view_url;
                })
                ->rawColumns(['action','rating'])
                ->make(true);
        }
    }

    public function view(Request $request,$id)
    {
        $data['ride_review'] = RideReview::where('id',$id)->first();
        if(is_null($data['ride_review'])){
            return redirect()->route('admin.index-page')->with('error','Review not found');
        }
        $data['ride'] = Ride::where('id',$data['ride_review']->ride_id)->first();
        if(is_null($data['ride'])){
            return redirect()->route('admin.index-page')->with('error','Ride not found');
        }
        $ride_whr['ride_id'] = $data['ride_review']->ride_id;
        $data['ride_details'] = RideDetail::where($ride_whr)->get();
        $data['title'] = 'View Completed Ride';
        return view('admin/ride-reviews/view',$data);
    }
}
