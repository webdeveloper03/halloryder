<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin/driver-locations/index',$data);
    }

    public function getDriverLocations(Request $request)
    {
        $drivers = Driver::where('online_status', 1)->get(['id', 'name', 'latitude', 'longitude', 'phone_number']);
        return response()->json($drivers);
    }
}
