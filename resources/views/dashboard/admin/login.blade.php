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
                                        <h4 class="text-muted text-center font-18"><b>Sign In</b></h4>

                                        <div class="p-2">
                                            <form method="POST" action="{{ route('admin.check') }}" class="text-left">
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
                                                        <label for="username">EMAIL ADDRESS</label>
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
                                                        <label for="username">PASSWORD</label>
                                                        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" value="{{ old('password') }}">

                                                                @error('password')
                                                                <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                                </span>
                                                                @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <div class="col-12">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                                                            <label class="custom-control-label" for="customCheck1">Remember me</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group text-center row m-t-20">
                                                    <div class="col-12">
                                                        <button class="btn btn-primary btn-block waves-effect waves-light" type="submit">Log In</button>
                                                    </div>
                                                </div>

                                                {{-- <div class="form-group m-t-10 mb-0 row">

                                                    <div class="col-sm-5 m-t-20">
                                                        <a href="{{'register'}}" class="text-muted"><i class="mdi mdi-account-circle"></i> Create an account</a>
                                                    </div>
                                                </div> --}}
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

