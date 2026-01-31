<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogCategory;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Helper;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $where = array();
            if(isset($request->category_id) && !is_null($request->category_id)){
                $where['category_id'] = $request->category_id;
            }
            if(isset($request->blog_status) && !is_null($request->blog_status)){
                $where['blog_status'] = $request->blog_status;
            }
            $data = Blog::with('blog_category_details')->where($where)->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('blog_status', function($row){ 
                    if($row->blog_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                 ->editColumn('blog_featured_image', function($row){
                    $image = 'N/A';
                    if(!is_null($row->blog_featured_image)){
                        $image = '<img src="'.$row->blog_featured_image.'" style="height:5rem" />';
                    }
                    return $image;
                })
                ->addColumn('blog_category_name', function($row){
                    $return = 'NA';
                    if(isset($row->blog_category_details) && !is_null($row->blog_category_details)){
                        $return = $row->blog_category_details->category_name;
                    }
                    return $return;
                })
                ->addColumn('action', function($row){
                    if($row->blog_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.blogs-edit-page',['blog_id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.blogs-delete-page',['blog_id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.blogs-status',['blog_id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','blog_status','blog_featured_image'])
                ->make(true);
        }
        $data['blog_categories'] = BlogCategory::where('category_status',1)->get();
        $data['title'] = 'Blogs List';
        return view('admin.blogs.index', $data);
    }

    public function create(Request $request)
    {
        $data['title'] = 'Create Blog';
        $data['blog_categories'] = BlogCategory::where('category_status',1)->get();
        return view('admin.blogs.create',$data);
    }

    public function store(Request $request)
    {
        $request['blog_slug'] = Str::slug($request->blog_title);
        $request->validate([
            'category_id' => 'required',
            'blog_featured_image' => 'required',
            'blog_description' => 'required',
            'blog_title' => [
                'required',
                Rule::unique('blogs')
                ->where(function($query) use($request){
                    $query->where('blog_title', $request->blog_title);
                    $query->where('blog_slug', $request->blog_slug);
                }),
            ]
        ]);

        try 
        {
            $ins_blog['category_id'] = $request->category_id;
            $ins_blog['blog_title'] = $request->blog_title;
            $ins_blog['blog_slug'] = $request->blog_slug;
            if($request->has('blog_featured_image'))
            {
                $file1 = $request->file('blog_featured_image');
                $filename1 = Auth::guard('admin')->user()->id.'_'.time().'.'.$file1->getClientOriginalExtension();
                $file1->move(public_path("uploads/blog_featured_image/"), $filename1);
                $path1 = '/uploads/blog_featured_image/' . $filename1;
                $ins_blog['blog_featured_image'] = $path1;
            }
            $ins_blog['blog_description'] = $request->blog_description;
            $ins_blog['created_by'] = Auth::guard('admin')->user()->id;
            $ins_blog['updated_by'] = Auth::guard('admin')->user()->id;
            $ins_blog['blog_status'] = 1;
            $blog = Blog::create($ins_blog);
            return redirect()->route('admin.blogs-index-page')->with('success','Blog created successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.blogs-create-page')->with('error',$e->getMessage());
        }
    }

    public function edit(Request $request,$blog_id)
    {
        $data['blog'] = Blog::where('id',$blog_id)->first();
        if(is_null($data['blog'])){
             return redirect()->route('admin.blogs-index-page')->with('error','Blog not found');
        }
        $data['title'] = 'Edit Blog';
        $data['blog_categories'] = BlogCategory::where('category_status',1)->get();
        return view('admin.blogs.edit',$data);
    }

    public function update(Request $request,$blog_id)
    {
        $request['blog_slug'] = Str::slug($request->blog_title);
        $request->validate([
            'category_id' => 'required',
            'blog_description' => 'required',
            'blog_title' => [
                'required',
                Rule::unique('blogs')
                ->where(function($query) use($request,$blog_id){
                    $query->where('id',' !=', $blog_id);
                    $query->where('blog_title', $request->blog_title);
                    $query->where('blog_slug', $request->blog_slug);
                }),
            ]
        ]);

        try 
        {
            $upd_blog['category_id'] = $request->category_id;
            $upd_blog['blog_title'] = $request->blog_title;
            $upd_blog['blog_slug'] = $request->blog_slug;
            $upd_blog['blog_description'] = $request->blog_description;
            $upd_blog['updated_by'] = Auth::guard('admin')->user()->id;
            if($request->has('blog_featured_image'))
            {
                $file1 = $request->file('blog_featured_image');
                $filename1 = Auth::guard('admin')->user()->id.'_'.time().'.'.$file1->getClientOriginalExtension();
                $file1->move(public_path("uploads/blog_featured_image/"), $filename1);
                $path1 = '/uploads/blog_featured_image/' . $filename1;
                $upd_blog['blog_featured_image'] = $path1;
            }
            Blog::where('id',$blog_id)->update($upd_blog);
            return redirect()->route('admin.blogs-index-page')->with('success','Blog updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function delete(Request $request, $blog_id){
        $blog = Blog::where('id',$blog_id);
        try {
            $blog->delete();
            return redirect()->route('admin.blogs-index-page')->with('success', 'Blog removed successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.blogs-index-page')->with('error', 'Oops something went wrong');
        }
    }

    public function status(Request $request, $blog_id, $status){
        $update['blog_status'] = $status;
        $update['updated_by'] = Auth::guard('admin')->user()->id;
        $blog = Blog::where('id',$blog_id);
        try {
            $blog->update($update);
            return redirect()->route('admin.blogs-index-page')->with('success', 'Blog status updated successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.blogs-index-page')->with('error', 'Oops something went wrong');
        }
    }
}
