<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Driver;
use Exception;
use Helper;
use Carbon\Carbon;
use DataTables;

class DiverLocationController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Driver Locations';
        return view('franchise/driver-locations/index',$data);
    }

    public function getDriverLocations(Request $request)
    {
        $whr['franchise_id'] = auth()->guard('franchise')->user()->id;
        $whr['online_status'] = 1;
        $drivers = Driver::where($whr)->get(['id', 'name', 'latitude', 'longitude', 'phone_number']);
        return response()->json($drivers);
    }
}
