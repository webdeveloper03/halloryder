<?php

namespace App\Imports;

use App\Models\RidePrice;
use App\Models\CarType;
use App\Models\City;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Session;
use Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\WithStartRow;

class RidePricesImport implements ToCollection, WithStartRow
{
    /**
    * @param array $request
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function  __construct($request)
    {
        $this->post_request = $request;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function collection(Collection $rows)
    {
        try 
        {
            foreach ($rows as $row){
                if(isset($row[1]) && !empty($row[1]) && !is_null($row[1])){
                    if(isset($row[3]) && !empty($row[3]) && !is_null($row[3])){
                        if($row[3] == 'Shared'){
                            $upd['ride_type'] = 1;
                        }elseif($row[3] == 'One Way Ride'){
                            $upd['ride_type'] = 2;
                        }elseif($row[3] == 'Round Trip'){
                            $upd['ride_type'] = 3;
                        }
                    }
                    if(isset($row[4]) && !empty($row[4]) && !is_null($row[4])){
                        $upd['ride_duration'] = $row[4];
                    }
                    if(isset($row[7]) && !empty($row[7]) && !is_null($row[7])){
                        $upd['strike_price'] = $row[7];
                    }
                    if(isset($row[8]) && !empty($row[8]) && !is_null($row[8])){
                        $upd['sale_price'] = $row[8];
                    }
                    $whr['id'] = $row[1];
                    if( 
                        !empty($upd['from_city_id']) && !is_null($upd['from_city_id']) 
                        && !empty($upd['to_city_id']) && !is_null($upd['to_city_id']) 
                        && !empty($upd['ride_type']) && !is_null($upd['ride_type']) 
                        && !empty($upd['car_type_id']) && !is_null($upd['car_type_id']) 
                    ){
                        RidePrice::where($whr)->update($upd);
                    }
                }else{
                    if(isset($row[3]) && !empty($row[3]) && !is_null($row[3])){
                        if($row[3] == 'Shared'){
                            $ins['ride_type'] = 1;
                            $whr_ins['ride_type'] = 1;
                        }elseif($row[3] == 'One Way Ride'){
                            $ins['ride_type'] = 2;
                            $whr_ins['ride_type'] = 2;
                        }elseif($row[3] == 'Round Trip'){
                            $ins['ride_type'] = 3;
                            $whr_ins['ride_type'] = 3;
                        }
                    }
                    if(isset($row[4]) && !empty($row[4]) && !is_null($row[4])){
                        $ins['ride_duration'] = $row[4];
                    }
                    if(isset($row[7]) && !empty($row[7]) && !is_null($row[7])){
                        $ins['strike_price'] = $row[7];
                    }
                    if(isset($row[8]) && !empty($row[8]) && !is_null($row[8])){
                        $ins['sale_price'] = $row[8];
                    }
                    RidePrice::updateOrCreate($whr_ins,$ins);
                }
            }
            Session::flash('success','Price updated successfully');
        } catch (Exception $e) {
            Session::flash('error','Oops something went wrong');
        }
    }

    public function startRow(): int
    {
        return 3;
    }
}
