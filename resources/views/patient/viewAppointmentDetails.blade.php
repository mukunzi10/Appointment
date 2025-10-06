@extends('patient.header')

@section('content')
@include('sweetalert::alert')

<div class="container mt-4">
    <h2>My Appointments</h2>


        <div class="card mb-3">
            <div class="card-header">
                @if($appointment)
                
                Appointment on {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y, h:i A') }}
            </div>
            <div class="card-body">
                <p><strong>Status:</strong> {{ ucfirst($appointment->status) }}</p>
                <p><strong>Doctor:</strong> 
                    {{ $appointment->doctor->user->first_name ?? 'N/A' }} 
                    {{ $appointment->doctor->user->last_name ?? '' }}
                </p>
                <p><strong>Specialization:</strong> {{ $appointment->doctor->specialization ?? 'N/A' }}</p>
                <p><strong>Doctor Email:</strong> {{ $appointment->doctor->user->email ?? 'N/A' }}</p>
                <p><strong>Doctor Phone:</strong> {{ $appointment->doctor->user->phone ?? 'N/A' }}</p>
            </div>
            <div class="card-footer">
                <a href="{{ route('patient.myAppointment') }}" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    Back to Appointments
                </a>
                {{-- reschedure appointment button  --}}


                <a href="{{ route('patient.rescheduleAppointment', $appointment->id) }}" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">Reschedule Appointment</a>
                {{-- cancel appointment button  --}}
            </div>
        </div>
        @else
        <div class="alert alert-info">No appointments found.</div>
        @endif

</div>
{{-- Model for reschedule Appointment --}}
<!-- Modal -->
        <!-- Reschedule Appointment Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Reschedule Appointment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form action="{{ route('patient.rescheduleStoreAppointmenta', $appointment->id) }}" method="POST">
                    @csrf

                    <!-- Hidden fields -->
                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                    <input type="hidden" name="patient_id" value="{{ $appointment->patient_id }}">
                    <input type="hidden" name="doctor_id" value="{{ $appointment->doctor_id }}">
                    <input type="hidden" name="status" value="pending">
                    <input type="hidden" name="appointment_type" value="{{ $appointment->appointment_type }}">

                    <!-- Old Date -->
                    <div class="form-group">
                        <label>Old Appointment Date</label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}" disabled readonly>
                    </div>

                    <!-- New Date -->
                    <div class="form-group">
                        <label for="appointment_date">New Appointment Date</label>
                       <input type="date" name="appointment_date" id="appointment_date"
                                class="form-control @error('appointment_date') is-invalid @enderror"
                                value="{{ old('appointment_date', $appointment->appointment_date) }}"
                                min="{{ date('Y-m-d') }}" required>
                            @error('appointment_date')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                    </div>

                    <!-- Old Time -->
                    <div class="form-group">
                        <label>Old Appointment Time</label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}" disabled readonly>
                    </div>

                    <!-- New Time -->
                    <div class="form-group">
                        <label for="appointment_time">New Appointment Time</label>
                        <input type="time" name="appointment_time" id="appointment_time"
                            class="form-control @error('appointment_time') is-invalid @enderror"
                            value="{{ old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i')) }}"
                            required>
                        @error('appointment_time')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        @error('appointment_time')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <!-- Reason -->
                    <div class="form-group">
                        <label for="reason">Reason for Rescheduling</label>
                        <textarea name="reason" id="reason" rows="3"
                                  class="form-control @error('reason') is-invalid @enderror"
                                  required>{{ old('reason') }}</textarea>
                        @error('reason')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit Reschedule</button>
                        <button type="button" class="btn btn-danger text-danger" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reopen modal on error -->
@if($errors->any())
<script>
    $(document).ready(function () {
        $('#exampleModalCenter').modal('show');
    });
    //mode input validation
    

</script>
@endif

@endsection
