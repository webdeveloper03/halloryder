<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\State;
use App\Models\CityPinCode;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CityPinCodeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = CityPinCode::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('pin_code_status', function($row){ 
                    if($row->pin_code_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                ->addColumn('state_name', function($row){ 
                    $state_name = 'NA';
                    if(isset($row->state) && !is_null($row->state)){
                        $state_name = $row->state->state_name;
                    }
                    return $state_name;
                })
                ->addColumn('city_name', function($row){ 
                    $city_name = 'NA';
                    if(isset($row->city) && !is_null($row->city)){
                        $city_name = $row->city->city_name;
                    }
                    return $city_name;
                })
                ->addColumn('action', function($row){
                    if($row->pin_code_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.city-pin-codes-edit-page',['pin_code_id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.city-pin-codes-delete-page',['pin_code_id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.city-pin-codes-status',['pin_code_id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','pin_code_status'])
                ->make(true);
        }
        $data['title'] = 'Pin Code List';
        return view('admin.city-pin-codes.index', $data);
    }

    public function create(Request $request)
    {
        $data['title'] = 'Create Pin Code';
        $data['state_lists'] = State::where('state_status',1)->get();
        return view('admin/city-pin-codes/create',$data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'state_id' => 'required',
            'city_id' => 'required',
            'pin_code' => [
                'required',
                Rule::unique('city_pin_codes')
                ->where(function($query) use($request){
                    $query->where('state_id', $request->state_id);
                    $query->where('city_id', $request->city_id);
                    $query->where('pin_code', $request->pin_code);
                }),
            ],
        ]);

        try 
        {
            $ins_cat['state_id'] = $request->state_id;
            $ins_cat['city_id'] = $request->city_id;
            $ins_cat['pin_code'] = $request->pin_code;
            $ins_cat['created_by'] = Auth::guard('admin')->user()->id;
            $ins_cat['updated_by'] = Auth::guard('admin')->user()->id;
            $ins_cat['pin_code_status'] = 1;
            CityPinCode::create($ins_cat);
            return redirect()->route('admin.city-pin-codes-index-page')->with('success','Pin code created successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.city-pin-codes-create-page')->with('error',$e->getMessage());
        }
    }

    public function edit(Request $request,$pin_code_id)
    {
        $data['city_pin_code'] = CityPinCode::where('id',$pin_code_id)->first();
        if(is_null($data['city_pin_code'])){
            return redirect()->route('admin.city-pin-codes-index-page')->with('error','Pin code not found');
        }
        $data['state_lists'] = State::where('state_status',1)->get();
        $data['city_lists'] = City::where('state_id',$data['city_pin_code']->state_id)->where('city_status',1)->get();
        $data['title'] = 'Edit Pin Code';
        return view('admin.city-pin-codes.edit',$data);
    }

    public function update(Request $request,$pin_code_id)
    {
        $request->validate([
            'state_id' => 'required',
            'city_id' => 'required',
            'pin_code' => [
                'required',
                Rule::unique('city_pin_codes')
                ->where(function($query) use($request,$pin_code_id){
                    $query->where('id','!=', $pin_code_id);
                    $query->where('state_id', $request->state_id);
                    $query->where('city_id', $request->city_id);
                    $query->where('pin_code', $request->pin_code);
                }),
            ],
        ]);


        try 
        {
            $upd_cat['state_id'] = $request->state_id;
            $upd_cat['city_id'] = $request->city_id;
            $upd_cat['pin_code'] = $request->pin_code;
            $upd_cat['updated_by'] = Auth::guard('admin')->user()->id;
            CityPinCode::where('id',$pin_code_id)->update($upd_cat);
            return redirect()->route('admin.city-pin-codes-index-page')->with('success','Pin code updated successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.city-pin-codes-create-page')->with('error','Oops something went wrong');
        }
    }

    public function delete(Request $request, $pin_code_id){
        $brand = CityPinCode::where('id',$pin_code_id);
        try {
            $brand->delete();
            return redirect()->route('admin.city-pin-codes-index-page')->with('success', 'Pin code removed successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.city-pin-codes-index-page')->with('error', 'Oops something went wrong');
        }
    }

    public function status(Request $request, $pin_code_id, $status){
        $update['pin_code_status'] = $status;
        $update['updated_by'] = Auth::guard('admin')->user()->id;
        $brand = CityPinCode::where('id',$pin_code_id);
        try {
            $brand->update($update);
            return redirect()->route('admin.city-pin-codes-index-page')->with('success', 'Pin code status updated successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.city-pin-codes-index-page')->with('error', 'Oops something went wrong');
        }
    }

    public function get_city(Request $request)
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
}
