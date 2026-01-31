<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CarType;
use App\Models\Car;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Helper;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CarsController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Cars List';
        return view('admin/vehicles/index', $data);
    }

    public function get_vehicles(Request $request)
    {
        if ($request->ajax()) {
            $data = Car::with('car_type_data')->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('car_status', function($row){ 
                    if($row->car_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                ->addColumn('car_type', function($row){
                    $return = 'NA';
                    if(isset($row->car_type_data->type_name) && !is_null($row->car_type_data->type_name)){
                        $return = $row->car_type_data->type_name;
                    }
                    return $return;
                })
                ->editColumn('car_name', function($row){
                    $return = 'NA';
                    if(isset($row->car_name) && !is_null($row->car_name)){
                        $return = $row->car_name;
                    }
                    return $return;
                })
                ->editColumn('car_model', function($row){
                    $return = 'NA';
                    if(isset($row->car_model) && !is_null($row->car_model)){
                        $return = $row->car_model;
                    }
                    return $return;
                })
                ->editColumn('car_capacity', function($row){
                    $return = 'NA';
                    if(isset($row->car_capacity) && !is_null($row->car_capacity)){
                        $return = $row->car_capacity;
                    }
                    return $return;
                })
                ->editColumn('car_reg_number', function($row){
                    $return = 'NA';
                    if(isset($row->car_reg_number) && !is_null($row->car_reg_number)){
                        $return = $row->car_reg_number;
                    }
                    return $return;
                })
                ->editColumn('car_thumbnail', function($row){
                    $return = 'NA';
                    if(isset($row->car_thumbnail) && !is_null($row->car_thumbnail)){
                        $return = '<img src="'.asset($row->car_thumbnail).'" height="90em"/>';
                    }
                    return $return;
                })
                ->editColumn('car_fuel_type', function($row){ 
                    if($row->car_fuel_type == 1){
                        $status = '<label class="badge badge-success text-white">Petrol</label>';
                    }elseif($row->car_fuel_type == 2){
                        $status = '<label class="badge badge-info text-white">Diesel</label>';
                    }elseif($row->car_fuel_type == 3){
                        $status = '<label class="badge badge-primary text-white">CNG</label>';
                    }elseif($row->car_fuel_type == 4){
                        $status = '<label class="badge badge-warning text-white">Electric</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">NA</label>';
                    }
                    return $status;
                })
                ->addColumn('action', function($row){
                    if($row->car_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.edit-vehicles-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.delete-vehicles-page',['id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.vehicles-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','car_status','car_thumbnail','car_fuel_type'])
                ->make(true);
        }
    }

    public function create(Request $request)
    {
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'Create Car';
        return view('admin/vehicles/create',$data);
    }

    public function store(Request $request)
    {
        $request['car_slug'] = Str::slug($request->car_name);
        $rules = [
            'car_model' => 'required',
            'car_capacity' => 'required',
            'car_reg_number' => 'required',
            'car_fuel_type' => 'required',
            'car_type_id' => 'required',
            'car_thumbnail' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('car_thumbnail'))
                    {
                        $extension = $request->file('car_thumbnail')->getClientOriginalExtension();
                        $fileSize  = $request->file('car_thumbnail')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                    else
                    {
                        $fail('Please select the car image');
                    }
                },
            ],
            'car_name' => [
                'required',
                Rule::unique('cars')
                ->where(function($query) use($request){
                    $query->where('car_slug', $request->car_slug);
                }),
            ],
        ];
        $messages = [
            'car_name.required' => 'Please enter the vehicle name',
            'car_name.unique' => 'This vehicle name already exists',
            'car_model.required' => 'Please enter the vehicle model',
            'car_capacity.required' => 'Please enter the vehicle capacity',
            'car_reg_number.required' => 'Please enter the vehicle reg number',
            'car_fuel_type.required' => 'Please select the vehicle fuel type',
            'car_type_id.required' => 'Please select the vehicle type',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_car['car_type_id'] = $request->car_type_id;
            $ins_car['car_name'] = $request->car_name;
            $ins_car['car_slug'] = $request->car_slug;
            $ins_car['car_model'] = $request->car_model;
            $ins_car['car_capacity'] = $request->car_capacity;
            $ins_car['car_reg_number'] = $request->car_reg_number;
            if($request->has('car_thumbnail'))
            {
                $path1 = Helper::uploadImage($request,'car_thumbnail');
                $ins_car['car_thumbnail'] = $path1;
            }
            if($request->has('car_photos'))
            {
                $path1 = Helper::uploadMultipleImages($request,'car_photos');
                $ins_car['car_photos'] = json_encode($path1,TRUE);
            }
            $ins_car['car_fuel_type'] = $request->car_fuel_type;
            $ins_car['car_status'] = 1;
            $ins_car['created_by'] = auth()->guard('admin')->user()->id;
            $ins_car['updated_by'] = auth()->guard('admin')->user()->id;
            Car::create($ins_car);
            return redirect()->route('admin.vehicles-index-page')->with('success','Vehicle added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit(Request $request, $id)
    {
        $data['car'] = Car::find($id);
        if(is_null($data['car'])){
            return redirect()->route('admin.vehicles-index-page')->with('error','Vehicle not found');
        }
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'Edit Vehicle';
        return view('admin/vehicles/edit',$data);
    }

    public function update(Request $request,$id)
    {
        $request['type_slug'] = Str::slug($request->type_name);
        $rules = [
            'car_model' => 'required',
            'car_capacity' => 'required',
            'car_reg_number' => 'required',
            'car_fuel_type' => 'required',
            'car_type_id' => 'required',
            'car_thumbnail' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('car_thumbnail'))
                    {
                        $extension = $request->file('car_thumbnail')->getClientOriginalExtension();
                        $fileSize  = $request->file('car_thumbnail')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                    else
                    {
                        $fail('Please select the car image');
                    }
                },
            ],
            'car_name' => [
                'required',
                Rule::unique('cars')
                ->where(function($query) use($request,$id){
                    $query->where('id','!=',$id);
                    $query->where('car_slug', $request->car_slug);
                }),
            ],
        ];
        $messages = [
            'car_name.required' => 'Please enter the vehicle name',
            'car_name.unique' => 'This vehicle name already exists',
            'car_model.required' => 'Please enter the vehicle model',
            'car_capacity.required' => 'Please enter the vehicle capacity',
            'car_reg_number.required' => 'Please enter the vehicle reg number',
            'car_fuel_type.required' => 'Please select the vehicle fuel type',
            'car_type_id.required' => 'Please select the vehicle type',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_car['car_type_id'] = $request->car_type_id;
            $upd_car['car_name'] = $request->car_name;
            $upd_car['car_slug'] = $request->car_slug;
            $upd_car['car_model'] = $request->car_model;
            $upd_car['car_capacity'] = $request->car_capacity;
            $upd_car['car_reg_number'] = $request->car_reg_number;
            if($request->has('car_thumbnail'))
            {
                $path1 = Helper::uploadImage($request,'car_thumbnail');
                $upd_car['car_thumbnail'] = $path1;
            }
            if($request->has('car_photos'))
            {
                $path1 = Helper::uploadMultipleImages($request,'car_photos');
                $upd_car['car_photos'] = json_encode($path1,TRUE);
            }
            $upd_car['car_fuel_type'] = $request->car_fuel_type;
            $upd_car['updated_by'] = auth()->guard('admin')->user()->id;
            Car::where('id',$id)->update($upd_car);
            return redirect()->route('admin.vehicles-index-page')->with('success','Vehicle updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request, $id)
    {
        $whr['id'] = $id;
        Car::where($whr)->delete();
        return redirect()->route('admin.vehicles-index-page')->with('success', 'Vehicle removed successfully');
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        $upd['car_status'] = $status;
        $upd['updated_by'] = auth()->guard('admin')->user()->id;
        Car::where($whr)->update($upd);
        return redirect()->route('admin.vehicles-index-page')->with('success', 'Status updated successfully');
    }
}
