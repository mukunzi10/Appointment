@extends('layouts.indexheader') {{-- or your main layout --}}
@include('sweetalert::alert')

@section('content')

{{-- Validation errors via SweetAlert (server-side if redirected, not AJAX) --}}
@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: '{!! implode("<br>", $errors->all()) !!}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
        });
    </script>
@endif

<div class="accountbg">
    <div class="content-center">
        <div class="content-desc-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="container mt-2">
                        <div class="row justify-content-center">
                            <div class="col-md-8 card bg-light">
                                <div class="card shadow">
                                    <div class="card-header bg-primary text-white mb-60 pl-10"> 
                                        User Registration Page
                                    </div>

                                    <div class="card-body">
                                        <form id="registration-form" method="POST">
                                            @csrf

                                            {{-- Common fields --}}
                                            <div class="form-group mb-3">
                                                <label for="first_name">First Name <span class="text-danger">*</span></label>
                                                <input id="first_name" type="text" 
                                                    class="form-control" 
                                                    name="first_name" value="{{ old('first_name') }}" 
                                                    required autofocus placeholder="First name">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="last_name">Last Name</label>
                                                <input id="last_name" type="text" 
                                                    class="form-control" 
                                                    name="last_name" value="{{ old('last_name') }}" 
                                                    placeholder="Last name" required>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="phone">Phone</label>
                                                <input id="phone" type="text" 
                                                    class="form-control" 
                                                    name="phone" value="{{ old('phone') }}" 
                                                    placeholder="07xxxxxxxx" required
                                                    maxlength="10" pattern="07[0-9]{8}">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="email">Email <span class="text-danger">*</span></label>
                                                <input id="email" type="email" 
                                                    class="form-control" 
                                                    name="email" value="{{ old('email') }}" 
                                                    required placeholder="Email address">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="password">Password <span class="text-danger">*</span></label>
                                                <input id="password" type="password" 
                                                    class="form-control" 
                                                    name="password" required 
                                                    placeholder="At least 8 characters">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="password_confirmation">Confirm Password</label>
                                                <input id="password_confirmation" type="password" 
                                                    class="form-control" 
                                                    name="password_confirmation" required 
                                                    placeholder="Re-enter password">
                                            </div>

                                            {{-- Role selection --}}
                                            <div class="form-group mb-3">
                                                <label for="role">Select Role  <span class="text-danger">*</span></label>
                                                <select id="role" name="role" class="form-control" required>
                                                    <option value="" disabled selected>-- Choose Role --</option>
                                                    <option value="patient" {{ old('role')=='patient' ? 'selected' : '' }}>Patient</option>
                                                    <option value="doctor"  {{ old('role')=='doctor' ? 'selected' : '' }}>Doctor</option>
                                                </select>
                                            </div>

                                            {{-- Doctor fields --}}
                                            <div id="doctor-fields" style="display: none;">
                                                <h5 class="mt-3">Doctor Information</h5>
                                                <div class="form-group mb-3">
                                                    <label for="specialization">Specialization <span class="text-danger">*</span></label>
                                                    <input id="specialization" type="text" class="form-control" name="specialization" value="{{ old('specialization') }}">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="license_number">License Number</label>
                                                    <input id="license_number" type="text" class="form-control" name="license_number" value="{{ old('license_number') }}">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="experience_years">Experience (Years)</label>
                                                    <input id="experience_years" type="number" min="0" max="50" class="form-control" name="experience_years" value="{{ old('experience_years') }}">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="qualifications">Qualifications</label>
                                                    <textarea id="qualifications" class="form-control" name="qualifications">{{ old('qualifications') }}</textarea>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="consultation_fee">Consultation Fee</label>
                                                    <input id="consultation_fee" type="number" step="0.01" class="form-control" name="consultation_fee" value="{{ old('consultation_fee') }}">
                                                </div>
                                            </div>

                                            {{-- Patient fields --}}
                                            <div id="patient-fields" style="display: none;">
                                                <h5 class="mt-3">Patient Information</h5>
                                                <div class="form-group mb-3">
                                                    <label for="date_of_birth">Date of Birth</label>
                                                    <input id="date_of_birth" type="date" class="form-control" name="date_of_birth" value="{{ old('date_of_birth') }}"
                                                    min="{{ date('Y-m-d') }}">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="gender">Gender</label>
                                                    <select id="gender" name="gender" class="form-control">
                                                        <option value="">-- Select --</option>
                                                        <option value="Male" {{ old('gender')=='Male' ? 'selected' : '' }}>Male</option>
                                                        <option value="Female" {{ old('gender')=='Female' ? 'selected' : '' }}>Female</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="address">Address</label>
                                                    <input id="address" type="text" class="form-control" name="address" value="{{ old('address') }}" placeholder="Enter address">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="emergency_contact">Emergency Contact</label>
                                                    <input id="emergency_contact"  type="text" class="form-control" name="emergency_contact"  placeholder="07xxxxxxxx"
                                                    value="{{ old('emergency_contact') }}" maxlength="10" pattern="07[0-9]{8}">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="medical_history">Medical History</label>
                                                    <textarea id="medical_history" class="form-control" name="medical_history" placeholder="Enter medical history">{{ old('medical_history') }}</textarea>
                                                </div>
                                            </div>

                                            <div class="form-group mt-4">
                                                <button type="submit" class="btn btn-success w-100">Register</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div> {{-- col --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Toggle doctor/patient fields --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.getElementById('role');
    const doctorFields = document.getElementById('doctor-fields');
    const patientFields = document.getElementById('patient-fields');

    function toggleFields() {
        const role = roleSelect.value;
        doctorFields.style.display = (role === 'doctor') ? 'block' : 'none';
        patientFields.style.display = (role === 'patient') ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', toggleFields);
    toggleFields();
});
</script>

<script src="{{ asset('assets/jquery-3.6.0.min.js') }}"></script>

<script src="{{ asset('https://cdn.jsdelivr.net/npm/sweetalert2@11') }}"></script>

{{-- Submit form data with SweetAlert + Field-level validation --}}
<script>
$(document).ready(function() {
    $('#registration-form').on('submit', function(e) {
        e.preventDefault();

        // Clear old errors
        $('.text-danger').remove();
        $('.is-invalid').removeClass('is-invalid');

        $.ajax({
            type: 'POST',
            url: "{{ route('register') }}",
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Registration Successful',
                    text: response.message || 'You have registered successfully!',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                }).then(() => {
                    window.location.href = "{{ route('login') }}";
                });
            },
            error: function(xhr) {
                let errorMsg = 'An error occurred. Please try again.';
                let firstInvalidField = null;

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;
                    errorMsg = Object.values(errors).flat().join('<br>');

                    $.each(errors, function(field, messages) {
                        let input = $('[name="' + field + '"]');
                        if (input.length) {
                            input.addClass('is-invalid');
                            input.after('<small class="text-danger">' + messages[0] + '</small>');
                            if (!firstInvalidField) {
                                firstInvalidField = input;
                            }
                        }
                    });

                    // Focus + scroll to first invalid field
                    if (firstInvalidField) {
                        $('html, body').animate({ scrollTop: firstInvalidField.offset().top - 100 }, 500);
                        firstInvalidField.focus();
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: errorMsg,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true
                });
            }
        });
    });
});
</script>
@endsection
