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
                                <h4 class="text-muted text-center font-18"><b>Create New Account</b></h4>

                                <div class="p-3">
                                    <form method="POST" action="{{ route('user.create') }}" class="text-left">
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

                                        <div class="form-group row">
                                            <div class="col-12">
                                                <label for="password"> Username</label>
                                                <input id="username"  type="text" class="form-control @error('name') is-invalid @enderror"  placeholder="Username" name="name" value="{{ old('name') }}" required >
                                                    @error('name')
                                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{$message.old('name')}}</strong>
                                                    </span>
                                                    @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-12">
                                                <label for="password">Email Address</label>
                                                <input id="email" name="email" type="text" class="form-control @error('email') is-invalid @enderror" placeholder="Email"   value="{{ old('email') }}" >
                                                @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                 <strong>{{$message.old('email')}}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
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


                                        <div class="form-group row">
                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                                    <label class="custom-control-label font-weight-normal" for="customCheck1">I Agree <a href="#" class="text-primary">Teams and Conditiond!</a></label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group text-center row m-t-20">
                                            <div class="col-12">
                                                <button class="btn btn-primary btn-block waves-effect waves-light" type="submit">Create Now</button>
                                            </div>
                                        </div>

                                        <div class="form-group m-t-10 mb-0 row">
                                            <a href="{{ 'login' }}" class="text-muted">Already I have an Account</a>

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
@endsection
