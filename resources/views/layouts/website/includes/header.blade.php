<header class="bg-theme text-theme-white">
    <div class="container-fluid">
        <div class="row">
            <div class="col-auto">
                <a href="{{@route('website.index-page')}}" style="text-decoration: none;" class="m-0 h5 font-CD-Medium"><h1 class="m-0 h5 font-CD-Medium">{{Helper::siteName()}}</h1></a>
            </div>
            <div class="col-auto ms-auto">
                <a href="{{@route('website.booking-vehicle-page')}}" class="btn book-now @if(Auth::check()) mx-0 @endif">Book Now</a>
                @if(Auth::check())
                    <a href="{{@route('user.dashboard-page')}}" class="btn book-now">My Account</a>
                @endif
                <a href="#" class="sidebar-toggler">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M23 11H1C0.447715 11 0 11.4477 0 12C0 12.5523 0.447715 13 1 13H23C23.5523 13 24 12.5523 24 12C24 11.4477 23.5523 11 23 11Z" fill="white" />

                        <path d="M23 4H1C0.447715 4 0 4.44772 0 5C0 5.55228 0.447715 6 1 6H23C23.5523 6 24 5.55228 24 5C24 4.44772 23.5523 4 23 4Z" fill="white" />

                        <path d="M23 18H1C0.447715 18 0 18.4477 0 19C0 19.5523 0.447715 20 1 20H23C23.5523 20 24 19.5523 24 19C24 18.4477 23.5523 18 23 18Z" fill="white" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</header>
<div class="sidebar-overlay"></div>
<aside class="sidebar">
    <h1 class="h5 font-CD-Medium">{{Helper::siteName()}} <a href="#" class="fa fa-times text-decoration-none sidebar-toggler text-danger ms-auto"></a></h1>
    <ul class="list-unstyled">
        <li>
            <a href="{{@route('website.index-page')}}">Home</a>
        </li>
        <li>
            <a href="{{@route('website.about-us-page')}}">About Us</a>
        </li>
        <li>
            <a href="{{@route('website.blogs-page')}}">Blogs</a>
        </li>
        <li>
            <a href="{{@route('website.contact-us-page')}}">Contact Us</a>
        </li>
        <li>
            <a href="{{@route('website.booking-vehicle-page')}}">Book Now</a>
        </li>
        {{-- <li>
            <a href="{{@route('website.booking-fare-page')}}">Booking Fare</a>
        </li> --}}
        <li>
            <a href="{{@route('website.refund-policy-page')}}">Refund Policy</a>
        </li>
        <li>
            <a href="{{@route('website.privacy-policy-page')}}">Privacy Policy</a>
        </li>
        <li>
            <a href="{{@route('website.terms-conditions-page')}}">Terms and Conditions</a>
        </li>
        @if(!Auth::check())
            <li>
                <a href="{{@route('user.sign-up-page')}}">Sign Up</a>
            </li>
        @else
            <li>
                <a href="{{@route('user.dashboard-page')}}">My Account</a>
            </li>
        @endif
        @if(!Auth::guard('driver')->check())
            <li>
                <a href="{{@route('driver.sign-up-page')}}">Became A Driver</a>
            </li>
        @else
            <li>
                <a href="{{@route('driver.dashboard-page')}}">Became A Driver</a>
            </li>
        @endif
        @if(!Auth::guard('franchise')->check())
            <li>
                <a href="{{@route('franchise.sign-up-page')}}">Became A Franchise</a>
            </li>
        @else
            <li>
                <a href="{{@route('franchise.dashboard-page')}}">Became A Franchise</a>
            </li>
        @endif
        {{-- @if(!Auth::guard('vendor')->check())
            <li>
                <a href="{{@route('vendor.sign-up-page')}}">Became A Vendor</a>
            </li>
        @else
            <li>
                <a href="{{@route('vendor.dashboard-page')}}">Became A Vendor</a>
            </li>
        @endif --}}
    </ul>
</aside>