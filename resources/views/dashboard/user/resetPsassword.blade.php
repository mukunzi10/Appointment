@extends('layouts.indexheader')
@section('content')
        <div class="accountbg">

            <div class="content-center">
                <div class="content-desc-center">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5 col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="text-muted text-center font-18"><b> Reset Password</b></h4>

                                        <div class="p-2">
                                            <form method="POST" action="{{ route('user.userResetPassword') }}" class="text-left">
                                                @csrf
                                                @if(Session::get('fail'))
                                                <div class="alert alert-danger " style='color:red'>
                                                 {{ Session::get('fail') }}
                                                </div>
                                                @endif
                                                @if(Session::get('success'))
                                                <div class="alert alert-info">
                                                 {{ Session::get('success') }}
                                                </div>
                                                @endif

                                                <div class="form-group row">
                                                    <div class="col-12">
                                                        <input type="hidden" value="{{ $token }}" name="token1" >
                                                        <label for="password"> Password</label>
                                                        <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror "   value="{{$email ?? old('password') }}" >
                                                        @error('email')
                                                        <span class="invalid-feedback" role="alert">
                                                         <strong>{{$message.old('email')}}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12">

                                                    <label for="password"> Password</label>
                                                    <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror "   value="{{ old('password') }}" >
                                                    @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                     <strong>{{$message.old('password')}}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>
                                                <div class="form-group row">

                                                    <div class="col-12">
                                                        <label for="password">Confirm Password </label>
                                                        <input id="password" name="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror "  value="{{ old('password-confirmation') }}" >
                                                    </div>
                                                </div>
                                                <!---show password-->
                                                <div class="form-group row">
                                                    <div class="col-12">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="customCheck1" onclick="myFunction()">
                                                            <label class="custom-control-label" for="customCheck1">Show Password</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group text-center row m-t-20">
                                                    <div class="col-12">
                                                        <button class="btn btn-primary btn-block waves-effect waves-light" type="submit">SignIn</button>
                                                    </div>
                                                </div>

                                                <div class="form-group m-t-10 mb-0 row">

                                                    <div class="col-sm-5 m-t-20">
                                                        <a href="{{'login'}}" class="text-muted"><i class="mdi mdi-account-circle"></i> Login</a>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
    <script>
        function myFunction() {
          var x = document.getElementById("password");
          if (x.type === "password") {
            x.type = "text";
          } else {
            x.type = "password";
          }
        }
        </script>


