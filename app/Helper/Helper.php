<?php 

namespace App\Helper;

use Auth;
use App\Models\Setting;
use App\Models\State;
use App\Models\City;
use App\Models\CarType;
use App\Models\RidePrice;
use App\Models\VendorWallet;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class Helper
{
    public static function siteLogoUrl(){
		$siteLogoUrl = 'NULL';
		$settings = Setting::first();
		if(isset($settings->site_logo) && !is_null($settings->site_logo)){
			$siteLogoUrl = asset($settings->site_logo);
		}
		return $siteLogoUrl;
	}

    public static function siteName(){
		$siteName = 'Multi Cab';
		$settings = Setting::first();
		if(isset($settings->site_name) && !is_null($settings->site_name)){
			$siteName = $settings->site_name;
		}
		return $siteName;
	}

    public static function siteInfo(){
		$siteInfo = 'Lorem ipsum dolor sit amet, consect etuer adipiscing elit, sed diam nonu mmy nibh euis';
		$settings = Setting::first();
		if(isset($settings->site_info) && !is_null($settings->site_info)){
			$siteInfo = $settings->site_info;
		}
		return $siteInfo;
	}

    public static function siteAddress(){
		$siteAddress = 'Lorem ipsum dolor sit amet, consect etuer adipiscing elit';
		$settings = Setting::first();
		if(isset($settings->address) && !is_null($settings->address)){
			$siteAddress = $settings->address;
		}
		return $siteAddress;
	}

    public static function siteCity(){
		$siteCity = 'NA';
		$settings = Setting::first();
		if(isset($settings->city) && !is_null($settings->city)){
			$siteCity = $settings->city;
		}
		return $siteCity;
	}

    public static function siteState(){
		$siteState = 'NA';
		$settings = Setting::first();
		if(isset($settings->state) && !is_null($settings->state)){
			$siteState = $settings->state;
		}
		return $siteState;
	}

    public static function sitePinCode(){
		$sitePinCode = 'NA';
		$settings = Setting::first();
		if(isset($settings->pin_code) && !is_null($settings->pin_code)){
			$sitePinCode = $settings->pin_code;
		}
		return $sitePinCode;
	}

    public static function sitePhoneNumber(){
		$sitePhoneNumber = 'NA';
		$settings = Setting::first();
		if(isset($settings->phone_number) && !is_null($settings->phone_number)){
			$sitePhoneNumber = $settings->phone_number;
		}
		return $sitePhoneNumber;
	}

    public static function sitePhoneNumberTwo(){
		$sitePhoneNumber = 'NA';
		$settings = Setting::first();
		if(isset($settings->phone_number_two) && !is_null($settings->phone_number_two)){
			$sitePhoneNumber = $settings->phone_number_two;
		}
		return $sitePhoneNumber;
	}

    public static function siteMobile(){
		$siteMobile = 'NA';
		$settings = Setting::first();
		if(isset($settings->mobile) && !is_null($settings->mobile)){
			$siteMobile = $settings->mobile;
		}
		return $siteMobile;
	}

    public static function siteWhatsappNumber(){
		$siteWhatsappNumber = '91779712350';
		$settings = Setting::first();
		if(isset($settings->whatsapp_number) && !is_null($settings->whatsapp_number)){
			$siteWhatsappNumber = $settings->whatsapp_number;
		}
		return $siteWhatsappNumber;
	}

    public static function siteEmail(){
		$siteEmail = 'webdeveloper030303@gmail.com';
		$settings = Setting::first();
		if(isset($settings->email_one) && !is_null($settings->email_one)){
			$siteEmail = $settings->email_one;
		}
		return $siteEmail;
	}

    public static function siteEmailTwo(){
		$siteEmailTwo = 'webdeveloper030303@gmail.com';
		$settings = Setting::first();
		if(isset($settings->email_two) && !is_null($settings->email_two)){
			$siteEmailTwo = $settings->email_two;
		}
		return $siteEmailTwo;
	}

    public static function siteFacebookLink(){
		$siteFacebookLink = 'https://facebook.com';
		$settings = Setting::first();
		if(isset($settings->facebook_link) && !is_null($settings->facebook_link)){
			$siteFacebookLink = $settings->facebook_link;
		}
		return $siteFacebookLink;
	}

    public static function siteTwitterLink(){
		$siteTwitterLink = 'https://twitter.com';
		$settings = Setting::first();
		if(isset($settings->twitter_link) && !is_null($settings->twitter_link)){
			$siteTwitterLink = $settings->twitter_link;
		}
		return $siteTwitterLink;
	}

    public static function siteInstagramLink(){
		$siteInstagramLink = 'https://instagram.com';
		$settings = Setting::first();
		if(isset($settings->instagram_link) && !is_null($settings->instagram_link)){
			$siteInstagramLink = $settings->instagram_link;
		}
		return $siteInstagramLink;
	}

    public static function siteYoutubeLink(){
		$siteYoutubeLink = 'https://instagram.com';
		$settings = Setting::first();
		if(isset($settings->youtube_link) && !is_null($settings->youtube_link)){
			$siteYoutubeLink = $settings->youtube_link;
		}
		return $siteYoutubeLink;
	}

    public static function siteLinkedInLink(){
		$siteYoutubeLink = 'https://linkedin.com/';
		$settings = Setting::first();
		if(isset($settings->linkedin_link) && !is_null($settings->linkedin_link)){
			$siteYoutubeLink = $settings->linkedin_link;
		}
		return $siteYoutubeLink;
	}

	public static function uploadImage($request,$field_name)
    {
        $file1 = $request->file($field_name);
        $filename1 = Str::uuid().'.'.$file1->getClientOriginalExtension();
        $file1->move(public_path("uploads/".date('Y')."/".date('m')."/"), $filename1);
        $path1 = "uploads/".date('Y')."/".date('m')."/" . $filename1;
        return $path1;
    }

	public static function uploadMultipleImages($request,$field_name)
    {
		$images = array();
		if($files = $request->file($field_name)){
			foreach($files as $file){
				$name = Str::uuid().'.'.$file->getClientOriginalName();
				$file->move(public_path("uploads/".date('Y')."/".date('m')."/"),$name);
				$final_path = "uploads/".date('Y')."/".date('m')."/" . $name;
				$images[] = $final_path;
			}
		}
		return $images;
	}

	public static function createCityRideTypeCombinations()
	{
		$city_lists = City::where('city_status',1)->get()->pluck('id','id')->toArray();
        $trip_types = [1,2];
        $city_lists2 = City::where('city_status',1)->get()->pluck('id','id')->toArray();
        $car_type_lists = CarType::where('type_status',1)->get()->pluck('id','id')->toArray();
        $combinations = Helper::combinations([$car_type_lists,$trip_types,$city_lists,$city_lists2]);
		$result = [];
		if(count($combinations) > 0){
			foreach($combinations as $combination){
				$ins['car_type_id'] = $combination[0];
				$ins['ride_type'] = $combination[1];
				$from_city = City::where('id',$combination[2])->where('city_status',1)->first(['state_id','id']);
				if(!is_null($from_city)){
					$ins['from_state_id'] = $from_city->state_id;
					$ins['from_city_id'] = $from_city->id;
				}
				$destination_city = City::where('id',$combination[3])->where('city_status',1)->first(['state_id','id']);
				if(!is_null($destination_city)){
					$ins['to_state_id'] = $destination_city->state_id;
					$ins['to_city_id'] = $destination_city->id;
				}
				$ins['created_by'] = auth()->guard('admin')->user()->id;
				$ins['updated_by'] = auth()->guard('admin')->user()->id;
				$ins['price_status'] = 1;
				if(!RidePrice::where($ins)->exists()){
					$result[] = RidePrice::create($ins);
				}
			}
		}
		return $result;
	}

	public static function combinations($arrays, $i = 0) {
        if (!isset($arrays[$i])) {
            return array();
        }
        if ($i == count($arrays) - 1) {
            return $arrays[$i];
        }
        // get combinations from subsequent arrays
        $tmp = Helper::combinations($arrays, $i + 1);
        $result = array();
        // concat each array from tmp with each element from $arrays[$i]
        foreach ($arrays[$i] as $v) {
            foreach ($tmp as $t) {
                $result[] = is_array($t) ? 
                    array_merge(array($v), $t) :
                    array($v, $t);
            }
        }
        return $result;
    }

	public static function getTimeSlots()
	{
		$time_slots = [
			1 => 'Morning',
			2 => 'Afternoon',
			3 => 'Evening',
			4 => 'Night',
		];
		return $time_slots;
	}

	public static function getRideTypes()
	{
		$ride_types = [
			1 => 'One Way Ride',
			2 => 'Round Way Trip',
		];
		return $ride_types;
	}

	public static function getDistanceAndTime(string $origin, string $destination)
    {
        $apiKey = env('GOOGLE_MAP_API','AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0');

        $response = Http::get('https://maps.googleapis.com/maps/api/distancematrix/json', [
            'origins' => $origin,
            'destinations' => $destination,
            'key' => $apiKey,
            'mode' => 'driving',
            'units' => 'metric', // returns distance in meters
            'language' => 'en',
        ]);

        $data = $response->json();

        if (
            isset($data['rows'][0]['elements'][0]['status']) &&
            $data['rows'][0]['elements'][0]['status'] === 'OK'
        ) {
            $distanceMeters = $data['rows'][0]['elements'][0]['distance']['value'];
            $durationSeconds = $data['rows'][0]['elements'][0]['duration']['value'];

            return [
                'distance_km' => round($distanceMeters / 1000, 2), // numeric km
                'duration_minutes' => round($durationSeconds / 60), // numeric minutes
                'duration_meters' => $distanceMeters, // numeric minutes
                'duration_seconds' => $durationSeconds, // numeric minutes
            ];
        }

        return null;
    }
	
	public static function getVendorWalletBalance()
	{
		$wallet_balance = 0;
		$wallet = VendorWallet::where('vendor_id', Auth::guard('vendor')->user()->id)->first();
		if(!is_null($wallet)){
			$wallet_balance = $wallet->balance;
		}
		return $wallet_balance;
	}
}