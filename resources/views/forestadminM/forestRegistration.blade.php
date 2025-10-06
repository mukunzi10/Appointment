@extends('layouts.header')
@section('content')
@include('sweetalert::alert')

    <!--  BEGIN MAIN CONTAINER  -->


    <div class="layout-px-spacing">

        <div class="account-settings-container layout-top-spacing">

            <div class="account-content">
                <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                            <div id="general-info" class="section general-info">
                                <div class="info">
                                    <h6 class="">Citizen Identification </h6>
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
                                                <div class="col-xl-2 col-lg-12 col-md-4">
                                                    <div class="upload mt-4 pr-md-6">
                                                        <input id="input-file-max-fs" class="dropify"
                                                            data-default-file="/image/{{ Auth::user()->picture }}"
                                                            data-max-file-size="2M" readonly />
                                                        <p class="mt-2"><i class="flaticon-cloud-upload mr-1"></i> Profile Picture</p>
                                                    </div>
                                                </div>
                                                <div class="col-xl-10 col-lg-12 col-md-8 mt-md-0 mt-4">
                                                    <div class="form">
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                @foreach ($data as $item)
                                                                    <div class="form-group">
                                                                        <label for="fullName">Full Name </label>
                                                                        <input type="text" class="form-control mb-4"
                                                                            id="fullName"
                                                                            value="{{ $item->cit_lname }}  {{ $item->cit_fname }} "
                                                                            readonly>
                                                                    </div>

                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label for="fullName">National Id Number</label>
                                                                    <input type="text" class="form-control mb-4"
                                                                        id="email"
                                                                        value="{{ $item->cit_nid }}   "readonly>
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
                                                                        id="email" value="+25{{ $item->cit_phone }}"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach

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
                                <h5 class=" text-primary">Register Our Forest</h5>
                                <div class="card-body">
                                    <form action='{{ 'newForestRegistration' }}' id="contact" class="section contact"
                                        method='POST' enctype="multipart/form-data">
                                        <div class="info">
                                            @csrf

                                            <div class="row">
                                                <div class="col-md-11 mx-auto">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="country">UPI for forest</label>
                                                                <input type="text" class="form-control mb-4"
                                                                    id="upino" name='upi_no'
                                                                    placeholder="UPI yaho Ishyamba Riteye"
                                                                    value="{{ old('upi_no') }}">
                                                                <span class="text-danger">
                                                                    @error('upi_no')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="address">Owner Category </label>
                                                                <select name='forest_owner' class='form-control mb-4'>
                                                                    <option selected> ...Choose One...</option>
                                                                    <option selected>Individual</option>
                                                                    <option selected> Churche</option>
                                                                    <option selected> NGO</option>
                                                                    <option selected> Company</option>
                                                                </select>
                                                                <span class="text-danger">
                                                                    @error('forest_owner')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="location">Forest Surface</label>
                                                                <input type="text" class="form-control mb-4"
                                                                    name='forest_length'
                                                                    placeholder="Ubuso bw'ishyamba uri kwanikisha"
                                                                    value="{{ old('forest_length') }}">
                                                                <span class="text-danger">
                                                                    @error('forest_length')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="validationCustom03"> Province</label>
                                                                <select class="form-control  basic" name='farest_province'
                                                                    id='province'>
                                                                    <option selected="selected">..Choose  Province..
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="validationCustom03"> Choose District</label>
                                                                <select class="form-control  basic" name='forest_district' id='district'>
                                                                    <option selected="selected">..Choose District..</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="validationCustom05">Choose Sector</label>
                                                                <select class="form-control  basic" name='forest_sector' id='sector'>
                                                                    <option selected="selected">..Choose Sector..</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="validationCustom05">Choose Cell</label>
                                                                <select class="form-control  basic" name='forest_cell' id='cell'>
                                                                    <option selected="selected">..Choose Cell..</option>

                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="validationCustom05">Choose Village</label>
                                                                <select class="form-control  basic" name='forest_village'
                                                                    id='village'>
                                                                    <option selected="selected">..Choose Village..</option>

                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="website1"> Forest Planted Date</label>
                                                                <input type="date" class="form-control mb-4"
                                                                    name='forest_planted_date' id="date"
                                                                    value="{{ old('forest_planted_date') }}" min="{{ ('2015-01-01') }}" max="{{ date('Y-m-d') }}" required>
                                                                    <!--min date-->

                                                                <span class="text-danger">
                                                                    @error('forest_planted_date')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="website1">Forest Harvested Date</label>
                                                                <input type="date" class="form-control mb-4" id="date2"
                                                                    name='previous_harvested_date'
                                                                    value="{{ old('previous_harvested_date') }}">
                                                                <span class="text-danger">
                                                                    @error('previous_harvested_date')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="location">Sector Forest Owner Permisson(.pdf)</label>
                                                                <input type="file" class="form-control mb-4" name='sector_document' value="{{ old('sector_document') }}">
                                                                <span class="text-danger"> @error('sector_document') {{ $message }}@enderror</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="location">Picture for land UPI(.jpg,png.jpeg)</label>
                                                                <input type="file" class="form-control mb-4" name='forest_upi_image' value="{{ old('forest_upi_image') }}">
                                                                <span class="text-danger">
                                                                    @error('forest_upi_image')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>

                                                        </div>

                                                        <div class="form-group">

                                                            <button id="multiple-reset" class="btn btn-danger">Rest Form
                                                              </button>
                                                            {{-- <div class="blockui-growl-message">
                                                                <i class="flaticon-double-check"></i>&nbsp; Settings Saved
                                                                Successfully
                                                            </div> --}}
                                                            <button id="multiple-messages" class="btn btn-success">Submit Information</button>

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

    </div>

    <!-- END MAIN CONTAINER -->
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!--  BEGIN CUSTOM SCRIPTS FILE  -->

    <script src="{{ asset('assests/plugins/dropify/dropify.min.js') }}"></script>
    <script src="{{ asset('assests/plugins/blockui/jquery.blockUI.min.js') }}"></script>
    <script src="{{ asset('assests/assets/js/users/account-settings.js') }}"></script>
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
        //date check
        </script>
<script>
        $(document).ready(function() {
            $('#date').on("change",function() {

                var date = $('#date').val();
                $("#date2").attr("min", date);

            });
        });


    </script>
@endsection
