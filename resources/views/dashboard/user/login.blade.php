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
                                        <h4 class="text-muted text-center font-18"><b> Patient Login Hir</b></h4>

                                        <div class="p-2">
                                            <form method="POST" action="{{ route('user.check') }}" class="text-left">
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
                                                @csrf
                                                <div class="form-group row">
                                                    <div class="col-12">
                                                        <label for="username">Email Address</label>
                                                        <input id="username" name="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email"  placeholder="Ex:test@gmail.com" value="{{ Session::get('VeririedEmail') ? Session::get('VeririedEmail'): old('email') }}" required >
                                                        @error('email')
                                                           <span class="invalid-feedback" role="alert">
                                                              <strong>{{ $message }}</strong>
                                                             </span>
                                                             @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <div class="col-12">
                                                        <label for="username">Password</label>
                                                        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" value="{{ old('password') }}">

                                                                @error('password')
                                                                <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                                </span>
                                                                @enderror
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
                                                <!--- forget password-->
                                                <div class="form-group row">
                                                    <div class="col-12">
                                                        <div class="custom-control custom-checkbox">
                                                            <a href="{{ route('user.forget_password') }}" class="text-muted float-right"><small>Forgot your password?</small></a>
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
                                                        <a href="{{route('register')}}" class="text-muted"><i class="mdi mdi-account-circle"></i> I don't Have an account</a>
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


