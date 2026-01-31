<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Exception;
use Helper;
use Carbon\Carbon;
use App\Models\Trip;
use App\Models\CarType;
use App\Models\Driver;
use App\Models\Car;
use App\Models\RideRequest;
use DataTables;

class RouteAndCarController extends Controller
{
    public function index(Request $request)
    {
        $data['cars'] = Car::where('car_type_id',auth()->guard('driver')->user()->car_type_id)->get();
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'My Route and Car';
        return view('driver/my-route-and-cars/index',$data);
    }

    public function update(Request $request)
    {
        $rules = [
            'car_type_id' => 'required',
            'car_id' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'live_location_link' => 'required',
        ];
        $messages = [
            'car_type_id.required' => 'Please select the car type',
            'car_id.required' => 'Please select the car',
            'latitude.required' => 'Please select the location latitude',
            'longitude.required' => 'Please select the location longitude',
            'live_location_link.required' => 'Please enter the live location link',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $apiKey = env('GOOGLE_MAP_API','AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0'); // Store key in .env
            $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
                'latlng' => "$request->latitude,$request->longitude",
                'key' => $apiKey,
            ]);

            $current_location = NULL;

            if ($response->successful()) {
                $data = $response->json();

                if (!empty($data['results'])) {
                    $current_location = $data['results'][0]['formatted_address'];
                }
            }
        
            $whr_ride_route['id'] = auth()->guard('driver')->user()->id;
            $upd_ride_route['latitude'] = $request->latitude;
            $upd_ride_route['longitude'] = $request->longitude;
            $upd_ride_route['current_location'] = $current_location;
            $upd_ride_route['live_location_link'] = $request->live_location_link;
            $upd_ride_route['car_type_id'] = $request->car_type_id;
            $upd_ride_route['car_id'] = $request->car_id;
            Driver::where($whr_ride_route)->update($upd_ride_route);
            return redirect()->route('driver.my-route-and-cars-index-page')->with('success','Route updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function onlineStatus(Request $request,$status)
    {
        $whr_ride_route['id'] = auth()->guard('driver')->user()->id;
        $upd_ride_route['online_status'] = $status;
        Driver::where($whr_ride_route)->update($upd_ride_route);
        return redirect()->back()->with('success','Online status updated successfully');
    }

    public function get_cars(Request $request)
    {
        $whr_car['car_type_id'] = $request->car_type_id;
        $whr_car['car_status'] = 1;
        $cars = Car::where($whr_car)->get();
        $options = '<option value="">Select City</option>';
        if($cars->count() > 0){
            foreach($cars as $car){
                $options.= '<option value="'.$car->id.'">'.$car->car_name.'</option>';
            }
        }
        return $options;
    }

}
