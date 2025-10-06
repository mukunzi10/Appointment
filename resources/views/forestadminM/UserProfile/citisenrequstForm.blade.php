@extends('layouts.adminHeader')
@section('content')
@include('sweetalert::alert')
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">
        {{-- <link href="{{asset('assets/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" /> --}}
        <link href="{{asset('assets/assets/css/plugins.css')}}" rel="stylesheet" type="text/css" />
        <!-- END GLOBAL MANDATORY STYLES -->

        <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->

        <style>



            .navbar .navbar-item.navbar-dropdown {
                margin-left: auto;
                border:hidden;
            }


            .widget-one {

            }
            .widget-one h6 {
                font-size: 20px;
                font-weight: 600;
                letter-spacing: 0px;
                margin-bottom: 22px;
            }
            .widget-one p {
                font-size: 15px;
                margin-bottom: 0;
            }


        </style>
                <div class="row layout-top-spacing">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-12 layout-spacing">
                            <div class="widget widget-content-area br-4">
                                <div class="widget-one" style='border:hidden'>

                                    <h6 class='text-warning'>External  User Management </h6>

                                    <p class="mb-0 mt-3">
                                        Create a new external user for sector who is able to use this system to the assigned sector to view sector  permissions
                                        informations.

                                         </p>


                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                            <div class="card b-l-card-1 h-70" style="    border: 1px solid #e0e6ed;  box-shadow: 0 0 40px 0 rgb(94 92 154 / 6%);">
                                <div class="card-body">
                                    {{-- <h6 class="card-title mt-2"><p>Ahagenewe kwakira icyemezo giturutse kumurenge</p>
                                    <p>waho ishyamba riherereye </p></h6> --}}
                                    <div class="upload mt-4 pr-md-4">
                                        <input type="file" id="input-file-max-fs" class="dropify" data-default-file="{{asset('assets/assets/img/200x200.jpg')}}" data-max-file-size="2M" />
                                        <p class="mt-2"><i class="flaticon-cloud-upload mr-1"></i> Upload Profile</p>
                                    </div>
                                    <button class="btn btn-outline-warning mt-2">sub</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-8 col-lg-6 col-md-6 col-sm-12 col-12" style="margin-bottom:24px;">
                            <div class="statbox widget box box-shadow">
                                <div class="widget-header">
                                    <div class="row">
                                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                            <h4>Information panel</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget-content widget-content-area" style="height: 481px;">
                                    <form action="{{ route('sector.sector.create') }}" method="POST">
                                        @csrf
                                        <div class="form-row mb-4">
                                            <div class="form-group col-md-6">
                                                <label for="inputEmail4">Full Name</label>
                                                <input id="username"  type="text" class="form-control @error('name') is-invalid @enderror"  placeholder="Enter Username" name="name" value="{{ old('name') }}" required >
                                                    @error('name')
                                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{$message.old('name')}}</strong>
                                                    </span>
                                                    @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="inputPassword4">Phone Number</label>
                                                <input type="text" name="phone"  id="inputPassword4" placeholder="Enter Phone Number" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                                                @error('phone')
                                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{$message.old('phone')}}</strong>
                                                    </span>
                                                    @enderror

                                            </div>
                                        </div>
                                            <div class="form-row mb-4">
                                                <div class="form-group col-md-6">
                                                    <input type="email" class="form-control" id="inputEmail4" placeholder="Email" name='email' class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                                    @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{$message.old('email')}}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <input type="password" class="form-control" id="inputPassword4" placeholder="Enter Password" name="password" class="form-control @error('password') is-invalid @enderror" value="{{ old('password') }}" required>
                                                    @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{$message.old('password')}}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-row mb-4">
                                            <div class="form-group col-md-6">
                                                        <select class="form-control  basic" name='province'
                                                            id='province'>
                                                            <option selected="selected">..Choose  Province..
                                                            </option>
                                                        </select>
                                            </div>
                                              <div class="form-group col-md-6">
                                                        <select class="form-control  basic" name='district'
                                                            id='district'>
                                                            <option selected="selected">..Choose  District..
                                                            </option>
                                                        </select>
                                              </div>
                                            </div>
                                            <div class="form-row mb-4">
                                                <div class="form-group col-md-6">

                                                        <select class="form-control  basic" name='sector'
                                                            id='sector'>
                                                            <option selected="selected">..Choose  Sector..
                                                            </option>
                                                        </select>
                                                 </div>
                                                 <div class="form-group col-md-6">
                                                    <select class="form-control  basic" name='cell'
                                                            id='cell'>
                                                            <option selected="selected">..Choose  Cell..
                                                            </option>
                                                        </select>
                                              </div>
                                            </div>
                                          <button type="submit" class="btn btn-primary mt-3">Create User</button>
                                        </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 layout-spacing">
                            <div class="statbox widget box box-shadow">
                                <div class="widget-header">
                                    <div class="row">
                                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                            <h4>All Sector's User Information</h4>

                                        </div>
                                    </div>
                                </div>
                                <div class="widget-content widget-content-area">
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-4">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Names</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Province</th>
                                                    <th>District</th>
                                                    <th>Sector</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $a=0;?>
                                                @foreach ($data as $data )
                                                <tr>
                                                    <td>{{ $a=$a+1}}</td>
                                                    <td>{{ $data->name }}</td>
                                                    <td>{{ $data->email }}</td>
                                                    <td>{{ $data->phone }}</td>
                                                    <td>{{ $data->province }}</td>
                                                    <td>{{ $data->district }}</td>
                                                    <td>{{ $data->sector }}</td>
                                                    <td class="text-center"><span class="badge badge-success">Approved</span></td>
                                                    <td class="text-center">

                                                        <div class="dropdown custom-dropdown">
                                                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                                                            </a>

                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                <a class="dropdown-item" href="{{ route('admin.showSector',$data->id) }}">
                                                                   Edit Info
                                                                </a>
                                                                <a class="dropdown-item" href="javascript:void(0);">
                                                                    <form  action="{{ route('admin.userInfo',$data->id) }}">
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-warning " onclick="return confirm('Do you want to delete this User in system?')">Delete.</button>
                                                                    </form>

                                                                </a>


                                                            </div>
                                                        </div>

                                                    </td>

                                                </tr>
                                                @endforeach
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
@endsection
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
        //date check
        </script>
