@extends('layouts.adminHeader1')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing">
    <div class="col-xl-9 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-three">
            <div class="widget-heading">
                <div class="">
                    <b><h5 class="text-muted text-primary">Information Report For {{ Auth::guard('sector')->user()->sector."  "."Sector" }}</h5></b>

                </div>

                <div class="dropdown  custom-dropdown">
                    <a class="dropdown-toggle" href="#" role="button" id="uniqueVisitors" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="uniqueVisitors">
                        <a class="dropdown-item" href="javascript:void(0);">View</a>
                        <a class="dropdown-item" href="javascript:void(0);">Update</a>
                        <a class="dropdown-item" href="javascript:void(0);">Download</a>
                    </div>
                </div>
            </div>

            <div class="widget-content">
                <div class="container">
                        <canvas id="myChart"></canvas>
                    <script src="{{ asset('assets/Chart.min.js') }}"></script>
                    <script>
                    var xValues = ["Patient", "Total Forest", "Total Permissions", "Payment", "Failed Payment"];
                    var yValues = [{{ $count }}, {{ $countForest }}, {{ $pymentdone }}  , {{ $amount }}, {{ $paymentFailled }}];
                    var barColors = ["red", "green","blue","orange","brown"];

                    new Chart("myChart", {
                    type: "bar",
                    data: {
                        labels: xValues,
                        datasets: [{
                        backgroundColor: barColors,
                        data: yValues
                        }]
                    },
                    options: {
                        legend: {display: false},
                        title: {
                        display: true,
                        text: "Year Analytic Report  and implemation :<?php echo date('Y')?>",

                        }
                    }
                    });
                    </script>
                </div>
            </div>
        </div>

    </div>

<!-- calender using js-->
    <div class="col-xl-3 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-three">
            <div class="widget-heading">
                <div class="">
                    <h5 class="text-muted text-primary">Date:{{ date("Y-M-d") }}</h5>
                </div>
            <div class="widget-content">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <!---loarding icon-->
                                    <div class="loader" id="loader" style="display: none;">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>

                                        </div>
                                    </div>
                                    <!---loarding js-->
                                    <script>
                                        function showLoader() {
                                            document.getElementById("loader").style.display = "block";
                                        }
                                        function hideLoader() {
                                            document.getElementById("loader").style.display = "none";
                                        }
                                        </script>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
