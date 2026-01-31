@extends('layouts.vendor.app')
@section('css')
<style>
    pre {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        padding: 15px;
        line-height: 20px;
        font-size: 15px;
        overflow-x: auto;
    }
</style>
@endsection
@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">API Key & Settings</h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="{{ @route('vendor.dashboard-page') }}">
                    <i class="flaticon-home"></i>
                </a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                API Key & Settings
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">API Key & Settings</a>
            </li>
        </ul>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h4 class="card-title w-100">API Key</h4>
                        <a href="{{ asset('Selfy Club Logistics API.postman_collection.json') }}" class="btn btn-primary btn-border btn-sm" download><img src="{{asset('assets/postman.png')}}" height="30" /> </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered yajra-datatable w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>API Key</th>
                                    <th>Created Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <span id="code1">{{ auth()->guard('vendor')->user()->vendor_api_key ?? 'NA' }}</span>
                                                <button class="btn btn-sm btn-info ml-3" onclick="copyCode('code1', this)">Copy API Key</button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ auth()->guard('vendor')->user()->vendor_api_date ?? 'NA' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h4 class="card-title w-100">Vehicle Type API</h4>
                    </div>
                </div>
                <div class="card-body">
                    <h2 class="mb-4">Example Request</h2>
                    <pre>
POST {{ URL::to('/') }}/api/vendor/vehicle-types
Content-Type: application/json
Authorization: Bearer {{ auth()->guard('vendor')->user()->vendor_api_key ?? '' }}
                    </pre>
                    <h2 class="mb-4">Success Response</h2>
                    <pre>
{
  "status": "success",
  "vehicle_types": [
      {
        "id": 1,
        "type": "Bike",
        "type_description": "Two wheeler",
        "created_at": "2023-08-01T10:00:00Z",
        "updated_at": "2023-08-01T10:00:00Z"
      },
      {
        "id": 2,
        "type": "Car",
        "type_description": "Four wheeler",
        "created_at": "2023-08-01T10:00:00Z",
        "updated_at": "2023-08-01T10:00:00Z"
      }
    ]
}
                    </pre>
                    <h2 class="mb-4">Failure Response</h2>
                    <pre>
{
  "status": "failed",
  "message": "No vehicle type available"
}
                    </pre>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h4 class="card-title w-100">Booking Type API</h4>
                    </div>
                </div>
                <div class="card-body">
                    <h2 class="mb-4">Example Request</h2>
                    <pre>
POST {{ URL::to('/') }}/api/vendor/booking-types
Content-Type: application/json
Authorization: Bearer {{ auth()->guard('vendor')->user()->vendor_api_key ?? '' }}
                    </pre>
                    <h2 class="mb-4">Success Response</h2>
                    <pre>
{
  "status": "success",
  "booking_types": [
      {
        "id": 1,
        "type": "Standard",
        "description": "Standard",
        "created_at": "2023-08-01T10:00:00Z",
        "updated_at": "2023-08-01T10:00:00Z"
      },
      {
        "id": 2,
        "type": "Express",
        "description": "Dedicated",
        "created_at": "2023-08-01T10:00:00Z",
        "updated_at": "2023-08-01T10:00:00Z"
      }
    ]
}
                    </pre>
                    <h2 class="mb-4">Failure Response</h2>
                    <pre>
{
  "status": "failed",
  "message": "No booking type available"
}
                    </pre>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h4 class="card-title w-100">Weight Slaps API</h4>
                    </div>
                </div>
                <div class="card-body">
                    <h2 class="mb-4">Example Request</h2>
                    <pre>
POST {{ URL::to('/') }}/api/vendor/weight-slaps
Content-Type: application/json
Authorization: Bearer {{ auth()->guard('vendor')->user()->vendor_api_key ?? '' }}
                    </pre>
                    <h2 class="mb-4">Success Response</h2>
                    <pre>
{
  "status": "success",
  "weight_slaps": [
      {
        "id": 1,
        "weight_range": "0-5kg",
        "created_at": "2023-08-01T10:00:00Z",
        "updated_at": "2023-08-01T10:00:00Z"
      },
      {
        "id": 2,
        "weight_range": "5-10kg",
        "created_at": "2023-08-01T10:00:00Z",
        "updated_at": "2023-08-01T10:00:00Z"
      }
    ]
}
                    </pre>
                    <h2 class="mb-4">Failure Response</h2>
                    <pre>
{
  "status": "failed",
  "message": "No weight slaps available"
}
                    </pre>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h4 class="card-title w-100">Check Price API</h4>
                    </div>
                </div>
                <div class="card-body">
                    <h2 class="mb-4">Example Request</h2>
                    <pre>
POST {{ URL::to('/') }}/api/vendor/check-price
Content-Type: application/json
Authorization: Bearer {{ auth()->guard('vendor')->user()->vendor_api_key ?? '' }}

{
    "pickup_time": "10:30 am",
    "vehicle_type": "1", // Vehicle Type ID
    "weight_slap": "1", // Weight Slap ID
    "booking_type": "1", // Booking Type ID
    "drop_location": "Gandhipuram, Tamil Nadu, India",
    "drop_lan": "76.9674075", // Drop Lan
    "drop_lat": "11.0175845",// Drop Lat
    "pickup_location": "Ondipudur, Tamil Nadu, India",
    "pickup_lan": "77.04901629999999", // Pickup Lan
    "pickup_lat": "11.0032861", // Pickup Lat
}
                    </pre>
                    <h2 class="mb-4">Success Response</h2>
                    <pre>
{
  "status": "success",
  "price_id": 1,
  "driver_found": true,
  "delivery_cost": 250,
  "currency": "INR"
}
                    </pre>
                    <h2 class="mb-4">Failure Response – No Delivery Boy Available</h2>
                    <pre>
{
  "status": "failed",
  "driver_found": false,
  "message": "No delivery boy available"
}
                    </pre>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h4 class="card-title w-100">Place Order API</h4>
                    </div>
                </div>
                <div class="card-body">
                    <h2 class="mb-4">Example Request</h2>
                    <pre>
POST {{ URL::to('/') }}/api/vendor/place-order
Content-Type: application/json
Authorization: Bearer {{ auth()->guard('vendor')->user()->vendor_api_key ?? '' }}

{
    "pickup_time": "06:30 pm",
    "vehicle_type": "3", // Vehicle Type ID
    "weight_slap": "2", // Weight Slap ID
    "booking_type": "1", // Booking Type ID
    "drop_location": "Gandhipuram, Tamil Nadu, India",
    "drop_lan": "76.9674075", // Drop Lan
    "drop_lat": "11.0175845",// Drop Lat
    "pickup_location": "Ondipudur, Tamil Nadu, India",
    "pickup_lan": "77.04901629999999", // Pickup Lan
    "pickup_lat": "11.0032861", // Pickup Lat
    "payment_method": "COD",
    "delivery_cost" : "56.85", // Delivery Cost from Check Price API
    "price_id": 1, // Price ID from Check Price API
    "parcel_description": "Electronics", // Description of the parcel
    "receiver_name": "Amit Kumar",
    "receiver_email": "amit@example.com",
    "receiver_phone": "9876543211",
    "sender_name": "John Smith",
    "sender_email": "john@example.com",
    "sender_phone": "9876543210"
}
                    </pre>
                    <h2 class="mb-4">Success Response</h2>
                    <pre>
{
  "status": "success",
  "booking_id": "ORD20250811001",
  "tracking_url": "{{ URL::to('/') }}/user/booking-history/view/3",
  "message": "Order placed successfully"
}
                    </pre>
                    <h2 class="mb-4">Insufficient Wallet Balance</h2>
                    <pre>
{
  "status": "failed",
  "message": "Insufficient wallet balance. Please top up your wallet."
}
                    </pre>
                    <h2 class="mb-4">Failure Response – No Delivery Boy Available</h2>
                    <pre>
{
  "status": "failed",
  "message": "No delivery boy available"
}
                    </pre>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        $('.yajra-datatable').DataTable();
    </script>
    <script>
  function copyCode(elementId, btn) {
    let text = document.getElementById(elementId).innerText;

    // Modern clipboard API
    navigator.clipboard.writeText(text).then(() => {
      btn.innerText = "Copied!";
      btn.classList.remove("btn-info");
      btn.classList.add("btn-success");

      setTimeout(() => {
        btn.innerText = "Copy API Key";
        btn.classList.remove("btn-success");
        btn.classList.add("btn-info");
      }, 1500);
    });
  }
</script>
@endsection
