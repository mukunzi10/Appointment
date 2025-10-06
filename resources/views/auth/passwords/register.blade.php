@extends('layouts.app') {{-- or your main layout --}}
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">Register</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Common fields --}}
                        <div class="form-group mb-3">
                            <label for="name">Full Name <span class="text-danger">*</span></label>
                            <input id="name" type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name') }}" required autofocus>
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input id="email" type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required>
                            @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password">Password <span class="text-danger">*</span></label>
                            <input id="password" type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   name="password" required>
                            @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password_confirmation">Confirm Password</label>
                            <input id="password_confirmation" type="password" 
                                   class="form-control" name="password_confirmation" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="phone">Phone</label>
                            <input id="phone" type="text" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   name="phone" value="{{ old('phone') }}">
                            @error('phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="address">Address</label>
                            <input id="address" type="text" 
                                   class="form-control @error('address') is-invalid @enderror" 
                                   name="address" value="{{ old('address') }}">
                            @error('address') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="date_of_birth">Date of Birth</label>
                            <input id="date_of_birth" type="date" 
                                   class="form-control @error('date_of_birth') is-invalid @enderror" 
                                   name="date_of_birth" value="{{ old('date_of_birth') }}">
                            @error('date_of_birth') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        {{-- Role selection --}}
                        <div class="form-group mb-3">
                            <label for="role">Register as <span class="text-danger">*</span></label>
                            <select id="role" name="role" 
                                    class="form-control @error('role') is-invalid @enderror" required>
                                <option value="" disabled selected>-- Choose Role --</option>
                                <option value="patient" {{ old('role')=='patient' ? 'selected' : '' }}>Patient</option>
                                <option value="doctor"  {{ old('role')=='doctor' ? 'selected' : '' }}>Doctor</option>
                            </select>
                            @error('role') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        {{-- Doctor fields (hidden until doctor is chosen) --}}
                        <div id="doctor-fields" style="display: none;">
                            <h5 class="mt-3">Doctor Information</h5>

                            <div class="form-group mb-3">
                                <label for="specialization">Specialization <span class="text-danger">*</span></label>
                                <input id="specialization" type="text" 
                                       class="form-control @error('specialization') is-invalid @enderror" 
                                       name="specialization" value="{{ old('specialization') }}">
                                @error('specialization') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="license_number">License Number</label>
                                <input id="license_number" type="text" 
                                       class="form-control @error('license_number') is-invalid @enderror" 
                                       name="license_number" value="{{ old('license_number') }}">
                                @error('license_number') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="experience_years">Experience (Years)</label>
                                <input id="experience_years" type="number" min="0" max="50"
                                       class="form-control @error('experience_years') is-invalid @enderror" 
                                       name="experience_years" value="{{ old('experience_years') }}">
                                @error('experience_years') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="qualifications">Qualifications</label>
                                <textarea id="qualifications" 
                                          class="form-control @error('qualifications') is-invalid @enderror" 
                                          name="qualifications">{{ old('qualifications') }}</textarea>
                                @error('qualifications') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="consultation_fee">Consultation Fee</label>
                                <input id="consultation_fee" type="number" step="0.01" 
                                       class="form-control @error('consultation_fee') is-invalid @enderror" 
                                       name="consultation_fee" value="{{ old('consultation_fee') }}">
                                @error('consultation_fee') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- Patient fields (hidden until patient is chosen) --}}
                        <div id="patient-fields" style="display: none;">
                            <h5 class="mt-3">Patient Information</h5>

                            <div class="form-group mb-3">
                                <label for="blood_group">Blood Group</label>
                                <select id="blood_group" name="blood_group" 
                                        class="form-control @error('blood_group') is-invalid @enderror">
                                    <option value="">-- Select --</option>
                                    <option value="A+" {{ old('blood_group')=='A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ old('blood_group')=='A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ old('blood_group')=='B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ old('blood_group')=='B-' ? 'selected' : '' }}>B-</option>
                                    <option value="AB+" {{ old('blood_group')=='AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ old('blood_group')=='AB-' ? 'selected' : '' }}>AB-</option>
                                    <option value="O+" {{ old('blood_group')=='O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ old('blood_group')=='O-' ? 'selected' : '' }}>O-</option>
                                </select>
                                @error('blood_group') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="emergency_contact">Emergency Contact</label>
                                <input id="emergency_contact" type="text" 
                                       class="form-control @error('emergency_contact') is-invalid @enderror" 
                                       name="emergency_contact" value="{{ old('emergency_contact') }}">
                                @error('emergency_contact') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="medical_history">Medical History</label>
                                <textarea id="medical_history" 
                                          class="form-control @error('medical_history') is-invalid @enderror" 
                                          name="medical_history">{{ old('medical_history') }}</textarea>
                                @error('medical_history') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success w-100">Register</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Script to toggle doctor/patient fields --}}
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
    toggleFields(); // run on page load in case old value is set
});
</script>
@endsection
