<ul class="nav nav-tabs" role="tablist">
    <li @if(in_array(Request::route()->getName(),['user.index-page','user.dashboard-page'])) class="active" @endif>
        <a href="{{@route('user.index-page')}}">
            <i class="far fa-user"></i> My Account
        </a>
    </li>
    <li @if(in_array(Request::route()->getName(),['user.change-password-page'])) class="active" @endif>
        <a href="{{@route('user.change-password-page')}}">
            <i class="far fa-user"></i> Change Password
        </a>
    </li>
    <li @if(in_array(Request::route()->getName(),['user.booking-history-page','user.booking-view-page'])) class="active" @endif>
        <a href="{{@route('user.booking-history-page')}}">
            <i class="far fa-chart-bar"></i> Booking History
        </a>
    </li>
    <li>
        <a href="{{@route('user.logout')}}">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </li>
</ul>