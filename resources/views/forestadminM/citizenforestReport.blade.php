@extends('layouts.header')
@section('content')
@include('sweetalert::alert')
    <div class="row layout-top-spacing" id="cancel-row">

        <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
            <div class="widget-content widget-content-area br-6">
                <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                    <?php
                    //get Date diff as intervals
                    
                    // //or get Date difference as total difference
                    // $d1 = strtotime("2018-01-10 ");
                    // $d2 = strtotime("2022-05-18 ");
                    // $totalSecondsDiff = abs($d1-$d2); //42600225
                    // $totalMinutesDiff = $totalSecondsDiff/60; //710003.75
                    // $totalHoursDiff   = $totalSecondsDiff/60/60;//11833.39
                    // $totalDaysDiff    = $totalSecondsDiff/60/60/24; //493.05
                    // $totalMonthsDiff  = $totalSecondsDiff/60/60/24/30; //16.43
                    // $totalYearsDiff   = $totalSecondsDiff/60/60/24/365; //1.35
                    // echo  $totalYearsDiff;
                    //
                    ?>

                    <thead>
                        <tr>

                            <th>UPI</th>
                            <th>Surface</th>
                            {{-- <th>Planted Date</th> --}}
                            {{-- <th>Harvested Date</th> --}}
                            <th>Province</th>
                            <th>District</th>
                            <th>Sector</th>
                            <th>Cell</th>
                            <th>Village</th>
                            <th>Status</th>
                            <th class="dt-no-sorting">Permission</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr id="{{ $item->id }}">
                                {{-- <td><a href="{{ asset('uploads/'. $item->file) }}" download > kkk<i class="fa fa-download" aria-hidden="true"></i></a></td> --}}
                                <td>{{ $item->forest_upi }}</td>
                                <td>{{ $item->forest_area }}</td>
                                {{-- <td>{{ $item->forest_planted_date }}</td> --}}
                                {{-- <td>{{ $item->forest_last_harvested_date }}</td> --}}
                                <td>{{ $item->forest_province }} </td>
                                <td>{{ $item->forest_district }}</td>
                                <td>{{ $item->forest_sector }}</td>
                                <td>{{ $item->forest_cell }}</td>
                                <td>{{ $item->forest_village }}</td>
                                <?php $status = $item->status;
                                $harvestStatus = $item->harvestingStatus;
                                if ($status == 0 && $harvestStatus == 0) {
                                    echo "<td style='color:red'><b>..Pending..</b></td>";
                                } elseif ($status == 1 && $harvestStatus == 1) {
                                    echo "<td style='color:green'><b> Document generated</b></td>";
                                }elseif($status == 1 && $harvestStatus == 0){
                                     echo "<td style='color:rgb(220, 24, 92)'><b>Approved but Time is not reached</b></td>";
                                }elseif ($status == 0 && $harvestStatus == 1) {
                                 echo "<td style='color:red'><b>..Pending..</b></td>";
                                }
                                 else {
                                    echo "<td style='color:rgb(35, 107, 117)'><b>Rejected</b></td>";
                                }
                                ?>

                                <td>
                                    <div class="btn-group">
                                        @if ($status == 1 && $harvestStatus == 1)
                                            {{-- <a href="{{route('complete.payment') }}"> --}}
                                            <button type="button" class="btn btn-success btn-sm" style="font-weight: bold;"
                                                onclick="completePayment({{ $item->id }})">Get
                                                Certificate</button>
                                            {{-- </a> --}}
                                            {{-- <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent"><b>MORE ACTIONS</b>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"> <polyline points="6 9 12 15 18 9"></polyline> </svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1"> <a class="dropdown-item" href="#" onclick="updateForest({{ $item->id }})" data-toggle="modal"  data-target="#update_forest" data-backdrop="static" data-keyboard="false">Update info</a>
                                                <a class="dropdown-item" href="#">View info</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal"
                                                    data-target="#remove_forest" onclick="remove({{ $item->id }})"
                                                    data-backdrop="static" data-keyboard="false">Remove</a> --}}

                                            </div>
                                        @elseif($status == 1 && $harvestStatus == 0)
                                          
                                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal"
                                                data-target="#bd-example-modal-xl" style="font-weight: bold;">Check Reason</button>

                                            <button type="button"
                                                class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split"
                                                id="dropdownMenuReference1" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false" data-reference="parent">
                                                <b>MORE ACTIONS</b>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-chevron-down">
                                                    <polyline points="6 9 12 15 18 9"></polyline>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
                                                <a class="dropdown-item" href="#"
                                                    onclick="updateForest({{ $item->id }})" data-toggle="modal"
                                                    data-target="#update_forest" data-backdrop="static"
                                                    data-keyboard="false">Update info</a>
                                                <a class="dropdown-item" href="#">View info</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal"
                                                    data-target="#remove_forest" onclick="remove({{ $item->id }})"
                                                    data-backdrop="static" data-keyboard="false">Remove</a>

                                            </div>
                                        @elseif($status == 0 && $harvestStatus == 0)
                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#bd-example-modal-xl" style="font-weight: bold;">Full Information</button>

                                            <button type="button"
                                                class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split"
                                                id="dropdownMenuReference1" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false" data-reference="parent">
                                                <b>MORE ACTIONS</b>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-chevron-down">
                                                    <polyline points="6 9 12 15 18 9"></polyline>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
                                                <a class="dropdown-item" href="#"
                                                    onclick="updateForest({{ $item->id }})" data-toggle="modal"
                                                    data-target="#update_forest" data-backdrop="static"
                                                    data-keyboard="false">Update info</a>
                                                <a class="dropdown-item" href="#">View info</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal"
                                                    data-target="#remove_forest" onclick="remove({{ $item->id }})"
                                                    data-backdrop="static" data-keyboard="false">Remove</a>

                                            </div>
                                        @else
                                          <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#bd-example-modal-xl" style="font-weight: bold;">Check
                                                reason</button>

                                            <button type="button"
                                                class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split"
                                                id="dropdownMenuReference1" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false" data-reference="parent">
                                                <b>MORE ACTIONS</b>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-chevron-down">
                                                    <polyline points="6 9 12 15 18 9"></polyline>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuReference1">
                                                <a class="dropdown-item" href="#"
                                                    onclick="updateForest({{ $item->id }})" data-toggle="modal"
                                                    data-target="#update_forest" data-backdrop="static"
                                                    data-keyboard="false">Update info</a>
                                                <a class="dropdown-item" href="#">View info</a>
                                                <a class="dropdown-item" href="#" data-toggle="modal"
                                                    data-target="#remove_forest" onclick="remove({{ $item->id }})"
                                                    data-backdrop="static" data-keyboard="false">Remove</a>

                                            </div>
                                        @endif


                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    {{-- Model Information --}}
    <div class="modal fade" id="bd-example-modal-xl" tabindex="-1" role="dialog"
        aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myExtraLargeModalLabel"><span class='text-primary'>Information About Selected Forest</span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>

                </div>
                <div class="modal-body">

                    <form id="contact" class="" method='POST'>
                        @foreach ($data as $value)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="country">UPI No</label>
                                        <input type="text" class="form-control mb-4" id="upino"
                                            value='{{ $value->forest_upi }}' readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="address">Category for Owner</label>

                                        <input type="text" class="form-control mb-4" id="Category"
                                            value='{{ $value->forest_owner_category }}' readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="location">Surface</label>
                                        <input type="text" class="form-control mb-4" name='forest_lenght'
                                            value='{{ $value->forest_area }}' readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="validationCustom03">Province</label>
                                        <input type="text" class="form-control mb-4" id="province"
                                            value=' {{ $value->forest_province }}' readonly>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="validationCustom03">District</label>
                                        <input type="text" class="form-control mb-4" id="district"
                                            value='{{ $value->forest_district }}' readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="validationCustom05">Choose Sector</label>
                                        <input type="text" class="form-control mb-4" id="sector"
                                            value=' {{ $value->forest_sector }}' readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="validationCustom05">Choose Cell</label>
                                        <input type="text" class="form-control mb-4" id="cell"
                                            value='{{ $value->forest_cell }}' readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="validationCustom05">Choose Village</label>
                                        <input type="text" class="form-control mb-4" id="village"
                                            value='{{ $value->forest_village }}' readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="website1">Planted Date</label>
                                        <input type="date" class="form-control mb-4" name='forest_planted_date'
                                            value='{{ $value->forest_planted_date }}' readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="website1">Last Harvest Date</label>
                                        <input type="date" class="form-control mb-4" name='forest_planted_date'
                                            value='{{ $value->forest_planted_date }}' readonly>
                                    </div>
                                </div>

                            </div>
                        @endforeach

                    </form>


                </div>
            </div>
        </div>
    </div>

    {{-- Remove forest modal section --}}
    <div class="modal fade" id="remove_forest" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myExtraLargeModalLabel"><span class='text-primary'>Remove forest
                            approval</span></h5>
                    <button type="button" class="close text-danger " data-dismiss="modal" aria-label="Close">
                        X
                    </button>

                </div>
                <div class="modal-body">


                    <div class="text-center text-warning">
                        <h4>
                            Are you sure you want to remove this forest? <br>

                        </h4>
                        <div id="loading_redirection" style="font-size: 1em;"></div>

                        <div class="row" style="width: 50%;margin:auto;">
                            <div class="col-sm-6">
                                <form action="#">
                                    <input type="hidden" id="forest_id">
                                    <button class="btn btn-success" onclick="sendRemoval()">
                                        Yes
                                    </button>
                                </form>
                            </div>
                            <div class="col-sm-6">
                                <form action="#" method="POST">
                                    <button class="btn btn-danger" data-dismiss="modal">
                                        No
                                    </button>
                                </form>
                            </div>
                        </div>



                    </div>




                </div>
            </div>
        </div>
    </div>
    {{-- end --}}

    {{-- Update forest modal section --}}
    <div class="modal fade" id="update_forest" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myExtraLargeModalLabel"><span class='text-primary'>Update forest
                            information as desired
                        </span></h5>
                    <button type="button" class="close text-danger " data-dismiss="modal" aria-label="Close">
                        X
                    </button>

                </div>
                <div class="modal-body">
                    <input type="hidden" id="forestid">
                    <div class="text-center" id="loading_redirection1"></div>
                    {{-- <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing"> --}}

                    <form action='{{ 'newForestRegistration' }}' id="contact" class="" method='POST'
                        enctype="multipart/form-data">
                        <div class="info" id="updationForm" style="display: none;">
                            @csrf

                            <div class="row">
                                <div class="col-md-11 mx-auto">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="country">UPI yaho Ishyamba Riteye</label>
                                                <input type="text" class="form-control mb-4" id="upiNumber"
                                                    name='upi_no' placeholder="UPI yaho Ishyamba Riteye"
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
                                                <label for="address">Category Ya nyiraryo</label>
                                                <select name='forest_owner' class='form-control mb-4' id="ownerCotegory">
                                                    <option selected> ...choose One...</option>
                                                    <option selected> Individual</option>
                                                    <option selected> Church</option>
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
                                                <label for="location">Ubuso Kw'ishyamba</label>
                                                <input type="text" class="form-control mb-4" name='forest_length' id="forest_length"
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
                                                <label for="validationCustom03"> Choose Province</label>
                                                <select class="form-control basic forest_province" name='farest_province'
                                                    id='province'>
                                                    <option selected="selected">..Choose Province..
                                                    </option>

                                                </select>

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="validationCustom03">District</label>

                                                <select class="form-control  basic" name='forest_district'
                                                    id='district'>
                                                    <option selected="selected">..Choose District..
                                                    </option>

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
                                                    <option selected="selected">..Choose Sector..</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="validationCustom05">Choose Village</label>
                                                <select class="form-control  basic" name='forest_village' id='village'>
                                                    <option selected="selected">..Choose village..</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="website1">Planted Date</label>
                                                <input type="date" class="form-control mb-4"
                                                    name='forest_planted_date' value="{{ old('forest_planted_date') }}">
                                                <span class="text-danger">
                                                    @error('forest_planted_date')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="website1">Last Harvest Date</label>
                                                <input type="date" class="form-control mb-4"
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
                                                <label for="location">Sector Identifier Document</label>
                                                <input type="file" class="form-control mb-4" name='sector_document'
                                                    value="{{ old('sector_document') }}">

                                                <span class="text-danger">
                                                    @error('sector_document')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>

                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="location">UPI Image</label>
                                                <input type="file" class="form-control mb-4" name='forest_upi_image'
                                                    value="{{ old('forest_upi_image') }}">

                                                <span class="text-danger">
                                                    @error('forest_upi_image')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>

                                        </div>

                                        <div class="form-group">

                                            <button id="multiple-reset" class="btn btn-warning">Reset
                                                All</button>
                                            {{-- <div class="blockui-growl-message">
                                                                <i class="flaticon-double-check"></i>&nbsp; Settings Saved
                                                                Successfully
                                                            </div> --}}
                                            <button id="multiple-messages" class="btn btn-primary">Save
                                                Changes</button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    {{-- </div> --}}

                </div>
            </div>
        </div>
    </div>
    {{-- end --}}
@endsection

<script>
    function updateForest(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $("#forestid").val(id);
        if ($("#forestid").val() != null) {
            $("#loading_redirection1").css('color', 'red');
            $("#loading_redirection1").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please waite while fetching forest infomation..'
            );

            let contents = {
                forest_id: id
            }
            // console.log(contents);
            $.ajax({
                type: "post",
                data: contents,
                url: "{{ 'forest-information-update' }}",
                success: function(data) {
                    $("#loading_redirection").html("");
                    if (data.status == 1) {
                        $("#loading_redirection1").html("");
                        $("#updationForm").show();
                        $('#upiNumber').val(data.data[0].forest_upi);
                        $("#ownerCotegory").val(data.data[0].forest_owner_category);

                        $("#forest_length").val(data.data[0].forest_area);
                        $(".forest_province").val(data.data[0].forest_province);
                        // $("#ownerCotegory").val(data.data[0].forest_district);
                        // $("#ownerCotegory").val(data.data[0].forest_sector);
                        // $("#ownerCotegory").val(data.data[0].forest_cell);
                        // $("#ownerCotegory").val(data.data[0].forest_village);
                        // $("#ownerCotegory").val(data.data[0].forest_planted_date);
                        // $("#ownerCotegory").val(data.data[0].forest_last_harvested_date);
                       

                    } else {
                        $("#loading_redirection1").css('color', 'red');
                        $("#loading_redirection1").html(
                            'Error occured, please try again'
                        );
                    }
                },

            })
        }
    }

    function sendRemoval() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        event.preventDefault();
        let forest_id = $("#forest_id").val();

        $("#loading_redirection").css('color', 'red');
        $("#loading_redirection").html(
            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Please wait a bit....'
        );
        let contents = {
            forest_id: forest_id
        }
        // console.log(contents);
        $.ajax({
            type: "post",
            data: contents,
            url: "{{ 'remove-forest' }}",
            success: function(data) {
                $("#loading_redirection").html("");
                if (data.data == 1) {
                    $("#{{ $item->id }}").hide();
                    $("#loading_redirection").css('color', 'green');
                    $("#loading_redirection").html(
                        'The forest removed successfully'
                    );
                } else {
                    $("#loading_redirection").css('color', 'red');
                    $("#loading_redirection").html(
                        'Error occured, please try again'
                    );
                }
            },

        })
    }

    function remove(id) {
        // alert(id)
        $("#forest_id").val(id);
    }

    function completePayment(id) {
        // alert(id);
        localStorage.setItem("forestId", id);
        window.location = "{{ route('complete.payment') }}";
    }
</script>
