<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Helper;

class AdminsController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Admins List';
        return view('admin/admins/index', $data);
    }

    public function get_admins(Request $request)
    {
        if ($request->ajax()) {
            $data = Admin::where('is_default_admin',0)->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('admin_status', function($row){ 
                    if($row->admin_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                 ->editColumn('profile_picture', function($row){
                    $image = 'N/A';
                    if(!is_null($row->profile_picture)){
                        $image = '<img src="'.asset($row->profile_picture).'" style="height:5rem" />';
                    }
                    return $image;
                })
                ->editColumn('name', function($row){
                    $return = 'NA';
                    if(isset($row->name) && !is_null($row->name)){
                        $return = $row->name;
                    }
                    return $return;
                })
                ->editColumn('email', function($row){
                    $return = 'NA';
                    if(isset($row->email) && !is_null($row->email)){
                        $return = $row->email;
                    }
                    return $return;
                })
                ->addColumn('action', function($row){
                    if($row->admin_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.edit-admins-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = null;
                    $status_url = '<a href="'.@route('admin.admins-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','admin_status','profile_picture'])
                ->make(true);
        }
    }

    public function edit(Request $request, $id)
    {
        $data['user'] = Admin::find($id);
        if(is_null($data['user'])){
            return redirect()->route('admin.admins-index-page')->with('error','Driver not found');
        }
        $data['title'] = 'Edit Admin';
        return view('admin/admins/edit',$data);
    }

    public function update(Request $request,$user_id)
    {
        $rules = [
            'name' => 'required',
            'email' => [
                    'required',
                    'email',
                    Rule::unique('admins')
                    ->where(function($query) use($request,$user_id){
                        $query->where('id', '!=', $user_id);
                        $query->where('email', $request->email);
                    }),
            ],
            'profile_picture' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('profile_picture'))
                    {
                        $extension = $request->file('profile_picture')->getClientOriginalExtension();
                        $fileSize  = $request->file('profile_picture')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                },
            ],
        ];
        $messages = [
            'name.required' => 'Please enter the name',
            'email.required' => 'Please enter the email address',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email already exists',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_admin['name'] = $request->name;
            $upd_admin['email'] = $request->email;
            if($request->password && !is_null($request->password)){
                $upd_admin['password'] = bcrypt($request->password);
            }
            if($request->has('profile_picture'))
            {
                $path1 = Helper::uploadImage($request,'profile_picture');
                $upd_admin['profile_picture'] = $path1;
            }
            $upd_admin['updated_by'] = auth()->guard('admin')->user()->id;
            Admin::where('id',$user_id)->update($upd_admin);
            return redirect()->route('admin.admins-index-page')->with('success','Admin updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $data['title'] = 'Create Admin';
        return view('admin/admins/create',$data);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'email' => [
                    'required',
                    'email',
                    Rule::unique('admins')
                    ->where(function($query) use($request){
                        $query->where('email', $request->email);
                    }),
            ],
            'profile_picture' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('profile_picture'))
                    {
                        $extension = $request->file('profile_picture')->getClientOriginalExtension();
                        $fileSize  = $request->file('profile_picture')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                },
            ],
        ];
        $messages = [
            'name.required' => 'Please enter the name',
            'email.required' => 'Please enter the email address',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email already exists',
        ];
        $request->validate($rules,$messages);
        try 
        {
            if($request->has('profile_picture'))
            {
                $path1 = Helper::uploadImage($request,'profile_picture');
                $ins_admin['profile_picture'] = $path1;
            }
            $ins_admin['name'] = $request->name;
            $ins_admin['email'] = $request->email;
            $ins_admin['password'] = bcrypt($request->password);
            $ins_admin['admin_type'] = 2;
            $ins_admin['is_default_admin'] = 0;
            $ins_admin['admin_status'] = 1;
            $ins_admin['created_by'] = auth()->guard('admin')->user()->id;
            $ins_admin['updated_by'] = auth()->guard('admin')->user()->id;
            Admin::create($ins_admin);
            return redirect()->route('admin.admins-index-page')->with('success','Admin added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function view(Request $request, $id)
    {
        $data['user'] = Admin::find($id);
        if(is_null($data['user'])){
            return redirect()->route('admin.admins-index-page')->with('error','Admin not found');
        }
        $data['title'] = 'View Admin';
        return view('admin/admins/view',$data);
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        Admin::where($whr)->update(['admin_status' => $status]);
        return redirect()->route('admin.admins-index-page')->with('success', 'Status updated successfully');
    }
}
