<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Helper;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Testimonial List';
        return view('admin/testimonials/index', $data);
    }

    public function get_testimonials(Request $request)
    {
        if ($request->ajax()) {
            $data = Testimonial::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('testimonial_status', function($row){ 
                    if($row->testimonial_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                 ->editColumn('image', function($row){
                    $image = 'N/A';
                    if(!is_null($row->image)){
                        $image = '<img src="'.asset($row->image).'" style="height:5rem" />';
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
                ->editColumn('comments', function($row){
                    $return = 'NA';
                    if(isset($row->comments) && !is_null($row->comments)){
                        $return = $row->comments;
                    }
                    return $return;
                })
                ->addColumn('action', function($row){
                    if($row->testimonial_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.testimonials-edit-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $view_url = null;
                    $delete_url = '<a href="'.@route('admin.testimonials-delete-page',['id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.testimonials-status',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$view_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','testimonial_status','image'])
                ->make(true);
        }
    }

    public function edit(Request $request, $id)
    {
        $data['testimonial'] = Testimonial::find($id);
        if(is_null($data['testimonial'])){
            return redirect()->route('admin.testimonials-index-page')->with('error','Testimonial not found');
        }
        $data['title'] = 'Edit Testimonial';
        return view('admin/testimonials/edit',$data);
    }

    public function update(Request $request,$testimonial_id)
    {
        $rules = [
            'comments' => 'required',
            'name' => [
                    'required',
                    Rule::unique('testimonials')
                    ->where(function($query) use($request,$testimonial_id){
                        $query->where('id', '!=', $testimonial_id);
                        $query->where('name', $request->name);
                    }),
            ],
            'image' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('image'))
                    {
                        $extension = $request->file('image')->getClientOriginalExtension();
                        $fileSize  = $request->file('image')->getSize();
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
            'comments.required' => 'Please enter the comments',
            'name.required' => 'Please enter the name',
            'name.unique' => 'This name already exists',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_testimonial['name'] = $request->name;
            $upd_testimonial['comments'] = $request->comments;
            if($request->has('image'))
            {
                $path1 = Helper::uploadImage($request,'image');
                $upd_testimonial['image'] = $path1;
            }
            $upd_testimonial['updated_by'] = auth()->guard('admin')->user()->id;
            Testimonial::where('id',$testimonial_id)->update($upd_testimonial);
            return redirect()->route('admin.testimonials-index-page')->with('success','Testimonial updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $data['title'] = 'Create Testimonial';
        return view('admin/testimonials/create',$data);
    }

    public function store(Request $request)
    {
        $rules = [
            'comments' => 'required',
            'name' => [
                    'required',
                    Rule::unique('testimonials')
                    ->where(function($query) use($request){
                        $query->where('name', $request->name);
                    }),
            ],
            'image' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('image'))
                    {
                        $extension = $request->file('image')->getClientOriginalExtension();
                        $fileSize  = $request->file('image')->getSize();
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
            'comments.required' => 'Please enter the comments',
            'name.required' => 'Please enter the name',
            'name.unique' => 'This name already exists',
        ];
        $request->validate($rules,$messages);
        try 
        {
            if($request->has('image'))
            {
                $path1 = Helper::uploadImage($request,'image');
                $ins_testimonial['image'] = $path1;
            }
            $ins_testimonial['name'] = $request->name;
            $ins_testimonial['comments'] = $request->comments;
            $ins_testimonial['testimonial_status'] = 1;
            $ins_testimonial['created_by'] = auth()->guard('admin')->user()->id;
            $ins_testimonial['updated_by'] = auth()->guard('admin')->user()->id;
            Testimonial::create($ins_testimonial);
            return redirect()->route('admin.testimonials-index-page')->with('success','Testimonial added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        $upd_testimonial['testimonial_status'] = $status;
        $upd_testimonial['updated_by'] = auth()->guard('admin')->user()->id;
        Testimonial::where($whr)->update($upd_testimonial);
        return redirect()->route('admin.testimonials-index-page')->with('success', 'Status updated successfully');
    }

    public function delete(Request $request, $id)
    {
        $whr['id'] = $id;
        Testimonial::where($whr)->delete();
        return redirect()->route('admin.testimonials-index-page')->with('success', 'Testimonial removed successfully');
    }
}
