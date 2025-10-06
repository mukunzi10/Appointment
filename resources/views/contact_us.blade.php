@extends('layouts.indexheader')
@section('content')
@include('sweetalert::alert')

        <!-- Page-Title -->

        <!-- end page title end breadcrumb -->
        <div class="row">
            <div class="col-12">
                <div class="card m-b-30">
                    <div class="card-body">
                        <div class="row justify-content-center">

                            <div class="col-xl-5 h-50">
                                <div class="text-center mb-5">
                             <h4><i class="fa fa-map-marker"></i>
                                Contact Us
                            </div>
                        </div>
                        <div class="row justify-content-center">

                            <div class="col-xl-11">
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="faq-box mb-5">
                                            <div class="faq-ques rounded">
                                                <div ><img src="{{ asset('image/forest1.jpg') }}" style="width:100%"></div>
                                            </div>


                                        </div>
                                    </div>

                                    <div class="col-lg-6">

                                        <div class="faq-box mb-4">
                                            <div class="faq-ques rounded">
                                                <h6 class="pb-2"><i class="mdi mdi-help-circle text-primary mr-4 faq-icon"></i> Our Mission to the People</h6>
                                            </div>
                                            <p class="text-muted pt-2">At solmen va esser necessi far uniform grammatica, pronunciation e plu sommun paroles. Ma quande lingues coalesce, li grammatica del resultant lingue es plu simplic e regulari quam ti del coalescent lingues. Li nov lingua franca va esser plu simplic e regulari quam li existent Europan lingues. It va esser tam simplic quam Occidental.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-xl-11">
                            <div class="row">
                                <div class="col-lg-5">
                                    <div class="faq-box mb-5">
                                        <!--email icon--->

                                       <p> Email:admin@gmail.com</p>
                                       <p>Phone number:+2507800000</p>


                                    </div>
                                </div>

                                <div class="col-lg-6">

                                    <div class="faq-box mb-4">
                                        <div class="faq-ques rounded">
                                            <h6 class="pb-2"><i class="mdi mdi-help-circle text-primary mr-4 faq-icon"></i> Contact Us</h6>
                                        </div>
                                       <div class="form-group col-md-10 col-md-offset-12">
                                        @if(Session::has('success'))
                                            <div class="alert alert-success">
                                                {{Session::get('success')}}
                                            </div>
                                        @endif
                                        <form action="{{ route('submitContactUs') }}" method="POST" >
                                            @csrf
                                            <div class="form-group">
                                                <strong>Email:</strong>
                                            <input type="text" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
                                            @if ($errors->has('email'))
                                                <span class="text-danger">{{ $errors->first('email') }}</span>
                                            @endif
                                            </div>
                                            <div class="form-group">
                                                <strong>Message:</strong>
                                                <textarea name="message" rows="6" class="form-control" required>{{ old('message') }}</textarea>
                                                @if ($errors->has('message'))
                                                    <span class="text-danger">{{ $errors->first('message') }}</span>
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <input type="submit" class="btn btn-primary" value="Send Message">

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
        <!-- end row -->
        <!-- end row -->

@endsection
