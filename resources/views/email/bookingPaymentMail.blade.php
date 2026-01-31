<!doctype html>
<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
@media only screen and (max-width: 620px) {
  table.body h1 {
    font-size: 28px !important;
    margin-bottom: 10px !important;
  }

  table.body p,
table.body ul,
table.body ol,
table.body td,
table.body span,
table.body a {
    font-size: 16px !important;
  }

  table.body .wrapper,
table.body .article {
    padding: 10px !important;
  }

  table.body .content {
    padding: 0 !important;
  }

  table.body .container {
    padding: 0 !important;
    width: 100% !important;
  }

  table.body .main {
    border-left-width: 0 !important;
    border-radius: 0 !important;
    border-right-width: 0 !important;
  }

  table.body .btn table {
    width: 100% !important;
  }

  table.body .btn a {
    width: 100% !important;
  }

  table.body .img-responsive {
    height: auto !important;
    max-width: 100% !important;
    width: auto !important;
  }
}
@media all {
  .ExternalClass {
    width: 100%;
  }

  .ExternalClass,
.ExternalClass p,
.ExternalClass span,
.ExternalClass font,
.ExternalClass td,
.ExternalClass div {
    line-height: 100%;
  }

  .apple-link a {
    color: inherit !important;
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    text-decoration: none !important;
  }

  #MessageViewBody a {
    color: inherit;
    text-decoration: none;
    font-size: inherit;
    font-family: inherit;
    font-weight: inherit;
    line-height: inherit;
  }

  .btn-primary table td:hover {
    background-color: #34495e !important;
  }

  .btn-primary a:hover {
    background-color: #34495e !important;
    border-color: #34495e !important;
  }
}

.payment_table td, th {
  border: 0.1px solid black;
}

.payment_table {
  border-collapse: collapse;
  width: 100%;
}

.payment_table table td {
  height: 50px;
  padding: 5px;
  margin: 2px;
  vertical-align: middle;
}
</style>
<?php 
$ride_details = null;
if(isset($details['ride']['ride_details']['ride_details']) && !is_null($details['ride']['ride_details']['ride_details'])){
    $ride_details = $details['ride']['ride_details']['ride_details'];
}
?>
  </head>
  <body style="background-color: #f6f6f6; font-family: sans-serif; -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.4; margin: 0; padding: 0; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="body" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #f6f6f6; width: 100%;" width="100%" bgcolor="#f6f6f6">
      <tr>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">&nbsp;</td>
        <td class="container" style="font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; max-width: 580px; padding: 10px; width: 580px; margin: 0 auto;" width="580" valign="top">
          <div class="content" style="box-sizing: border-box; display: block; margin: 0 auto; max-width: 580px; padding: 10px;">

            <!-- START CENTERED WHITE CONTAINER -->
            <table role="presentation" class="main" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #ffffff; border-radius: 3px; width: 100%;" width="100%">

              <!-- START MAIN CONTENT AREA -->
              <tr>
                <td class="wrapper" style="font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; padding: 20px;" valign="top">
                  <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
                    <tr>
                      <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">
                        @if(isset($details['name']) && !is_null($details['name']))
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Hi {{ $details['name'] }},</p>
                        @endif
                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Your booking has been successfully created.</p>
                        @if(isset($details['order_title']) && !is_null($details['order_title']))
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">{{$details['order_title']}}</p>
                        @endif
                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Please check the ride details:</p>
                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 20px;">
                            <table align="center" border="0" class="payment_table" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" valign="top" style="font-size:0;">
                                        <div style="display:inline-block; vertical-align:top; width:100%;">
                                            <table align="left" border="0" cellpadding="0" cellspacing="0" width="100%">
                                                <tr>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Ride ID
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($ride_details['ride_uid']) && !is_null($ride_details['ride_uid']))
                                                            {{$ride_details['ride_uid']}}
                                                            @else
                                                            NA
                                                        @endif  
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Ride Date
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($details['ride']['date']) && !is_null($details['ride']['date']))
                                                            {{$details['ride']['date']}}
                                                            @else
                                                            NA
                                                        @endif
                                                    </td>
                                                </tr>
                                                @if(isset($details['ride']['ride_start_otp']) && !is_null($details['ride']['ride_start_otp']))
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Ride Start OTP
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($details['ride']['ride_start_otp']) && !is_null($details['ride']['ride_start_otp']))
                                                            {{$details['ride']['ride_start_otp']}}
                                                        @endif
                                                    </td>
                                                @endif
                                                @if(isset($details['ride']['ride_end_otp']) && !is_null($details['ride']['ride_end_otp']))
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Ride End OTP
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($details['ride']['ride_end_otp']) && !is_null($details['ride']['ride_end_otp']))
                                                            {{$details['ride']['ride_end_otp']}}
                                                        @endif
                                                    </td>
                                                @endif
                                                <tr>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Ride Status
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($ride_details['status']) && !is_null($ride_details['status']))
                                                            @if($ride_details['status'] == 1)
                                                            Ride Confirmed
                                                            @elseif($ride_details['status'] == 2)
                                                            Ride Started
                                                            @elseif($ride_details['status'] == 3)
                                                            Ride Completed
                                                            @elseif($ride_details['status'] == 4)
                                                            Ride Cancelled By User
                                                            @elseif($ride_details['status'] == 5)
                                                            Ride Cancelled By Driver
                                                            @else
                                                                NA
                                                            @endif
                                                        @else
                                                            NA
                                                        @endif
                                                    </td>
                                                </tr>
                                                <?php 
                                                $payment_details = null;
                                                if(isset($details['payment_details']) && !is_null($details['payment_details'])){
                                                    $payment_details = $details['payment_details'];
                                                }
                                                ?>
                                                <tr>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Payment Status
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($payment_details['payment_status']) && !is_null($payment_details['payment_status']))
                                                            @if($payment_details['payment_status'] == 1)
                                                                Payment Success
                                                            @elseif($payment_details['payment_status'] == 2)
                                                                Payment Pending
                                                            @elseif($payment_details['payment_status'] == 3)
                                                                Payment Cancelled
                                                            @elseif($payment_details['payment_status'] == 4)
                                                                Payment Failed
                                                            @else
                                                                NA
                                                            @endif
                                                        @else
                                                            NA
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Total Amount
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($payment_details['total_amount']) && !is_null($payment_details['total_amount']))
                                                            ₹ {{$payment_details['total_amount']}}
                                                        @else
                                                            NA
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Paid Amount
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($payment_details['paid_amount']) && !is_null($payment_details['paid_amount']))
                                                            ₹ {{$payment_details['paid_amount']}}
                                                        @else
                                                            NA
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Payment Method
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($payment_details['payment_method']) && !is_null($payment_details['payment_method']))
                                                            {{$payment_details['payment_method']}}
                                                        @else
                                                            NA
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: bold; line-height: 24px;">
                                                        Reference ID
                                                    </td>
                                                    <td align="left" valign="top" style="font-family: sans-serif;font-size: 14px; font-weight: 400; line-height: 24px;">
                                                        @if(isset($payment_details['reference_id']) && !is_null($payment_details['reference_id']))
                                                            {{$payment_details['reference_id']}}
                                                        @else
                                                            NA
                                                        @endif
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </p>
                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;font-weight: bold;">Thanks & Regards.</p>
                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;font-weight: bold;">Team - {{ config('app.name', 'Laravel') }}</p>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>

            <!-- END MAIN CONTENT AREA -->
            </table>
            <!-- END CENTERED WHITE CONTAINER -->
          </div>
        </td>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">&nbsp;</td>
      </tr>
    </table>
  </body>
</html>