@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="latest-blogs pb-30px bg-theme-yellow min-vh-100 h-100 pt-30px">
    <div class="container-fluid">
        <div class="p-3 shadow-sm rounded mt-3" style="border:1px solid #000;">
            <div class="blog-text">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="bounceInLeft animated delay-2s">
                            <div class="tj-heading-style">
                                <h3>Privacy Policy</h3>
                            </div>
                
                            <p>Welcome to {{Helper::siteName()}}. We are committed to protecting your privacy and ensuring that your personal information is handled in a safe and responsible manner. This Privacy Policy outlines how we collect, use, and protect your information when you use our services.</p>

                            <h2>1. Information We Collect</h2>
                            <p>We may collect the following types of information:</p>
                            <ul>
                                <li><strong>Personal Information:</strong> Name, email address, phone number, and payment details.</li>
                                <li><strong>Trip Information:</strong> Pickup and drop-off locations, trip duration, and route information.</li>
                                <li><strong>Usage Information:</strong> Information about how you use our website and services.</li>
                                <li><strong>Technical Information:</strong> IP address, browser type, and operating system.</li>
                            </ul>
                    
                            <h2>2. How We Use Your Information</h2>
                            <p>We use your information to:</p>
                            <ul>
                                <li>Provide, operate, and maintain our services.</li>
                                <li>Process and manage your bookings.</li>
                                <li>Communicate with you, including sending booking confirmations and updates.</li>
                                <li>Improve and personalize our services.</li>
                                <li>Ensure the security of our services and prevent fraud.</li>
                                <li>Comply with legal obligations and protect our legal rights.</li>
                            </ul>
                    
                            <h2>3. Sharing Your Information</h2>
                            <p>We do not sell your personal information to third parties. We may share your information with:</p>
                            <ul>
                                <li><strong>Service Providers:</strong> Third-party vendors who help us provide our services.</li>
                                <li><strong>Legal Authorities:</strong> If required by law or to protect our rights and safety.</li>
                                <li><strong>Business Transfers:</strong> In connection with a merger, sale, or acquisition of our business.</li>
                            </ul>
                    
                            <h2>4. Data Security</h2>
                            <p>We take reasonable measures to protect your information from unauthorized access, use, or disclosure. However, no internet or email transmission is ever fully secure or error-free, so please take special care in deciding what information you send to us.</p>
                    
                            <h2>5. Your Rights</h2>
                            <p>You have the right to:</p>
                            <ul>
                                <li>Access and update your personal information.</li>
                                <li>Request the deletion of your personal information.</li>
                                <li>Opt-out of marketing communications.</li>
                                <li>Object to or restrict the processing of your information.</li>
                            </ul>
                    
                            <h2>6. Cookies</h2>
                            <p>We use cookies and similar technologies to collect usage information and improve our services. You can control the use of cookies through your browser settings.</p>
                    
                            <h2>7. Changes to This Privacy Policy</h2>
                            <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on our website. You are advised to review this Privacy Policy periodically for any changes.</p>
                    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection