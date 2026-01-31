<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;
use App\Models\CarType;
use App\Models\RidePrice;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Helper;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\RidePricesImport;

class RidePriceImportController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Pricing List';
        $data['states_list'] = State::where('state_status',1)->get();
        return view('admin/ride-prices/import',$data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'document' => 'required',
        ],[
            'document.required' => 'Please select the import document',
        ]);

        try 
        {
            Excel::import(new RidePricesImport($request),$request->file('document'));
            return redirect()->route('admin.ride-prices-index-page');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
