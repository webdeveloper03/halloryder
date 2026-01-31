<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Helper;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'City List';
        return view('admin/master/city/index', $data);
    }

    public function get_cities(Request $request)
    {
        if ($request->ajax()) {
            $data = City::with('state_data')->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('city_status', function($row){ 
                    if($row->city_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                ->editColumn('state_name', function($row){
                    $return = 'NA';
                    if(isset($row->state_data->state_name) && !is_null($row->state_data->state_name)){
                        $return = $row->state_data->state_name;
                    }
                    return $return;
                })
                ->editColumn('city_lat', function($row){
                    $return = 'NA';
                    if(isset($row->city_lat) && !is_null($row->city_lat)){
                        $return = $row->city_lat;
                    }
                    return $return;
                })
                ->editColumn('city_lang', function($row){
                    $return = 'NA';
                    if(isset($row->city_lang) && !is_null($row->city_lang)){
                        $return = $row->city_lang;
                    }
                    return $return;
                })
                ->editColumn('city_place_id', function($row){
                    $return = 'NA';
                    if(isset($row->city_place_id) && !is_null($row->city_place_id)){
                        $return = $row->city_place_id;
                    }
                    return $return;
                })
                ->editColumn('city_google_id', function($row){
                    $return = 'NA';
                    if(isset($row->city_google_id) && !is_null($row->city_google_id)){
                        $return = $row->city_google_id;
                    }
                    return $return;
                })
                ->addColumn('action', function($row){
                    if($row->city_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.edit-cities-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $delete_url = '<a href="'.@route('admin.delete-cities-page',['id' => $row->id]).'"  class="dropdown-item confirm_delete">Delete</a>';
                    $status_url = '<a href="'.@route('admin.cities-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','city_status'])
                ->make(true);
        }
    }

    public function create(Request $request)
    {
        $data['states'] = State::where('state_status',1)->get();
        $data['title'] = 'Create City';
        return view('admin/master/city/create',$data);
    }

    public function store(Request $request)
    {
        $request['city_slug'] = Str::slug($request->city_name);
        $rules = [
            'state_id' => 'required',
            'city_lat' => 'required',
            'city_lat' => 'required',
            'city_lang' => 'required',
            'city_place_id' => 'required',
            'city_name' => [
                'required',
                Rule::unique('cities')
                ->where(function($query) use($request){
                    $query->where('state_id', $request->state_id);
                    $query->where('city_slug', $request->city_slug);
                }),
            ],
        ];
        $messages = [
            'city_name.required' => 'Please enter the city name',
            'city_slug.unique' => 'This city name already exists',
            'city_lat.required' => 'Please enter the city google latitude',
            'city_lang.required' => 'Please enter the city google longitude',
            'city_place_id.required' => 'Please enter the city google place id',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_city['state_id'] = $request->state_id;
            $ins_city['city_name'] = $request->city_name;
            $ins_city['city_slug'] = $request->city_slug;
            $ins_city['city_lat'] = $request->city_lat;
            $ins_city['city_lang'] = $request->city_lang;
            $ins_city['city_place_id'] = $request->city_place_id;
            $ins_city['city_google_id'] = $request->city_google_id;
            $ins_city['city_status'] = 1;
            $ins_city['created_by'] = auth()->guard('admin')->user()->id;
            $ins_city['updated_by'] = auth()->guard('admin')->user()->id;
            City::create($ins_city);
            Helper::createCityRideTypeCombinations();
            return redirect()->route('admin.cities-index-page')->with('success','City added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit(Request $request, $id)
    {
        $data['city'] = City::find($id);
        if(is_null($data['city'])){
            return redirect()->route('admin.cities-index-page')->with('error','City not found');
        }
        $data['states'] = State::where('state_status',1)->get();
        $data['title'] = 'Edit city';
        return view('admin/master/city/edit',$data);
    }

    public function update(Request $request,$id)
    {
        $request['city_slug'] = Str::slug($request->city_name);
        $rules = [
            'state_id' => 'required',
            'city_lat' => 'required',
            'city_lat' => 'required',
            'city_lang' => 'required',
            'city_place_id' => 'required',
            'city_name' => [
                'required',
                Rule::unique('cities')
                ->where(function($query) use($request,$id){
                    $query->where('id','!=',$id);
                    $query->where('state_id', $request->state_id);
                    $query->where('city_slug', $request->city_slug);
                }),
            ],
        ];
        $messages = [
            'city_name.required' => 'Please enter the city name',
            'city_slug.unique' => 'This city name already exists',
            'city_lat.required' => 'Please enter the city google latitude',
            'city_lang.required' => 'Please enter the city google longitude',
            'city_place_id.required' => 'Please enter the city google place id',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_city['state_id'] = $request->state_id;
            $upd_city['city_name'] = $request->city_name;
            $upd_city['city_slug'] = $request->city_slug;
            $upd_city['city_lat'] = $request->city_lat;
            $upd_city['city_lang'] = $request->city_lang;
            $upd_city['city_place_id'] = $request->city_place_id;
            $upd_city['city_google_id'] = $request->city_google_id;
            $upd_city['updated_by'] = auth()->guard('admin')->user()->id;
            City::where('id',$id)->update($upd_city);
            return redirect()->route('admin.cities-index-page')->with('success','City updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    
    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        $upd['city_status'] = $status;
        $upd['updated_by'] = auth()->guard('admin')->user()->id;
        City::where($whr)->update($upd);
        return redirect()->route('admin.cities-index-page')->with('success', 'Status updated successfully');
    }

    public function delete(Request $request, $id)
    {
        $whr['id'] = $id;
        City::where($whr)->delete();
        return redirect()->route('admin.cities-index-page')->with('success', 'City removed successfully');
    }
}
