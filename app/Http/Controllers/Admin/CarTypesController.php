<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CarType;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Helper;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CarTypesController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Vehicle Types List';
        return view('admin/vehicle-types/index', $data);
    }

    public function get_car_type(Request $request)
    {
        if ($request->ajax()) {
            $data = CarType::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('type_status', function($row){ 
                    if($row->type_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                ->editColumn('type_name', function($row){
                    $return = 'NA';
                    if(isset($row->type_name) && !is_null($row->type_name)){
                        $return = $row->type_name;
                    }
                    return $return;
                })
                ->editColumn('type_description', function($row){
                    $return = 'NA';
                    if(isset($row->type_description) && !is_null($row->type_description)){
                        $return = $row->type_description;
                    }
                    return $return;
                })
                ->editColumn('type_image', function($row){
                    $return = 'NA';
                    if(isset($row->type_image) && !is_null($row->type_image)){
                        $return = '<img src="'.asset($row->type_image).'" height="90em"/>';
                    }
                    return $return;
                })
                ->addColumn('action', function($row){
                    if($row->type_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.edit-vehicle-types-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.delete-vehicle-types-page',['id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.vehicle-types-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','type_status','type_image'])
                ->make(true);
        }
    }

    public function create(Request $request)
    {
        $data['title'] = 'Create Vehicle Type';
        return view('admin/vehicle-types/create',$data);
    }

    public function store(Request $request)
    {
        $request['type_slug'] = Str::slug($request->type_name);
        $rules = [
            'type_description' => 'required',
            'type_image' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('type_image'))
                    {
                        $extension = $request->file('type_image')->getClientOriginalExtension();
                        $fileSize  = $request->file('type_image')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                },
            ],
            'type_name' => [
                'required',
                Rule::unique('car_types')
                ->where(function($query) use($request){
                    $query->where('type_slug', $request->type_slug);
                }),
            ],
        ];
        $messages = [
            'type_name.required' => 'Please enter the type name',
            'type_name.unique' => 'This type name already exists',
            'type_description.required' => 'Please enter the type description',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_type['type_name'] = $request->type_name;
            $ins_type['type_slug'] = $request->type_slug;
            $ins_type['type_description'] = $request->type_description;
            if($request->has('type_image'))
            {
                $path1 = Helper::uploadImage($request,'type_image');
                $ins_type['type_image'] = $path1;
            }
            $ins_type['type_status'] = 1;
            $ins_type['created_by'] = auth()->guard('admin')->user()->id;
            $ins_type['updated_by'] = auth()->guard('admin')->user()->id;
            CarType::create($ins_type);
            return redirect()->route('admin.vehicle-types-index-page')->with('success','Vehicle Type added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit(Request $request, $id)
    {
        $data['car_type'] = CarType::find($id);
        if(is_null($data['car_type'])){
            return redirect()->route('admin.vehicle-types-index-page')->with('error','Vehicle Type not found');
        }
        $data['title'] = 'Edit Vehicle Type';
        return view('admin/vehicle-types/edit',$data);
    }

    public function update(Request $request,$id)
    {
        $request['type_slug'] = Str::slug($request->type_name);
        $rules = [
            'type_description' => 'required',
            'type_image' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('type_image'))
                    {
                        $extension = $request->file('type_image')->getClientOriginalExtension();
                        $fileSize  = $request->file('type_image')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                },
            ],
            'type_name' => [
                'required',
                Rule::unique('car_types')
                ->where(function($query) use($request,$id){
                    $query->where('id',"!=",$id);
                    $query->where('type_slug', $request->type_slug);
                }),
            ],
        ];
        $messages = [
            'type_name.required' => 'Please enter the type name',
            'type_name.unique' => 'This type name already exists',
            'type_description.required' => 'Please enter the type description',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_type['type_name'] = $request->type_name;
            $upd_type['type_slug'] = $request->type_slug;
            $upd_type['type_description'] = $request->type_description;
            if($request->has('type_image'))
            {
                $path1 = Helper::uploadImage($request,'type_image');
                $upd_type['type_image'] = $path1;
            }
            $upd_type['updated_by'] = auth()->guard('admin')->user()->id;
            CarType::where('id',$id)->update($upd_type);
            return redirect()->route('admin.vehicle-types-index-page')->with('success','Vehicle Type updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request, $id)
    {
        $whr['id'] = $id;
        CarType::where($whr)->delete();
        return redirect()->route('admin.vehicle-types-index-page')->with('success', 'Vehicle Type removed successfully');
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        $upd['type_status'] = $status;
        $upd['updated_by'] = auth()->guard('admin')->user()->id;
        CarType::where($whr)->update($upd);
        return redirect()->route('admin.vehicle-types-index-page')->with('success', 'Status updated successfully');
    }
}
