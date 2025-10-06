@extends('patient.header');
@include('sweetalert::alert')
@section('styles')
<link href="{{ asset('assets/assets/css/components/custom-modal.css') }}" rel="stylesheet" type="text/css">
 <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/animate/animate.css')}}">
@endsection
@section('content')
    <div class="col-lg-12 layout-spacing">
        <div class="statbox widget box box-shadow">
            <div class="widget-header">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                        <h4>Patient Appointment Form</h4>
                    </div>
                </div>
            </div>
            <div class="widget-content widget-content-area">
                <form class="needs-validation" novalidate action="{{ route('patient.storeAppointment') }}" method='post'>
                    @csrf

                    <div id="circle-basic" class="">
                        <h3>Patient Identification</h3>
                        <section>
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom01">Firstname</span></label>
                                    
                                       <input type="text" class="form-control" id="validationCustom01" name='first_name'
                                        value={{ Auth::user()->first_name }} readOnly> 
                                  
                                    
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom01">Last Name</label>
                                    <input type="text" class="form-control" id="validationCustom01" name='last_name'
                                        value='{{ Auth::user()->last_name}}' readOnly>
                                </div>
                                  <div class="col-md-4 mb-4">
                                    <label for="validationCustomUsername">Date of Birth  </label>
                                    <div class="input-group">  
                                        <input type="text" class="form-control" id="validationCustom02"  name='date_of_birth' maxlength="10" value="{{ $patient->date_of_birth }}" readonly>
                                        <div class="invalid-feedback">
                                            Please choose a date of birth.
                                          
                                </div>
                                    </div>
                                </div>
                                </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom01">Gender</label>
                                    <select class="form-control basic" id="gender" name='gender'>
                                        <option disabled selected="selected"> {{ $patient->gender }}</option>
                                    </select>

                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom02">Address<span style='color:red'>*</span></label>
                                    <input type="text" class="form-control" id="validationCustom02" placeholder="Address" name='gender' maxlength="25" value="{{ $patient->address }}" readonl>
                                    <div class="valid-feedback">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustomUsername">Emergency  Contact  </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupPrepend">+250</span>
                                        </div>
                                        <input type="text" class="form-control" id="validationCustomUsername" name='emergency_contact' value="{{ $patient->emergency_contact }}" placeholder="7XXXXXXXX" aria-describedby="inputGroupPrepend" maxlength="10" required>
                                        <div class="invalid-feedback">
                                            Please choose a numbert.
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </section>
                        <h3>Second Step Basic for Appointment </h3>
                        <section>
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom01">Patient Email<span style='color:red'>*</span></label>

                                    <input type="text" class="form-control" id="validationCustom02"  value="{{ Auth::user()->email}}" name='email' maxlength="30" required>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="validationCustom02">Select Doctor<span style='color:red'>*</span></label>
                                        
                                     <select class="form-control basic" id="doctor" name='doctor'>
                                          <option disabled selected="selected"> ...Choose Doctor</option>
                                  @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">{{ $doctor->first_name }} {{ $doctor->last_name }}</option>
                                @endforeach
                                     </select>
                                    <div class="valid-feedback">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                  <label for="validationCustom02">Clinic Name<span style='color:red'>*</span></label>
                                  <input type="text" class="form-control" id="validationCustom02"  value='Orion Clinic' maxlength="19" readonly> >
                                  <div class="valid-feedback">
                                  </div>
                              </div>
                            <div class="col-md-4 mb-4">
                              <label for="validationCustom01">Blood Group<span style='color:red'>*</span></label>
                              <select class="form-control basic " name='blood_group' id='blood_group'>
                                <option selected="selected">..Choose Blood Group..</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>

                            </select>

                          </div>
                          <div class="col-md-4 mb-4">
                              <label for="validationCustom04">Desability</label>
                              <select class="form-control basic" name='desability' id='Desability'>
                                <option selected="selected">..Choose Desability..</option>
                                <option value="None">None</option>
                                <option value="Visual Impairment">Visual Impairment</option>
                                <option value="Hearing Impairment">Hearing Impairment</option>
                                <option value="Mobility Impairment">Mobility Impairment</option>
                                <option value="Cognitive Impairment">Cognitive Impairment</option>
                                <option value="Other">Other</option>
                            </select>
                            <div class="invalid-feedback">
                                Please provide a valid Desability.
                            </div>
                        </div>
                      </div>
                       </section>
                        <h3>Appointment Information</h3>
                        <section>
                          <div class="form-row">
                            <div class="col-md-4 mb-4">
                              <label for="validationCustom05">Appointment Date</label>
                              <input type="date" class="form-control" id="validationCustom02"  name='appointment_date' maxlength="10" required 
                              min="{{ date('Y-m-d') }}">
                              <div class="valid-feedback">
                                </div>
                          </div>
                          <div class="col-md-4 mb-4">
                            <label for="validationCustom01">Appointment Time<span style='color:red'>*</span></label>
                            <input type="time" class="form-control" id="validationCustom02"  name='appointment_time' maxlength="8" required
                            min="09:00" max="17:00">
                            <div class="invalid-feedback">
                                Please provide a valid time.
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                          <label for="validationCustom02">Appointment Type<span style='color:red'>*</span></label>
                            <select class="form-control basic" id="appointment_type" name='appointment_type'>
                                <option disabled selected="selected"> ...Choose</option>
                                <option value="In-person">In-person</option>
                                <option value="Virtual">Virtual</option>
                            </select>
                            <div class="valid-feedback">

                        
                            </div>
                    </div>
                      <div class="col-md-4 mb-4">
                        <label for="validationCustom02">Reasson<span style='color:red'>*</span></label>
                        <textarea class="form-control" id="validationCustom02"  name='reasson' cols=150 rows="4"></textarea>
           
                        <div class="invalid-feedback">
                            Please provide a valid Reasson.
                        </div>
                    </div>
                          </div>
                            <button id="custom-message" class="mr-2 btn btn-success  float-xl-right fn" style="top:30%">  Submit info</button>
                        </section>
                    </div>
                </form>
            </div>
        </div>
    </div>
   
  @section('javascript')
  <script src="{{ asset('assets/plugins/blockui/jquery.blockUI.min.js')}}"></script>
  <script src="{{ asset('assets/plugins/blockui/custom-blockui.js')}}"></script>
  @endsection

    <script src="{{ asset('assets/plugins/file-upload/file-upload-with-preview.min.js')}}"></script>
@endsection
@section('javascript')
<script src="{{ asset('assets/plugins/jquery-step/jquery.steps.min.js')}}"></script>
<script src="{{ asset('assets/plugins/jquery-step/custom-jquery.steps.js')}}"></script>
<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.getElementsByClassName('needs-validation');
            // Loop over them and prevent submission
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

</script>
@endsection
