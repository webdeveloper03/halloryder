<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogCategory;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = BlogCategory::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('category_status', function($row){ 
                    if($row->category_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                ->addColumn('action', function($row){
                    if($row->category_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.blog-category-edit-page',['category_id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.blog-category-delete-page',['category_id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.blog-category-status',['category_id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','category_status'])
                ->make(true);
        }
        $data['title'] = 'Blog Category List';
        return view('admin.blog-category.index', $data);
    }

    public function create(Request $request)
    {
        $data['title'] = 'Create Blog Category';
        return view('admin.blog-category.create',$data);
    }

    public function store(Request $request)
    {
        $request['category_slug'] = Str::slug($request->category_name);
        $request->validate([
            'category_name' => [
                'required',
                Rule::unique('blog_categories')
                ->where(function($query) use($request){
                    $query->where('category_slug', $request->category_slug);
                    $query->where('category_name', $request->category_name);
                }),
            ],
        ]);


        try 
        {
            $ins_cat['category_name'] = $request->category_name;
            $ins_cat['category_slug'] = $request->category_slug;
            $ins_cat['added_by'] = Auth::guard('admin')->user()->id;
            $ins_cat['updated_by'] = Auth::guard('admin')->user()->id;
            $ins_cat['category_status'] = 1;
            BlogCategory::create($ins_cat);
            return redirect()->route('admin.blog-category-index-page')->with('success','Blog category created successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.blog-category-create-page')->with('error',$e->getMessage());
        }
    }

    public function edit(Request $request,$category_id)
    {
        $data['blog_category'] = BlogCategory::where('id',$category_id)->first();
        if(is_null($data['blog_category'])){
            return redirect()->route('admin.blog-category-index-page')->with('error','Blog category not found');
        }
        $data['title'] = 'Edit Blog Category';
        return view('admin.blog-category.edit',$data);
    }

    public function update(Request $request,$category_id)
    {
        $request['category_slug'] = Str::slug($request->category_name);
        $request->validate([
            'category_name' => [
                'required',
                Rule::unique('blog_categories')
                ->where(function($query) use($request,$category_id){
                    $query->where('id','!=', $category_id);
                    $query->where('category_name', $request->category_name);
                    $query->where('category_slug', $request->category_slug);
                }),
            ],
        ]);


        try 
        {
            $upd_cat['category_name'] = $request->category_name;
            $upd_cat['category_slug'] = $request->category_slug;
            $upd_cat['updated_by'] = Auth::guard('admin')->user()->id;
            BlogCategory::where('id',$category_id)->update($upd_cat);
            return redirect()->route('admin.blog-category-index-page')->with('success','Blog category updated successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.blog-category-create-page')->with('error','Oops something went wrong');
        }
    }

    public function delete(Request $request, $category_id){
        $brand = BlogCategory::where('id',$category_id);
        try {
            $brand->delete();
            return redirect()->route('admin.blog-category-index-page')->with('success', 'Blog category removed successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.blog-category-index-page')->with('error', 'Oops something went wrong');
        }
    }

    public function status(Request $request, $category_id, $status){
        $update['category_status'] = $status;
        $update['updated_by'] = Auth::guard('admin')->user()->id;
        $brand = BlogCategory::where('id',$category_id);
        try {
            $brand->update($update);
            return redirect()->route('admin.blog-category-index-page')->with('success', 'Blog category status updated successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.blog-category-index-page')->with('error', 'Oops something went wrong');
        }
    }
}
