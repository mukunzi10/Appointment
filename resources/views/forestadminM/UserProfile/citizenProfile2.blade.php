@extends('layouts.header')
@section('content')
    @include('sweetalert::alert')
    <div class="account-settings-container layout-top-spacing">

        <div class="account-content">
            <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                        <div class="card">
                            <div class=" card-header">
                                <h6 class="">General Information</h6>
                            </div>
                            <div class="card-body">
                                <form action='{{ 'storeCitizen' }}' id="general-info" class="section general-info"
                                    method='POST' enctype="multipart/form-data">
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
                                    @csrf
                                    <div class="info">
                                        <div class="row">
                                            <div class="col-lg-11 mx-auto">
                                                <div class="row">

                                                    <div class="col-xl-10 col-lg-12 col-md-8 mt-md-0 mt-4">
                                                        <div class="info">
                                                            <div class="row">
                                                                <div class="col-md-11 mx-auto">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">

                                                                                <label for="phone">Nationality</label>
                                                                                <select id="country" name='cit_nationality'  class="form-control  @error('cit_nationality') is-invalid @enderror" name='cit_nationality'>
                                                                                  <option selected>{{ $data->cit_nationality}}</option>

                                                                                </select>
                                                                                @error('cit_nationality')
                                                                                    <span class="invalid-feedback"
                                                                                        role="alert">
                                                                                        <strong>{{ $message . old('cit_nationality') }}</strong>
                                                                                    </span>
                                                                                @enderror
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="validationCustom02">National ID number<span
                                                                                        style='color:red'>*</span></label>
                                                                                <input type="text" class="form-control mb-4 @error('nid') is-invalid @enderror" id="nid"
                                                                                value="{{ $data->cit_nid }}"
                                                                                readonly >

                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="Passport">Gender</label>
                                                                                <select class="form-control" name='gender'>
                                                                                    <option> Male</option>
                                                                                    <option> Female</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="country">First Name</label>
                                                                                <input id="name" type="text"
                                                                                    class="form-control @error('fname') is-invalid @enderror"
                                                                                    value="{{ $data->cit_fname }}"
                                                                                    readonly >
                                                                                @error('fname')
                                                                                    <span class="invalid-feedback"
                                                                                        role="alert">
                                                                                        <strong>{{ $message . old('name') }}</strong>
                                                                                    </span>
                                                                                @enderror
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="validationCustom02">Last Name<span
                                                                                        style='color:red'>*</span></label>
                                                                                <input id="name" type="text"
                                                                                    class="form-control @error('lname') is-invalid @enderror"
                                                                                    name="lname"
                                                                                    value="{{ $data->cit_fname }}"
                                                                                    readonly >

                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="address">Email Address</label>
                                                                                <input type="email"
                                                                                    class="form-control mb-4  @error('email') is-invalid @enderror"
                                                                                    id="address"
                                                                                    placeholder="Email Address"
                                                                                    value="{{ Auth::user()->email }}"
                                                                                    readonly autofocus>
                                                                                @error('email')
                                                                                    <span class="invalid-feedback"
                                                                                        role="alert">
                                                                                        <strong>{{ $message . old('email') }}</strong>
                                                                                    </span>
                                                                                @enderror
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="validationCustom02">Residen Province<span
                                                                                        style='color:red'>*</span></label>
                                                                                <select name="forest_province"
                                                                                    class="form-control "
                                                                                    id='province'
                                                                                    class="form-control mb-4  @error('forest_province') is-invalid @enderror"
                                                                                    value="{{ old('forest_province') }}">
                                                                                    <option selected >
                                                                                        {{ $data->cit_province}}</option>
                                                                                </select>

                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="validationCustom02">Resident
                                                                                    District<span
                                                                                        style='color:red'>*</span></label>
                                                                                <select name="forest_district"
                                                                                    class="form-control"
                                                                                    id='district'
                                                                                    class="form-control mb-4  @error('forest_district') is-invalid @enderror"
                                                                                    value="{{ old('forest_district') }}">
                                                                                    <option selected >
                                                                                        {{ $data->cit_district}}</option>
                                                                                </select>
                                                                                </select>
                                                                                @error('forest_district')
                                                                                    <span class="invalid-feedback"
                                                                                        role="alert">
                                                                                        <strong>{{ $message . old('forest_district') }}</strong>
                                                                                    </span>
                                                                                @enderror
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="validationCustom02">Resident
                                                                                    Sector<span
                                                                                        style='color:red'>*</span></label>
                                                                                <select name="forest_cell"
                                                                                    class="form-control"
                                                                                    id='cell'
                                                                                    class="form-control mb-4  @error('forest_cell') is-invalid @enderror"
                                                                                    value="{{ old('forest_cell') }}">
                                                                                    <option selected >
                                                                                        {{ $data->cit_sector }}</option>
                                                                                </select>
                                                                                </select>
                                                                                @error('forest_cell')
                                                                                    <span class="invalid-feedback"
                                                                                        role="alert">
                                                                                        <strong>{{ $message . old('forest_cell') }}</strong>
                                                                                    </span>
                                                                                @enderror
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="validationCustom02">Resident
                                                                                    Cell<span
                                                                                        style='color:red'>*</span></label>
                                                                                <select name="forest_cell"
                                                                                    class="form-control "
                                                                                    id='cell'
                                                                                    class="form-control mb-4  @error('forest_cell') is-invalid @enderror"
                                                                                    value="{{ old('forest_cell') }}">
                                                                                    <option selected >
                                                                                        {{ $data->cit_cell }}</option>
                                                                                </select>
                                                                                </select>
                                                                                @error('forest_cell')
                                                                                    <span class="invalid-feedback"
                                                                                        role="alert">
                                                                                        <strong>{{ $message . old('forest_cell') }}</strong>
                                                                                    </span>
                                                                                @enderror
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="validationCustom02">Resident
                                                                                    Village<span
                                                                                        style='color:red'>*</span></label>
                                                                                <select name="forest_village"
                                                                                    class="form-control"
                                                                                    id='village'
                                                                                    class="form-control mb-4  @error('forest_village') is-invalid @enderror"
                                                                                    value="{{ old('forest_village') }}">
                                                                                    <option selected >
                                                                                        {{ $data->cit_village }}</option>
                                                                                </select>
                                                                                </select>

                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <div class="form-group">

                                                                                <label for="validationCustom02">Phone
                                                                                    Number<span
                                                                                        style='color:red'>*</span></label>
                                                                                <input type="text"
                                                                                    class="form-control mb-4"
                                                                                    id="phone"
                                                                                    value="{{ $data->cit_phone }}"
                                                                                    name='phone'>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">

                                                                                <input type="submit"
                                                                                    class="btn btn-primary"
                                                                                    name="Register" value="Submit Info">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <input type='reset'
                                                                                    class="btn btn-secondary"
                                                                                    name="reset" value="Reset Form">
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
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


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
@endsection
