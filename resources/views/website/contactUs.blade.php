@extends('layouts/website/app')
@section('content')
<section class="hero-section">
    <div class="container-fluid px-0">
        <img src="{{asset('assets/img/hero-background.png')}}" alt="" class="img-fluid" />
    </div>
</section>
<section class="latest-blogs pb-30px bg-theme-yellow min-vh-100 h-100 pt-30px">
    <div class="container-fluid">
        <h2 class="text-capitalize font-21px font-CD-Medium lh-26px mb-3">Send Us Message</h2>
        <div class="p-3 shadow-sm rounded mt-3" style="border:1px solid #000;">
            <div class="blog-text">
                <form class="contact-form" action="{{@route('website.send-contact-request')}}" enctype="multipart/form-data"   method="POST" id="contact-form">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label mb-1">Name</label>
                        <input type="text" class="form-control bg-transparent border border-dark" name="name" required data-msg-required="Please enter the name" required data-msg-required="Please enter the name" placeholder="Enter Name">
                        @error('name')
                            <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-1">Email</label>
                        <input type="email" class="form-control bg-transparent border border-dark" id="email" name="email" placeholder="Email" required data-msg-required="Please enter the email" />
                        @error('email')
                            <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-1">Subject</label>
                        <input type="text" name="subject" class="form-control bg-transparent border border-dark" required data-msg-required="Please enter the subject" placeholder="Enter Subject">
                        @error('subject')
                            <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-1">Address</label>
                        <textarea name="message" id="message" class="form-control bg-transparent border border-dark" required data-msg-required="Please enter the message" placeholder="Enter Address">{{old('message')}}</textarea>
                        @error('message')
                            <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <button type="submit" class="btn w-100 text-white font-21px save-btn" id="frm_submit_btn" style="background-color: #6c63ff;font-weight: 500;padding: 12px;border-radius: 6px;">
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
    <section class="pt-30px bg-theme-yellow">
        <div class="container-fluid">
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Contact Us</h3>
            <div class="p-3 shadow-sm rounded mb-3" style="border: 1px solid #000;">
                <div class="d-flex align-items-start mb-3">
                    <span class="me-2">📞</span>
                    <p class="mb-0"><strong>Phone&nbsp;:&nbsp;</strong> <a href="tel:{{Helper::sitePhoneNumber()}}">{{Helper::sitePhoneNumber()}}</a></p>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <span class="me-2">📧</span>
                    <p class="mb-0"><strong>Email&nbsp;:&nbsp;</strong> <a href="mailto:{{Helper::siteEmail()}}">{{Helper::siteEmail()}}</a></p>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <span class="me-2">📍</span>
                    <p class="mb-0"><strong>Address&nbsp;:&nbsp;</strong> {{Helper::siteAddress()}}</p>
                </div>
            </div>
            <h3 class="text-capitalize font-21px font-CD-Medium lh-26px mb-9px">Follow Us</h3>
            <div class="d-flex gap-3">
                <a href="{{Helper::siteFacebookLink()}}" target="_blank" class="text-primary fs-4"><i class="fab fa-facebook-square"></i></a>
                <a href="{{Helper::siteTwitterLink()}}" target="_blank" class="text-info fs-4"><i class="fab fa-twitter"></i></a>
                <a href="{{Helper::siteInstagramLink()}}" target="_blank" class="text-success fs-4"><i class="fab fa-instagram"></i></a>
                <a href="{{Helper::siteLinkedInLink()}}" target="_blank" class="text-primary fs-4"><i class="fab fa-linkedin"></i></a>
                <a href="{{Helper::siteYoutubeLink()}}" target="_blank" class="text-danger fs-4"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </section>
</section>
@endsection
@section('script')
<script>
    $('#contact-form').validate({
        errorElement: 'span',
        errorClass : 'text-danger',
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            $("#frm_submit_btn").attr("disabled", true);
            $("#frm_submit_btn").text("Loading...");
            form.submit();
        }
    });
</script>
@endsection