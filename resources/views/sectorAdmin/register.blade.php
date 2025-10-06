<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
 <title>Harvesting Management Certication System </title>
 <link rel="icon" type="image/x-icon" href="{{asset('assets/assets/img/jp.PNG')}}"/>
 <link href="{{asset('assets/assets/css/loader.css')}}" rel="stylesheet" type="text/css" />
 <script src="{{asset('assets/assets/js/loader.js')}}"></script>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">
    <link href="{{asset('assets/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('assets/assets/css/plugins.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('assets/assets/css/authentication/form-2.css')}}" rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/assets/css/forms/theme-checkbox-radio.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/assets/css/forms/switches.css')}}">
</head>
<body class="form">

<div class="form-container outer">
 <div class="form-form">
     <div class="form-form-wrap">
         <div class="form-container">
             <div class="form-content">

                 <h1 class="">Register</h1>
                 <p class="signup-link register">Already have an account? <a href="{{ 'admin.login' }}">Log in</a></p>

                  <form method="POST" action="{{ route('admin.create') }}" class="text-left">
                   @if(Session::get('success'))
                   <div class="alert alert-success">
                    {{ Session::get('success') }}
                   </div>
                   @endif

                   @if(Session::get('fail'))
                   <div class="alert alert-danger">
                    {{ Session::get('fail') }}
                   </div>
                   @endif

                   @csrf
                     <div class="form">

                         <div id="username-field" class="field-wrapper input">
                             <label for="username">USERNAME</label>
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                             <input id="username"  type="text" class="form-control @error('name') is-invalid @enderror"  placeholder="Username" name="name" value="{{ old('name') }}" required >
                             @error('name')
                             <span class="invalid-feedback" role="alert">
                              <strong>{{$message.old('name')}}</strong>
                             </span>
                             @enderror
                         </div>
                         <div id="username-field" class="field-wrapper input">
                            <label for="username">Province</label>
                                <select class="form-control basic forest_province" name='farest_province'
                                    id='province'>
                                    <option selected="selected">..Choose Province..
                                    </option>
                                </select>
                        </div>
                         <div id="email-field" class="field-wrapper input">
                             <label for="email">EMAIL</label>
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-at-sign register"><circle cx="12" cy="12" r="4"></circle><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path></svg>
                             <input id="email" name="email" type="text" class="form-control @error('email') is-invalid @enderror" placeholder="Email"   value="{{ old('email') }}" >
                             @error('email')
                             <span class="invalid-feedback" role="alert">
                              <strong>{{$message.old('email')}}</strong>
                             </span>
                             @enderror
                            </div>

                         <div id="password-field" class="field-wrapper input mb-2">
                             <div class="d-flex justify-content-between">
                                 <label for="password">PASSWORD</label>
                                 <a href="auth_pass_recovery_boxed.html" class="forgot-pass-link">Forgot Password?</a>
                             </div>
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                             <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror "  placeholder="Password" value="{{ old('password') }}" >
                             @error('password')
                             <span class="invalid-feedback" role="alert">
                              <strong>{{$message.old('password')}}</strong>
                             </span>
                             @enderror
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-password" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                             <div class="d-flex justify-content-between">
                              <label for="password">CONFIRM PASSWORD</label>
                              <a href="#" class="forgot-pass-link">Forgot Password?</a>
                          </div>
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                          <input id="password" name="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror " placeholder="Password" value="{{ old('password-confirmation') }}" >
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="toggle-password" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                         </div>
                         <div class="field-wrapper terms_condition">
                          <div class="form-check pl-0">
                           <div class="custom-control custom-checkbox checkbox-success">
                               <input type="checkbox" class="custom-control-input" id="invalidCheck" required>
                               <label class="custom-control-label" for="invalidCheck">Agree to terms and
                                   conditions</label>
                               <div class="invalid-feedback">
                                   You must agree before submitting.
                               </div>
                           </div>
                       </div>

                         </div>

                         <div class="d-sm-flex justify-content-between">
                             <div class="field-wrapper">
                                 <button type="submit" class="btn btn-primary" value="">Get Started!</button>
                             </div>
                         </div>
                     </div>
                 </form>

             </div>
         </div>
     </div>
 </div>
</div>
<script src="{{asset('assets/assets/js/authentication/form-2.js')}}"></script>
<script src="{{asset('assets/assets/js/libs/jquery-3.1.1.min.js')}}"></script>
    <script src="{{asset('assets/bootstrap/js/popper.min.js')}}"></script>
    <script src="{{asset('assets/bootstrap/js/bootstrap.min.js')}}"></script>
    <!--  END CUSTOM SCRIPTS FILE  -->
    <script src="{{ asset('assets/jquery-3.6.0.min.js') }}"></script>
    <script>
        const settings = {
            "async": true,
            "crossDomain": true,
            "url": "https://rwanda.p.rapidapi.com/provinces",
            "method": "GET",
            "headers": {
                "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
                "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
            }
        };

        $.ajax(settings).done(function(response) {
            var dd = response.data;
            $.each(dd, function(index, value) {
                optionText = value;
                optionValue = value;

                $('#province').append($('<option>').val(optionValue).text(optionText));
            });

        });
        /////////////two////
        $(document).ready(function() {
            // Country dependent ajax
            $("#province").on("change", function() {
                var countryId = $(this).val();

                const settings = {
                    "async": true,
                    "crossDomain": true,
                    "url": "https://rwanda.p.rapidapi.com/districts?p=" + countryId,
                    "method": "GET",
                    "headers": {
                        "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
                        "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
                    }
                };

                $.ajax(settings).done(function(response) {
                    var dd = response.data;
                    $.each(dd, function(index, value) {
                        optionText = value;
                        optionValue = value;

                        $('#district').append($('<option>').val(optionValue).text(
                            optionText));
                    });
                });
            });
        });
        /////////////three ////
        $(document).ready(function() {
            // Country dependent ajax
            $("#province") && $("#district").on("change", function() {
                var secrtorId = $('#province').val();
                var secrtorI = $('#district').val();
                const settings = {
                    "async": true,
                    "crossDomain": true,
                    "url": "https://rwanda.p.rapidapi.com/sectors?p=" + secrtorId + "&d=" + secrtorI,
                    "method": "GET",
                    "headers": {
                        "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
                        "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
                    }
                };


                $.ajax(settings).done(function(response) {
                    var dd1 = response.data;
                    console.log(dd1);
                    $.each(dd1, function(index, value) {
                        optionText = value;
                        optionValue = value;

                        $('#sector').append($('<option>').val(optionValue).text(
                            optionText));
                    });
                });


            });
        });

        /////////////four ////
        $(document).ready(function() {
            // Country dependent ajax
            $("#province") && $("#district") && $("#sector").on("change", function() {
                var province = $('#province').val();
                var district = $('#district').val();
                var sector = $('#sector').val();
                const settings = {
                    "async": true,
                    "crossDomain": true,
                    "url": "https://rwanda.p.rapidapi.com/cells?p=" + province + "&d=" + district +
                        "&s=" + sector,
                    "method": "GET",
                    "headers": {
                        "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
                        "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
                    }
                };


                $.ajax(settings).done(function(response) {
                    var dd1 = response.data;
                    console.log(dd1);
                    $.each(dd1, function(index, value) {
                        optionText = value;
                        optionValue = value;


                        $('#cell').append($('<option>').val(optionValue).text(optionText));
                    });
                });

            });
        });

        //////////////five//////////////
        $(document).ready(function() {
            // Country dependent ajax
            $("#province") && $("#district") && $("#sector") && $("#cell").on("change", function() {
                var province = $('#province').val();
                var district = $('#district').val();
                var sector = $('#sector').val();
                var cell = $('#cell').val();
                const settings = {
                    "async": true,
                    "crossDomain": true,
                    "url": "https://rwanda.p.rapidapi.com/villages?p=" + province + "&d=" + district +
                        "&s=" + sector + "&c=" + cell,
                    "method": "GET",
                    "headers": {
                        "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
                        "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
                    }
                };


                $.ajax(settings).done(function(response) {
                    var dd1 = response.data;
                    console.log(dd1);
                    $.each(dd1, function(index, value) {
                        optionText = value;
                        optionValue = value;

                        $('#village').append($('<option>').val(optionValue).text(
                            optionText));
                    });
                });


            });
        });
        (function($) {
            $.fn.myfunction = function() {
                alert('hello world');
                return this;
            };
        })(jQuery);
    </script>
    <script>
        const settings = {
            "async": true,
            "crossDomain": true,
            "url": "https://rwanda.p.rapidapi.com/provinces",
            "method": "GET",
            "headers": {
                "X-RapidAPI-Key": "f2e1831931mshbd1c36aacd909d3p1cd4b4jsn5d62d8eb0b43",
                "X-RapidAPI-Host": "rwanda.p.rapidapi.com"
            }
        };
    </script>
</body>
</html>


