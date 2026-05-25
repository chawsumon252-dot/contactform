@extends('master')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- the 2 lines below is needed -->
    <link href="fcf-assets/css/fcf.default.css" rel="stylesheet">
    <link href="fcf-assets/css/fcf.default-custom.css" rel="stylesheet">

    <title>Contact Form</title>
</head>
<body>

    <!-- the lines below are needed -->
    <div class="fcf-body">
        <div class="fcf-form-wrap">
             <h3>Contact Form</h3>
            <div id="fcf-form">
                <form class="fcf-form-class" method="post" action="/contact_create">
                    @csrf
                    <div class="fcf-field">
                        <label for="name" class="fcf-label has-text-weight-normal">Your name</label>
                        <div class="fcf-control">
                            <input type="text" name="name" id="Name" class="fcf-input is-full-width" maxlength="60"
                                data-validate-field="Name">
                        </div>
                    </div>
                    <div class="fcf-field">
                        <label for="email" class="fcf-label has-text-weight-normal">Your email address</label>
                        <div class="fcf-control">
                            <input type="email" name="email" id="Email" class="fcf-input is-full-width" maxlength="100"
                                data-validate-field="Email">
                        </div>
                    </div>
                    <div class="fcf-field">
                        <label for="phone" class="fcf-label has-text-weight-normal">Your phone number (optional)</label>
                        <div class="fcf-control">
                            <input type="text" name="phone" id="Phone" class="fcf-input is-full-width" maxlength="30"
                                data-validate-field="Phone">
                        </div>
                    </div>
                    <div class="fcf-field">
                        <label for="message" class="fcf-label has-text-weight-normal">Your message</label>
                        <div class="fcf-control">
                            <textarea name="message" id="message" class="fcf-textarea" maxlength="3000" rows="5"
                                data-validate-field="Message"></textarea>
                        </div>
                    </div>

                    <div class="fcf-field">
                        <div class="fcf-buttons">
                            <button  type="submit" >Submit
                                </button>

                        </div>
                    </div>
                    <!-- You MUST retain the attribution below -->

                </form>
            </div>
            <div id="fcf-thank-you" style="display:none">
                <!-- Thank you message goes below -->
                <p>Thanks for contacting us, we will get back in touch with you soon.</p>
                <!-- Thank you message goes above -->
            </div>
        </div>
    </div>
    {{-- <script src="fcf-assets/js/lang/fcf.en.js"></script>
    <script src="fcf-assets/js/fcf.just-validate.min.js"></script>
    <script src="fcf-assets/js/fcf.form.js"></script> --}}
    <!-- the lines above are needed -->
</body>
</html>
@endsection
