<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;
use App\Models\CarType;
use App\Models\Car;
use App\Models\RidePrice;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Helper;

class RidePriceController extends Controller
{
    public function index(Request $request)
    {
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'Pricing List';
        return view('admin/ride-prices/index',$data);
    }

    public function get_ride_prices(Request $request)
    {
        if ($request->ajax()) {
            $whr = [];
            if(!is_null($request->time_slot)){
                $whr['time_slot'] = $request->time_slot;
            }
            if(!is_null($request->car_type_id)){
                $whr['car_type_id'] = $request->car_type_id;
            }
            $data = RidePrice::where($whr)->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('price_status', function($row){ 
                    if($row->price_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                ->editColumn('time_slot', function($row){ 
                    $time_slot = 'NA';
                    if($row->time_slot == 1){
                        $time_slot = '<label class="badge badge-success text-white">Morning</label>';
                    }elseif($row->time_slot == 2){
                        $time_slot = '<label class="badge badge-info text-white">Afternoon</label>';
                    }elseif($row->time_slot == 3){
                        $time_slot = '<label class="badge badge-info text-white">Evening</label>';
                    }elseif($row->time_slot == 4){
                        $time_slot = '<label class="badge badge-primary text-white">Night</label>';
                    }
                    return $time_slot;
                })
                ->editColumn('cost_per_minute', function($row){
                    $return = 'NA';
                    if(isset($row->cost_per_minute) && !is_null($row->cost_per_minute)){
                        $return = $row->cost_per_minute;
                    }
                    return $return;
                })
                ->addColumn('car_type_name', function($row){
                    $return = 'NA';
                    if(isset($row->car_type_data->type_name) && !is_null($row->car_type_data->type_name)){
                        $return = $row->car_type_data->type_name;
                    }
                    return $return;
                })
                ->editColumn('strike_price', function($row){
                    $return = 'NA';
                    if(isset($row->strike_price) && !is_null($row->strike_price)){
                        $return = $row->strike_price;
                    }
                    return $return;
                })
                ->editColumn('sale_price', function($row){
                    $return = 'NA';
                    if(isset($row->sale_price) && !is_null($row->sale_price)){
                        $return = $row->sale_price;
                    }
                    return $return;
                })
                ->editColumn('driver_commission', function($row){
                    $return = 'NA';
                    if(isset($row->driver_commission) && !is_null($row->driver_commission)){
                        $return = $row->driver_commission;
                    }
                    return $return;
                })
                ->editColumn('franchise_commission', function($row){
                    $return = 'NA';
                    if(isset($row->franchise_commission) && !is_null($row->franchise_commission)){
                        $return = $row->franchise_commission;
                    }
                    return $return;
                })
                ->addColumn('action', function($row){
                    if($row->price_status == 1){
                        $status = 0;
                        $class = 'btn-danger';
                        $icon = 'fa fa-times';
                        $title = 'Click to disable';
                        $text = 'Disable';
                    }else{
                        $status = 1;
                        $class = 'btn-success';
                        $icon = 'fa fa-check';
                        $title = 'Click to enable';
                        $text = 'Enable';
                    }
                    $edit_url = '<a href="'.@route('admin.edit-ride-prices-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.delete-ride-prices-page',['id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.ride-prices-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','price_status','ride_type','time_slot'])
                ->make(true);
        }
    }

    public function create(Request $request)
    {
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'Create Pricing';
        return view('admin/ride-prices/create',$data);
    }

    public function store(Request $request)
    {
        $rules = [
            'car_type_id' => 'required',
            'cost_per_minute' => 'required|numeric',
            'time_slot' => [
                'required',
                Rule::unique('ride_prices')
                ->where(function($query) use($request){
                    $query->where('time_slot', $request->time_slot);
                    $query->where('car_type_id', $request->car_type_id);
                }),
            ],
            'sale_price' => 'required|numeric',
            'driver_commission' => 'required|numeric',
            'franchise_commission' => 'required|numeric',
        ];
        $messages = [
            'car_type_id.required' => 'Please select the car type',
            'time_slot.required' => 'Please select the time slot',
            'time_slot.unique' => 'This price is already exists',
            'strike_price.required' => 'Please enter the strike price',
            'strike_price.numeric' => 'Please enter a valid strike price',
            'sale_price.required' => 'Please enter the sale price',
            'sale_price.numeric' => 'Please enter a valid sale price',
            'distance.required' => 'Please enter the distance',
            'distance.numeric' => 'Please enter a valid distance',
            'cost_per_minute.required' => 'Please enter the cost per minute',
            'cost_per_minute.numeric' => 'Please enter a valid cost per minute',
            'driver_commission.required' => 'Please enter the driver commission',
            'driver_commission.numeric' => 'Please enter a valid driver commission',
            'franchise_commission.required' => 'Please enter the franchise commission',
            'franchise_commission.numeric' => 'Please enter a valid franchise commission',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_ride['car_type_id'] = $request->car_type_id;
            $ins_ride['time_slot'] = $request->time_slot;
            $ins_ride['cost_per_minute'] = $request->cost_per_minute;
            $ins_ride['strike_price'] = 0;
            $ins_ride['sale_price'] = $request->sale_price;
            $ins_ride['franchise_commission'] = $request->franchise_commission;
            $ins_ride['driver_commission'] = $request->driver_commission;
            $ins_ride['price_status'] = 1;
            $ins_ride['created_by'] = auth()->guard('admin')->user()->id;
            $ins_ride['updated_by'] = auth()->guard('admin')->user()->id;
            RidePrice::create($ins_ride);
            return redirect()->route('admin.ride-prices-index-page')->with('success','Ride price added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit(Request $request,$id)
    {
        $data['ride_price'] = RidePrice::find($id);
        if(is_null($data['ride_price'])){
            return redirect()->route('admin.ride-prices-index-page')->with('error','Ride not found');
        }
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'Edit Pricing';
        return view('admin/ride-prices/edit',$data);
    }

    public function update(Request $request,$id)
    {
        $rules = [
            'car_type_id' => 'required',
            'cost_per_minute' => 'required|numeric',
            'time_slot' => [
                'required',
                Rule::unique('ride_prices')
                ->where(function($query) use($request,$id){
                    $query->where('id','!=',$id);
                    $query->where('time_slot', $request->time_slot);
                    $query->where('car_type_id', $request->car_type_id);
                }),
            ],
            'sale_price' => 'required|numeric',
            'driver_commission' => 'required|numeric',
            'franchise_commission' => 'required|numeric',
        ];
        $messages = [
            'car_type_id.required' => 'Please select the car type',
            'time_slot.required' => 'Please select the time slot',
            'time_slot.unique' => 'This price is already exists',
            'strike_price.required' => 'Please enter the strike price',
            'strike_price.numeric' => 'Please enter a valid strike price',
            'sale_price.required' => 'Please enter the sale price',
            'sale_price.numeric' => 'Please enter a valid sale price',
            'cost_per_minute.required' => 'Please enter the cost per minute',
            'cost_per_minute.numeric' => 'Please enter a valid cost per minute',
            'driver_commission.required' => 'Please enter the driver commission',
            'driver_commission.numeric' => 'Please enter a valid driver commission',
            'franchise_commission.required' => 'Please enter the franchise commission',
            'franchise_commission.numeric' => 'Please enter a valid franchise commission',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_ride['car_type_id'] = $request->car_type_id;
            $upd_ride['time_slot'] = $request->time_slot;
            $upd_ride['cost_per_minute'] = $request->cost_per_minute;
            $upd_ride['driver_commission'] = $request->driver_commission;
            $upd_ride['franchise_commission'] = $request->franchise_commission;
            $upd_ride['strike_price'] = 0;
            $upd_ride['sale_price'] = $request->sale_price;
            $upd_ride['updated_by'] = auth()->guard('admin')->user()->id;
            RidePrice::where('id',$id)->update($upd_ride);
            return redirect()->route('admin.ride-prices-index-page')->with('success','Ride price updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function get_ride_cars(Request $request)
    {
        $options = '<option value="">Select Car</option>';
        $cars = Car::where(['car_type_id'=>$request->id,'car_status'=>1])->get();
        foreach($cars as $car){
            $options.='<option value="'.$car->id.'">'.$car->car_name.'</option>';
        }
        return $options;
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        RidePrice::where($whr)->update(['price_status' => $status, 'updated_by' => auth()->guard('admin')->user()->id]);
        return redirect()->route('admin.ride-prices-index-page')->with('success', 'Status updated successfully');
    }

    public function delete(Request $request, $id)
    {
        $whr['id'] = $id;
        RidePrice::where($whr)->delete();
        return redirect()->route('admin.ride-prices-index-page')->with('success', 'Ride Price removed successfully');
    }
}
