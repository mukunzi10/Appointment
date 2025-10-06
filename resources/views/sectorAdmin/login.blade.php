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
                                        <h4 class="text-muted text-center font-18"><b> Login Page</b></h4>

                                        <div class="p-2">
                                            <form method="POST" action="{{ route('sector.check') }}" class="text-left">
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
                                                <!--show password-->
                                                <div class="form-group row">
                                                    <div class="col-12">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="customCheck1" onclick="myFunction()">
                                                            <label class="custom-control-label" for="customCheck1">Show Password</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                    <!--show password js-->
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
                                                <!--show password end-->
                                                <!--submin with loading event-->
                                                <div class="form-group text-center row m-t-20">
                                                    <div class="col-6">
                                                        <button class="btn btn-primary btn-block waves-effect waves-light" type="submit" onclick="showLoader()">Log In</button>
                                                    
                                                    </div>
                                                </div>
                                                <!--submin with loading event js-->
                                                <script>
                                                    function showLoader() {
                                                      document.getElementById("loader").style.display = "block";
                                                    }
                                                    </script>
                                                <!--submin with loading event end--> 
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

