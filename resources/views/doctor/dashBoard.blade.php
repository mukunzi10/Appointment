@extends('doctor.header')

@section('content')
@include('sweetalert::alert')

<div class="row layout-top-spacing">

    <!-- Current Status -->
    <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 layout-spacing">
        <div class="widget widget-one">
            <div class="widget-heading">
                <h6 class="text-primary">📊 Current Status</h6>
            </div>
            <div class="w-chart">
                <div class="w-chart-section">
                    <div class="w-detail">
                        @php
                            $totalPatients = \App\Models\Patient::count();
                        @endphp
                        <p class="w-title"><b>Total Patients</b></p>
                        <p class="w-stats">{{ $totalPatients }}</p>
                    </div>
                </div>
                <div class="w-chart-section">
                    <div class="w-detail">
                        @php
                            $appointmentsToday = \App\Models\Appointment::whereDate('created_at', today())->count();
                        @endphp
                        <p class="w-title"><b>Appointments Today</b></p>
                        <p class="w-stats text-success">{{ $appointmentsToday }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 layout-spacing">
        <div class="widget widget-account-invoice-two">
            <div class="widget-content">
                <div class="account-box text-center">
                    <div class="info">
                        <h5>📅 Today</h5>
                        <p class="mb-1">{{ date('d-m-Y') }}</p>
                        <span class="text-muted">{{ date('l') }}</span>
                    </div>
                    <div class="acc-action mt-3">
                        <a href="javascript:void(0);" class="btn btn-outline-primary btn-sm">
                            View Calendar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointment Status -->
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 layout-spacing">
        <div class="widget widget-card-four">
            <div class="widget-content">
                <div class="w-content d-flex justify-content-between">
                    <div>
                        <h6 class="value">✅ Confirmed</h6>
                        @php
                            $confirmed = \App\Models\Appointment::where('status','confirmed')->count();
                        @endphp
                        <span class="badge badge-success">{{ $confirmed }}</span>
                    </div>
                    <div>
                        <h6 class="value">⏳ Pending</h6>
                        @php
                            $pending = \App\Models\Appointment::where('status','pending')->count();
                        @endphp
                        <span class="badge badge-warning">{{ $pending }}</span>
                    </div>
                </div>
                <div class="progress mt-3">
                    @php $total = $confirmed + $pending; @endphp
                    <div class="progress-bar bg-gradient-secondary" role="progressbar"
                         style="width: {{ $total ? ($confirmed/$total)*100 : 0 }}%"
                         aria-valuenow="{{ $confirmed }}" aria-valuemin="0" aria-valuemax="{{ $total }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Chart -->
     <div class="col-xl-9 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-three">
            <div class="widget-heading">
                <h5 class="">All Report Analytic{{ date('Y-M-D') }}</h5>
            </div>
            <div class="widget-content">
                <div id="chart-3" class=""></div>
            </div>

        <canvas id="myChart"></canvas>
        <script src="{{ asset('assets/Chart.min.js') }}"></script>
        <script>
        var xValues = ["Cancelled", "Pending", " Confirmed", "Completed", ];
        var yValues = [
            {{ \App\Models\Appointment::where('status','cancelled')->count() }},
            {{ \App\Models\Appointment::where('status','pending')->count() }},
            {{ \App\Models\Appointment::where('status','confirmed')->count() }},
            {{ \App\Models\Appointment::where('status','completed')->count() }},

        ];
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


    <!-- Notifications -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 layout-spacing">
        <div class="widget widget-activity-three">
            <div class="widget-heading">
                <h5> Recent Notifications</h5>
            </div>
            <div class="widget-content">
                <div class="mt-container mx-auto">
                    <div class="timeline-line">
                       
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Message Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Send Message to Patient</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <i class="feather feather-x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class='form-group'>
                        <label for="title">Title</label>
                        <textarea rows="2" name="title" class="form-control" placeholder="Message title" required></textarea>
                    </div>
                    <div class='form-group'>
                        <label for="message">Message</label>
                        <textarea rows="4" name="message" class="form-control" placeholder="Write your message..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Send</button>
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
