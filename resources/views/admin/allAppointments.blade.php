@extends('admin.header')
@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing" id="cancel-row">

    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h5 class='text-primary'> All Appointment informaions </h5>
            <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>N0</th>
                        <th>Appointment Date</th>
                        <th> Appointment Time</th>
                         <th>appointment_type</th>
                        <th>Doctor</th>
                        <th>Doctor Contact</th>
                        <th>Status</th>
                        <th>Read More</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0; ?>

                    @foreach ($data as $item)
                    <tr>
                      
                        <td>
                            {{ $i=$i+1 }}
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->appointment_date)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->appointment_time )->format('H:i') }}</td>
                        <td>{{ $item->appointment_type }}</td>
                        <td>{{ $item->doctor->user->first_name}} {{ $item->doctor->user->last_name }}</td>
                        <td> {{ $item->doctor->user->phone }}</td>
                        <td>
                            @if($item->status == 'pending')
                            <a class="dropdown-item" href="javascript:void(0);">
                                        {{-- <form  action="{{ route('admin.deleteCitizen',$item->id) }}"> --}}
                                            <form  action="">
                                            @csrf
                                            <button type="submit" class="btn btn badge badge-primary " onclick="return confirm('Do you want to confirm this  Appointment ?')">pending</button>
                                        </form>

                                    </a>
                            @elseif($item->status == 'confirmed')
                            <span class="badge badge-success">Confirmed</span>
                            @elseif($item->status == 'cancelled')
                            <span class="badge badge-danger">Cancelled</span>
                            @else
                            <span class="badge text-success">Completed</span>
                            @endif
                        </td>
                       <td>
                        <button class="btn btn-info btn-sm viewAppointmentBtn" data-id="{{ $item->id }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                       </td>
                    </tr>
                    @endforeach 

                
                </tbody>
            </table>
        </div>
    </div>

</div>
<!-- Modal -->
<!-- Appointment Details Modal -->
<div class="modal fade" id="appointmentDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Appointment Details</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body" id="appointmentDetailsContent">
        <div class="text-center p-4">
          <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <p class="mt-2">Loading appointment details...</p>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script>
$(document).ready(function () {
    $(document).on('click', '.viewAppointmentBtn', function () {
        const appointmentId = $(this).data('id');
        $('#appointmentDetailsContent').html(`
            <div class="text-center p-4">
              <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
              </div>
              <p class="mt-2">Loading appointment details...</p>
            </div>
        `);
        $('#appointmentDetailsModal').modal('show');

        $.ajax({
            url: `/admin/allAppointments/${appointmentId}`,
            method: 'GET',
            success: function (response) {
                if (response.status === 'success') {
                    const appointment = response.appointment;
                    const patient = appointment.patient?.user;
                    const doctor = appointment.doctor?.user;

                    let html = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6><strong>Patient Information</strong></h6>
                                <p><strong>Name:</strong> ${patient.first_name} ${patient.last_name}</p>
                                <p><strong>Email:</strong> ${patient.email}</p>
                                <p><strong>Phone:</strong> ${patient.phone}</p>
                            </div>
                            <div class="col-md-6">
                                <h6><strong>Doctor Information</strong></h6>
                                <p><strong>Name:</strong> ${doctor.first_name} ${doctor.last_name}</p>
                                <p><strong>Specialization:</strong> ${appointment.doctor.specialization}</p>
                                <p><strong>Phone:</strong> ${doctor.phone}</p>
                            </div>
                        </div>
                        <hr>
                        <h6><strong>Appointment Details</strong></h6>
                        <p><strong>Date:</strong> ${appointment.appointment_date}</p>
                        <p><strong>Time:</strong> ${appointment.appointment_time}</p>
                        <p><strong>Type:</strong> ${appointment.appointment_type}</p>
                        <p><strong>Status:</strong> ${appointment.status}</p>
                        <p><strong>Description:</strong> ${appointment.description ?? 'N/A'}</p>
                    `;

                    $('#appointmentDetailsContent').html(html);
                } else {
                    $('#appointmentDetailsContent').html('<div class="alert alert-danger">Unable to load appointment data.</div>');
                }
            },
            error: function () {
                $('#appointmentDetailsContent').html('<div class="alert alert-danger">Error loading appointment data.</div>');
            }
        });
    });
});
</script>


@endsection


