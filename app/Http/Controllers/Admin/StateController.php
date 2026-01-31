<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;

class StateController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'State List';
        return view('admin/master/states/index', $data);
    }

    public function get_states(Request $request)
    {
        if ($request->ajax()) {
            $data = State::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('state_status', function($row){ 
                    if($row->state_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                ->editColumn('state_name', function($row){
                    $return = 'NA';
                    if(isset($row->state_name) && !is_null($row->state_name)){
                        $return = $row->state_name;
                    }
                    return $return;
                })
                ->editColumn('state_lat', function($row){
                    $return = 'NA';
                    if(isset($row->state_lat) && !is_null($row->state_lat)){
                        $return = $row->state_lat;
                    }
                    return $return;
                })
                ->editColumn('state_lang', function($row){
                    $return = 'NA';
                    if(isset($row->state_lang) && !is_null($row->state_lang)){
                        $return = $row->state_lang;
                    }
                    return $return;
                })
                ->editColumn('state_place_id', function($row){
                    $return = 'NA';
                    if(isset($row->state_place_id) && !is_null($row->state_place_id)){
                        $return = $row->state_place_id;
                    }
                    return $return;
                })
                ->editColumn('state_google_id', function($row){
                    $return = 'NA';
                    if(isset($row->state_google_id) && !is_null($row->state_google_id)){
                        $return = $row->state_google_id;
                    }
                    return $return;
                })
                ->addColumn('action', function($row){
                    if($row->state_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.edit-states-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.delete-states-page',['id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.states-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','state_status'])
                ->make(true);
        }
    }

    public function create(Request $request)
    {
        $data['title'] = 'Create State';
        return view('admin/master/states/create',$data);
    }

    public function store(Request $request)
    {
        $request['state_slug'] = Str::slug($request->state_name);
        $rules = [
            'state_lat' => 'required',
            'state_lang' => 'required',
            'state_place_id' => 'required',
            'state_name' => [
                    'required',
                    Rule::unique('states')
                    ->where(function($query) use($request){
                        $query->where('state_slug', $request->state_slug);
                    }),
            ],
        ];
        $messages = [
            'state_name.required' => 'Please enter the state name',
            'state_slug.unique' => 'This state name already exists',
            'state_lat.required' => 'Please enter the state google latitude',
            'state_lang.required' => 'Please enter the state google longitude',
            'state_place_id.required' => 'Please enter the state google place id',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_state['state_name'] = $request->state_name;
            $ins_state['state_slug'] = $request->state_slug;
            $ins_state['state_lat'] = $request->state_lat;
            $ins_state['state_lang'] = $request->state_lang;
            $ins_state['state_place_id'] = $request->state_place_id;
            $ins_state['state_google_id'] = $request->state_google_id;
            $ins_state['state_status'] = 1;
            $ins_state['created_by'] = auth()->guard('admin')->user()->id;
            $ins_state['updated_by'] = auth()->guard('admin')->user()->id;
            State::create($ins_state);
            return redirect()->route('admin.states-index-page')->with('success','State added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit(Request $request, $id)
    {
        $data['state'] = State::find($id);
        if(is_null($data['state'])){
            return redirect()->route('admin.states-index-page')->with('error','State not found');
        }
        $data['title'] = 'Edit State';
        return view('admin/master/states/edit',$data);
    }

    public function update(Request $request,$id)
    {
        $request['state_slug'] = Str::slug($request->state_name);
        $rules = [
            'state_lat' => 'required',
            'state_lang' => 'required',
            'state_place_id' => 'required',
            'state_name' => [
                    'required',
                    Rule::unique('states')
                    ->where(function($query) use($request,$id){
                        $query->where('id','!=',$id);
                        $query->where('state_slug', $request->state_slug);
                    }),
            ],
        ];
        $messages = [
            'state_name.required' => 'Please enter the state name',
            'state_slug.unique' => 'This state name already exists',
            'state_lat.required' => 'Please enter the state google latitude',
            'state_lang.required' => 'Please enter the state google longitude',
            'state_place_id.required' => 'Please enter the state google place id',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_state['state_name'] = $request->state_name;
            $upd_state['state_slug'] = $request->state_slug;
            $upd_state['state_lat'] = $request->state_lat;
            $upd_state['state_lang'] = $request->state_lang;
            $upd_state['state_place_id'] = $request->state_place_id;
            $upd_state['state_google_id'] = $request->state_google_id;
            $upd_state['updated_by'] = auth()->guard('admin')->user()->id;
            State::where('id',$id)->update($upd_state);
            return redirect()->route('admin.states-index-page')->with('success','State updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request, $id)
    {
        $whr['id'] = $id;
        State::where($whr)->delete();
        return redirect()->route('admin.states-index-page')->with('success', 'State removed successfully');
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        $upd['state_status'] = $status;
        $upd['updated_by'] = auth()->guard('admin')->user()->id;
        State::where($whr)->update($upd);
        return redirect()->route('admin.states-index-page')->with('success', 'Status updated successfully');
    }
}
