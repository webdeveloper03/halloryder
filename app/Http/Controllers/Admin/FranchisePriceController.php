<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\State;
use App\Models\CityPinCode;
use App\Models\FranchisePrice;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Mail;
use App\Mail\FranchiseAccountCreationMail;
use Helper;

class FranchisePriceController extends Controller
{
    public function index(Request $request)
    {
        $data['state_lists'] = State::where('state_status',1)->get();
        $data['title'] = 'Pricing List';
        return view('admin/franchise-prices/index',$data);
    }

    public function get_franchise_prices(Request $request)
    {
        if ($request->ajax()) {
            $whr = [];
            if(!is_null($request->ride_type)){
                $whr['ride_type'] = $request->ride_type;
            }
            if(!is_null($request->car_type_id)){
                $whr['car_type_id'] = $request->car_type_id;
            }
            $data = FranchisePrice::where($whr)->latest()->get();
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
                ->editColumn('franchise_cost', function($row){
                    $return = 'NA';
                    if(isset($row->franchise_cost) && !is_null($row->franchise_cost)){
                        $return = $row->franchise_cost;
                    }
                    return $return;
                })
                ->addColumn('state_name', function($row){
                    $state_name = 'NA';
                    if(isset($row->state->state_name) && !is_null($row->state->state_name)){
                        $state_name = $row->state->state_name;
                    }
                    return $state_name;
                })
                ->addColumn('city_name', function($row){
                    $city_name = 'NA';
                    if(isset($row->city->city_name) && !is_null($row->city->city_name)){
                        $city_name = $row->city->city_name;
                    }
                    return $city_name;
                })
                ->editColumn('pin_code', function($row){
                    $pin_code = 'NA';
                    if(isset($row->pin_code->pin_code) && !is_null($row->pin_code->pin_code)){
                        $pin_code = $row->pin_code->pin_code;
                    }
                    return $pin_code;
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
                    $edit_url = '<a href="'.@route('admin.edit-franchise-prices-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.delete-franchise-prices-page',['id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.franchise-prices-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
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
        $data['state_lists'] = State::where('state_status',1)->get();
        $data['title'] = 'Create Pricing';
        return view('admin/franchise-prices/create',$data);
    }

    public function store(Request $request)
    {
        $rules = [
            'city_id' => 'required',
            'franchise_cost' => 'required',
            'state_id' => 'required',
            'pin_code_id' => [
                'required',
                Rule::unique('franchise_prices')
                ->where(function($query) use($request){
                    $query->where('city_id', $request->city_id);
                    $query->where('state_id', $request->state_id);
                    $query->where('pin_code_id', $request->pin_code_id);
                }),
            ],
        ];
        $messages = [
            'state_id.required' => 'Please select the state',
            'city_id.required' => 'Please select the city',
            'pin_code_id.required' => 'Please select the pin code',
            'franchise_cost.required' => 'Please select the franchise cost',
            'franchise_cost.unique' => 'This franchise cost is already exists',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_price['state_id'] = $request->state_id;
            $ins_price['city_id'] = $request->city_id;
            $ins_price['pin_code_id'] = $request->pin_code_id;
            $ins_price['franchise_cost'] = $request->franchise_cost;
            $ins_price['price_status'] = 1;
            $ins_price['created_by'] = auth()->guard('admin')->user()->id;
            $ins_price['updated_by'] = auth()->guard('admin')->user()->id;
            FranchisePrice::create($ins_price);
            return redirect()->route('admin.franchise-prices-index-page')->with('success','Price added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit(Request $request,$id)
    {
        $data['franchise_price'] = FranchisePrice::find($id);
        if(is_null($data['franchise_price'])){
            return redirect()->route('admin.franchise-prices-index-page')->with('error','Price not found');
        }
        $data['city_lists'] = City::where('state_id',$data['franchise_price']->state_id)->where('city_status',1)->get();
        $whr_pin_code['state_id'] = $data['franchise_price']->state_id;
        $whr_pin_code['city_id'] = $data['franchise_price']->city_id;
        $whr_pin_code['pin_code_status'] = 1;
        $data['city_pin_codes'] = CityPinCode::where($whr_pin_code)->get();
        $data['state_lists'] = State::where('state_status',1)->get();
        $data['title'] = 'Edit Pricing';
        return view('admin/franchise-prices/edit',$data);
    }

    public function update(Request $request,$id)
    {
        $rules = [
            'city_id' => 'required',
            'franchise_cost' => 'required',
            'state_id' => 'required',
            'pin_code_id' => [
                'required',
                Rule::unique('franchise_prices')
                ->where(function($query) use($request,$id){
                    $query->where('id','!=',$id);
                    $query->where('city_id', $request->city_id);
                    $query->where('state_id', $request->state_id);
                    $query->where('pin_code_id', $request->pin_code_id);
                }),
            ],
        ];
        $messages = [
            'state_id.required' => 'Please select the state',
            'city_id.required' => 'Please select the city',
            'pin_code_id.required' => 'Please select the pin code',
            'franchise_cost.required' => 'Please select the franchise cost',
            'franchise_cost.unique' => 'This franchise cost is already exists',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_price['state_id'] = $request->state_id;
            $upd_price['city_id'] = $request->city_id;
            $upd_price['pin_code_id'] = $request->pin_code_id;
            $upd_price['franchise_cost'] = $request->franchise_cost;
            $upd_price['updated_by'] = auth()->guard('admin')->user()->id;
            FranchisePrice::where('id',$id)->update($upd_price);
            return redirect()->route('admin.franchise-prices-index-page')->with('success','Price updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function get_pin_codes(Request $request)
    {
        $whr_pin_code['state_id'] = $request->state_id;
        $whr_pin_code['city_id'] = $request->city_id;
        $whr_pin_code['pin_code_status'] = 1;
        $pin_codes = CityPinCode::where($whr_pin_code)->get();
        $options = '<option value="">Select Pin Code</option>';
        foreach($pin_codes as $pin_code){
            $options.='<option value="'.$pin_code->id.'">'.$pin_code->pin_code.'</option>';
        }
        return $options;
    }

    public function get_city_lists(Request $request)
    {
        $whr_city['state_id'] = $request->state_id;
        $whr_city['city_status'] = 1;
        $cities = City::where($whr_city)->get();
        $options = '<option value="">Select City</option>';
        if($cities->count() > 0){
            foreach($cities as $city){
                $options.= '<option value="'.$city->id.'">'.$city->city_name.'</option>';
            }
        }
        return $options;
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        FranchisePrice::where($whr)->update(['price_status' => $status, 'updated_by' => auth()->guard('admin')->user()->id]);
        return redirect()->route('admin.franchise-prices-index-page')->with('success', 'Status updated successfully');
    }

    public function delete(Request $request, $id)
    {
        $whr['id'] = $id;
        FranchisePrice::where($whr)->delete();
        return redirect()->route('admin.franchise-prices-index-page')->with('success', 'Price removed successfully');
    }
}
