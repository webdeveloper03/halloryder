<header class="tj-header">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-4 col-xs-12">
                <div>
                    <h1 style="margin-top:40px;">
                        <a href="{{@route('website.index-page')}}" style="text-decoration: none;">
                            {{-- <img src="{{URL::asset('assets/images/logo_1.png')}}" style="border-radius:10%;" height="80" /> --}}
                            {{Helper::siteName()}}
                        </a>
                    </h1>
                </div>
            </div>
            {{-- <div class="col-md-3 col-sm-4 col-xs-12">
                <div class="info_box">
                    <i class="fa fa-home"></i>
                    <div class="info_text">
                        <span class="info_title">Address</span>
                        <span>{{Helper::siteAddress()}}</span>
                    </div>
                </div>
            </div> --}}
            <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="info_box">
                    <i class="fa fa-envelope"></i>
                    <div class="info_text">
                        <span class="info_title">Email Us</span>
                        <span><a href="mailto:{{Helper::siteEmail()}}">{{Helper::siteEmail()}}</a></span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-xs-12">
                <div class="phone_info">
                    <div class="phone_icon">
                        <i class="fas fa-phone-volume"></i>
                    </div>
                    <div class="phone_text">
                        <span><a href="tel:{{Helper::sitePhoneNumber()}}">{{Helper::sitePhoneNumber()}}</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tj-nav-row">
        <div class="container">
            <div class="row">
                <div class="tj-nav-holder">
                    <nav class="navbar navbar-default"> 
                        <div class="navbar-header">
                          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#tj-navbar-collapse" aria-expanded="false"> 
                              <span class="sr-only">Menu</span>
                              <span class="icon-bar"></span> 
                              <span class="icon-bar"></span> 
                              <span class="icon-bar"></span>
                          </button>
                        </div>
                        <div class="collapse navbar-collapse" id="tj-navbar-collapse">
                            <ul class="nav navbar-nav">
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
                               @if(!Auth::check())
                                    <li class="book_btn">
                                        <a style="margin-right: 0px;" href="{{@route('user.login-page')}}">Login <i class="fa fa-user" aria-hidden="true"></i></a>
                                    </li>
                                    <li class="book_btn">
                                        <a style="margin-right: 0px;" href="{{@route('user.sign-up-page')}}">Sign Up <i class="fa fa-user" aria-hidden="true"></i></a>
                                    </li>
                                @else
                                    <li class="book_btn">
                                        <a style="margin-right: 0px;" href="{{@route('user.index-page')}}">Dashboard <i class="fa fa-user" aria-hidden="true"></i></a>
                                    </li>
                                @endif
                               @if(!Auth::guard('driver')->check())
                                    <li class="book_btn">
                                        <a style="margin-right: 0px;" href="{{@route('driver.sign-up-page')}}">Became a Driver <i class="fa fa-car" aria-hidden="true"></i></a>
                                    </li>
                                @else
                                    <li class="book_btn">
                                        <a style="margin-right: 0px;" href="{{@route('driver.index-page')}}">Dashboard <i class="fa fa-user" aria-hidden="true"></i></a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </nav>
                    <div class="book_btn">
                        <a href="{{@route('website.booking-page')}}">Book Now <i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>