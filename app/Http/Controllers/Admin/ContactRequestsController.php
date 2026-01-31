<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactRequest;
use Auth;
use DataTables;
use Carbon\Carbon;

class ContactRequestsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ContactRequest::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('name', function($row){ 
                    $name = 'NA';
                    if(isset($row->name) && !is_null($row->name) && !empty($row->name)){
                        $name = $row->name;
                    }
                    return $name;
                })
                ->editColumn('subject', function($row){ 
                    $subject = 'NA';
                    if(isset($row->subject) && !is_null($row->subject) && !empty($row->subject)){
                        $subject = $row->subject;
                    }
                    return $subject;
                })
                ->editColumn('phone_number', function($row){ 
                    $phone_number = 'NA';
                    if(isset($row->phone_number) && !is_null($row->phone_number) && !empty($row->phone_number)){
                        $phone_number = $row->phone_number;
                    }
                    return $phone_number;
                })
                ->editColumn('email', function($row){ 
                    $email = 'NA';
                    if(isset($row->email) && !is_null($row->email) && !empty($row->email)){
                        $email = $row->email;
                    }
                    return $email;
                })
                ->editColumn('message', function($row){ 
                    $message = 'NA';
                    if(isset($row->message) && !is_null($row->message) && !empty($row->message)){
                        $message = $row->message;
                    }
                    return $message;
                })
                ->make(true);
        }
        $data['title'] = 'Contact Request List';
        return view('admin.contact-requests.index', $data);
    }
}