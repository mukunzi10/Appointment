@extends('patient.header')

@section('content')
@include('sweetalert::alert')

<div class="row layout-top-spacing">

    <!-- User Manual -->
    <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 layout-spacing">
        <div class="widget widget-one">
            <div class="widget-heading">
                <h6 class="text-primary">📖 User's Manual</h6>
            </div>
            <div class="w-chart">
                <ul class="list-unstyled mb-0">
                    <li> Book appointments online with your preferred doctor.</li>
                    <li> Wait for confirmation via message or notification.</li>
                    <li> Cancel appointments if you change your mind.</li>
                    <li> Choose from available doctors and services.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Calendar + Total Appointments -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
        <div class="widget widget-account-invoice-two">
            <div class="widget-content">
                <div class="account-box text-center">
                    <div class="info">
                        <h5 class="mb-2">📅 Today</h5>
                        <p class="inv-balance mb-1">{{ date('d-m-Y') }}</p>
                        <p class="text-muted">{{ date('l') }}</p>
                    </div>
                    <div class="acc-action mt-3">
                        <h6>Total Appointments</h6>
                        @php
                            use Illuminate\Support\Facades\DB;
                            $countAll = DB::table('appointments')
                                ->join('patients', 'patients.id', '=', 'appointments.patient_id')
                                ->join('users', 'users.id', '=', 'patients.user_id')
                                ->where('users.id', auth()->user()->id)
                                ->count();
                        @endphp
                        <span class="badge badge-info">{{ $countAll }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Status -->
    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
        <div class="widget widget-card-four">
            <div class="widget-content">
                <div class="w-content d-flex justify-content-between">
                    <div>
                        <p class="w-title">✅ Confirmed Appointments</p>
                        @php
                            $countConfirmed = DB::table('appointments')
                                ->join('patients', 'patients.id', '=', 'appointments.patient_id')
                                ->join('users', 'users.id', '=', 'patients.user_id')
                                ->where('users.id', auth()->user()->id)
                                ->where('appointments.status', 'confirmed')
                                ->count();
                        @endphp
                        <span class="badge badge-success">{{ $countConfirmed }}</span>
                    </div>
                    <div>
                        <p class="w-title"> Pending Appointments</p>
                        @php
                            $countPending = DB::table('appointments')
                                ->join('patients', 'patients.id', '=', 'appointments.patient_id')
                                ->join('users', 'users.id', '=', 'patients.user_id')
                                ->where('users.id', auth()->user()->id)
                                ->where('appointments.status', 'pending')
                                ->count();
                        @endphp
                        <span class="badge badge-warning">{{ $countPending }}</span>
                    </div>
                </div>

                <div class="progress mt-3">
                    <div class="progress-bar bg-success" role="progressbar" 
                        style="width: {{ $countAll ? ($countConfirmed / $countAll) * 100 : 0 }}%"
                        aria-valuenow="{{ $countConfirmed }}" aria-valuemin="0" aria-valuemax="{{ $countAll }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Widget -->
    <div class="col-xl-9 col-lg-12 col-md-12 col-sm-12 layout-spacing">
        <div class="widget widget-chart-three">
            <div class="widget-heading">
                <h5 class="text-primary">🌍 Clinic Location</h5>
                <small class="text-muted">Find Orion Clinic on the map</small>
            </div>
            <div class="mapouter">
                {{-- <div class="gmap_canvas">
                    <iframe width="100%" height="350"
                        src="https://maps.google.com/maps?q=rwanda&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        frameborder="0" scrolling="no"></iframe>
                </div> --}}
            </div>
        </div>
    </div>

    <!-- Announcements -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 layout-spacing">
        <div class="widget widget-activity-three">
            <div class="widget-heading">
                <h5 class="text-primary"> Announcements</h5>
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
@endsection
@section('scripts')
<script>
    // Open SMS Modal
    $('.sendSmsBtn').on('click', function() {
        // Clear previous form data
        $('#sendSmsForm')[0].reset();
        // Show the modal
        $('#composeSmsModal').modal('show');
    });
    //  Submit form
    $('#sendSmsForm').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        $.ajax({
            url: "{{ route('admin.sendSms') }}",
            method: 'POST',
            data: formData,
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                });
                $('#composeSmsModal').modal('hide');
            },
            error: function (xhr) {
                let errorMessage = 'An error occurred. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage,
                });
            }
        });
    });
</script>