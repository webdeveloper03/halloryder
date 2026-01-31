<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RidePrice;
use App\Models\Ride;
use App\Models\RidePayment;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\ContactRequest;
use App\Models\CarType;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Validator;
use Mail;
use Helper;
use App\Mail\ContactRequestMail;
use Illuminate\Support\Facades\Http;

class WebsiteController extends Controller
{
    public function index(Request $request)
    {
        $data['blog_lists'] = Blog::where('blog_status',1)->latest()->paginate(3);
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'Home';
        return view('website/index',$data);
    }

    public function aboutUs(Request $request)
    {
        $data['testimonials'] = Testimonial::where('testimonial_status',1)->get();
        $data['title'] = 'About Us';
        return view('website/aboutUs',$data);
    }

    public function contactUs(Request $request)
    {
        $data['title'] = 'Contact Us';
        return view('website/contactUs',$data);
    }
    
    public function blogs(Request $request)
    {
        $data['blog_lists'] = Blog::where('blog_status',1)->paginate(3);
        $data['category_lists'] = BlogCategory::where('category_status',1)->get();
        $data['title'] = 'Blogs';
        return view('website/blogs',$data);
    }

    public function blogCategory(Request $request,$slug)
    {
        $category = BlogCategory::where('category_slug',$slug)->first();
        if(is_null($category)){
            return redirect()->route('website.index-page')->with('error','Category not found');
        }
        $data['blog_lists'] = Blog::where('blog_status',1)->where('category_id',$category->id)->paginate(3);
        $data['category_lists'] = BlogCategory::where('category_status',1)->get();
        $data['title'] = 'Blog Category';
        return view('website/blogCategory',$data);
    }

    public function blogDetails(Request $request,$slug)
    {
        $data['blog'] = Blog::where('blog_slug',$slug)->first();
        if(is_null($data['blog'])){
            return redirect()->route('website.index-page')->with('error','Blog not found');
        }
        $data['latest_blog_lists'] = Blog::where('blog_status',1)->get();
        $data['category_lists'] = BlogCategory::where('category_status',1)->get();
        $data['title'] = 'Blog Details';
        return view('website/blogDetails',$data);
    }

    public function sendContactRequest(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'subject' => 'required',
            'message' => 'required',
            'email' => 'required|email',
        ],[
            'name.required' => 'Please enter the name',
            'subject.required' => 'Please enter the subject',
            'message.required' => 'Please enter the message',
            'email.required' => 'Please enter the email address',
            'email.email' => 'Please enter the valid email address',
        ]);

        try 
        {
            $data['name'] = $request->name;
            $data['subject'] = $request->subject;
            $data['email'] = $request->email;
            $data['comments'] = $request->message;
            $to = Helper::siteEmail();
            $contact_req = new ContactRequest;
            $contact_req->name = $request->name;
            $contact_req->subject = $request->subject;
            $contact_req->message = $request->message;
            $contact_req->email = $request->email;
            $contact_req->save();
            // Mail::to($to)->send(new ContactRequestMail($data));
            return redirect()->back()->with('success',"Contact request sent successfully");
        } catch (Exception $e) {
            return redirect()->back()->with('error',"Oops something went wrong");
        }
    }

    public function refundPolicy(Request $request)
    {
        $data['title'] = 'Refund Policy';
        return view('website/refundPolicy',$data);
    }

    public function privacyPolicy(Request $request)
    {
        $data['title'] = 'Privacy Policy';
        return view('website/privacyPolicy',$data);
    }

    public function termsConditions(Request $request)
    {
        $data['title'] = 'Terms and Conditions';
        return view('website/termsConditions',$data);
    }

    public function getLocation()
    {
        $apiKey = 'AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0';
        $origin = 'Ondiputhr Coimbatore, India';
        $destination = 'Kannampalayam Coimbatore, India';
        
        $response = Http::get('https://maps.googleapis.com/maps/api/distancematrix/json', [
            'origins' => $origin,
            'destinations' => $destination,
            'key' => $apiKey,
            'mode' => 'driving',
            'language' => 'en',
            'units' => 'metric'
        ]);

        $data = $response->json();

        if (isset($data['rows'][0]['elements'][0]['status']) && $data['rows'][0]['elements'][0]['status'] == 'OK') {
            return [
                'distance_text' => $data['rows'][0]['elements'][0]['distance']['text'], // e.g. "13.7 km"
                'distance_value' => $data['rows'][0]['elements'][0]['distance']['value'], // in meters
                'duration_text' => $data['rows'][0]['elements'][0]['duration']['text'], // e.g. "22 mins"
                'duration_value' => $data['rows'][0]['elements'][0]['duration']['value'], // in seconds
            ];
        }
    }
    
    public function bookingFare(Request $request)
    {
        $data['ride_prices'] = RidePrice::where('price_status',1)->get();
        $data['title'] = 'Booking Fare';
        return view('website/bookingFare',$data);
    }
}
