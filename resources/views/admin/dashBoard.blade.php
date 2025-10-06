@extends('admin.header')

@section('content')
@include('sweetalert::alert')

<div class="row layout-top-spacing">

    <!-- Stats Widgets -->
    <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <h5 class="text-primary">Doctors</h5>
                <h3>{{ $doctorCount }}</h3>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <h5 class="text-success">Patients</h5>
                <h3>{{ $patientCount }}</h3>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <h5 class="text-warning">Appointments</h5>
                <h3>{{ $appointmentCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">

             <button 
            class="btn btn-sm btn-success sendSmsBtn" 
            data-toggle="modal" 
            data-target="#composeSmsModal">
            <i class="fas fa-sms"></i> SMS
        </button>
        </div>
    </div>

</div>

<!-- Recent Appointments Table -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5>Recent Appointments</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Doctor</th>
                            <th>Patient</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentAppointments as $appt)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($appt->appointment_date)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}</td>
                            <td>{{ $appt->doctor->user->first_name ?? '' }} {{ $appt->doctor->user->last_name ?? '' }}</td>
                            <td>{{ $appt->patient->user->first_name ?? '' }} {{ $appt->patient->user->last_name ?? '' }}</td>
                            <td>
                                @if($appt->status === 'confirmed')
                                    <span class="badge badge-success">Confirmed</span>
                                @elseif($appt->status === 'cancelled')
                                    <span class="badge badge-danger">Cancelled</span>
                                @elseif($appt->status === 'completed')
                                    <span class="badge badge-primary">Completed</span>
                                @else
                                    <span class="badge badge-warning">Pending</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @if($recentAppointments->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center">No recent appointments.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- compose SMS Modal to Selected patient -->

<!-- Compose SMS Modal to Selected Patient -->
<div class="modal fade" id="composeSmsModal" tabindex="-1" role="dialog" aria-labelledby="composeSmsModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="sendSmsForm" method="POST" action=" ">
      @csrf
      <input type="hidden" name="patient_id" id="smsPatientId"> <!-- Filled dynamically -->
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="composeSmsModalLabel">
            <i class="fas fa-sms mr-2"></i>Compose SMS to Patient
          </h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        
        <div class="modal-body">
            <div class="form-group">
            <label for="smsPatientName">Patient Name</label>
                    <select id="smsPatientName" class="form-control">
            <option disabled selected value="">-- Select Patient --</option>
            @foreach ($recentAppointments as $item)
                <option 
                    value="{{ $item->patient->id }}" 
                    data-phone="{{ $item->patient->user->phone ?? '' }}">
                    {{ $item->patient->user->first_name }} {{ $item->patient->user->last_name }}
                </option>
            @endforeach
        </select> 
          </div>
            <div class="form-group">
            <label for="smsPhoneNumber">Phone Number</label>
            <input type="text" name="phone" id="smsPhoneNumber" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label for="smsMessage">Message</label>
            <textarea name="message" id="smsMessage" class="form-control" rows="4" required placeholder="Type your message here..."></textarea>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Send SMS</button>
        </div>
      </div>
    </form>
  </div>
</div>
<!-- End of Compose SMS Modal -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const patientSelect = document.getElementById('smsPatientName');
    const phoneInput = document.getElementById('smsPhoneNumber');

    // When dropdown changes, set phone number
    patientSelect.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const phone = selectedOption.getAttribute('data-phone') || '';
        phoneInput.value = phone;
    });

    //  When the SMS button is clicked
    $('.sendSmsBtn').on('click', function () {
        const patientId = $(this).data('id');

        // Set patient_id in the hidden input
        $('#smsPatientId').val(patientId);

        // Set dropdown to the matching patient
        $('#smsPatientName').val(patientId).change();

        // Show modal
        $('#composeSmsModal').modal('show');
    });

    //  Submit form
    $('#sendSmsForm').on('submit', function (e) {
        e.preventDefault();
        const formData = $(this).serialize();
        $.ajax({
            url: '/admin/sendSms',
            method: 'POST',
            data: formData,
           success: function (response) {
    //  Add this

            if (response.status === 'success') {
                alert('SMS sent successfully!');
                $('#composeSmsModal').modal('hide');
                $('#sendSmsForm')[0].reset();
                // Close modal
                $('#sendSmsForm button[type=submit]').prop('disabled', true);

            } else {
                alert('Failed to send SMS.');
            }
        },

            error: function () {
                alert('An error occurred while sending the SMS.');
            }
        });
    });
});
</script>

@endsection
