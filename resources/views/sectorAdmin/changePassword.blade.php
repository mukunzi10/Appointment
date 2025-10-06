@extends('layouts.adminHeader1')
@section('content')
@include('sweetalert::alert')
<div class="container">
    <div class="account-content">
        <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                    <div id="general-info" class="section general-info">
                        <div class="info">
                            <h6 class="">Patient Identification </h6>
                            <div style="width: 80%;margin:auto">
                                @if (Session::get('success'))
                                    <div class="alert alert-success">
                                        {{ Session::get('success') }}
                                    </div>
                                @endif
                                @if (Session::get('fail'))
                                    <div class="alert alert-danger">
                                        {{ Session::get('fail') }}
                                    </div>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-lg-11 mx-auto">
                                    <div class="row">
                                        <div class="col-xl-10 col-lg-12 col-md-8 mt-md-0 mt-4">
                                            <div class="form">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                       
                                                            <div class="form-group">
                                                                <label for="fullName">Full Name </label>
                                                                <input type="text" class="form-control mb-4"
                                                                    id="fullName"
                                                                    value="{{ Auth::user()->name }}" 
                                                                    readonly>
                                                            </div>

                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="fullName">Email Address</label>
                                                            <input type="text" class="form-control mb-4"
                                                                id="email"
                                                                placeholder="{{ Auth::user()->email }}" readonly>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="fullName">Email Address</label>
                                                            <input type="text" class="form-control mb-4"
                                                                id="email"
                                                                placeholder="{{ Auth::user()->email }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="fullName">Phone Number</label>
                                                            <input type="text" class="form-control mb-4"
                                                                id="email" value="{{ Auth::user()->sector }}"
                                                                readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                <div class="card">
                    <div class=" card-header">
                        <h5 class=" text-primary">Change Your Password</h5>
                            <div class="card-body">
                                <form method="POST" action="{{ route('sector.changePasswordAfterLogin') }}">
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
                                    <div class="row mb-3">
                                        <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('User Email') }}</label>
                                        <div class="col-sm-6">
                                            <input type="email" name='current_password,' class="form-control " value="{{ Auth::user()->email }}" readonly>
                                        </div>
                                        @error('current_password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>
                                    <div class="row mb-3">
                                        <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('New Password') }}</label>
            
                                        <div class="col-md-6">
                                            <input id="password" type="password" class="form-control @error('new_password') is-invalid @enderror" name="new_password" required autocomplete="new-password">
            
                                            @error('new_password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
            
                                    <div class="row mb-0">
                                        <div class="col-md-6 offset-md-4">
                                            <button type="submit" class="btn btn-success">
                                                {{ __('Change Password') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                        </div>
                    </div>

                </div>


            </div>
        </div>
    </div>
</div>
@endsection

