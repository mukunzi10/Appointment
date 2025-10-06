@extends('admin.header')

@section('content')
@include('sweetalert::alert')
<div class="row layout-top-spacing" id="cancel-row">
    {{-- users who is doctor --}}
    <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
        <div class="widget-content widget-content-area br-6">
            <h5 class='text-primary'> All Doctor informations </h5>
            <table id="html5-extension" class="table table-hover non-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>License Number</th>
                        <th>Experience Years</th>
                        <th>Qualifications</th>
                        <th>View Profile</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0; ?>
                    @foreach ($users as $item)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $item->first_name }}</td>
                            <td>{{ $item->last_name }}</td>
                            <td>{{ $item->doctor->license_number }}</td>
                            <td>{{ $item->doctor->experience_years }}</td>
                            <td><?php echo substr( $item->doctor->qualifications,0,14);?></td>
                            <td>
                                <button class="btn btn-primary viewDoctorBtn" 
                                        data-toggle="modal" 
                                        data-target="#doctorProfileModal"  
                                        data-id="{{ $item->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                         class="feather feather-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </td>
                            <td>
                                @if( $item->doctor->status =='active')
                                <form action="{{ route('admin.desactivateDoctor',$item->doctor->id) }}" method="POST">
                                    @csrf
                                    @method('POST')

                                    <button type="submit" class="btn badge badge-success" onclick="return confirm('Do you want to desactive this Doctor ?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                             class="feather feather-check-circle" 
                                                style="color: green;">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                        </svg>
                                    </button>
                                </form>
                                @endif
                                @if( $item->doctor->status =='desactive')
                                <form action="{{ route('admin.activateDoctor',$item->doctor->id) }}" method="POST">
                                    @csrf
                                    @method('POST')

                                    <button type="submit" class="btn badge badge-danger" onclick="return confirm('Do you want to active this Doctor ?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                             class="feather feather-x-circle" 
                                                style="color: red;">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="15" y1="9" x2="9" y2="15"></line>
                                            <line x1="9" y1="9" x2="15" y2="15"></line>
                                        </svg>
                                    </button>   
                                </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Doctor Profile Modal -->
<div class="modal fade" id="doctorProfileModal" tabindex="-1" role="dialog" aria-labelledby="doctorProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title text-primary" id="doctorProfileModalLabel">Doctor Profile</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <div class="modal-body">
        <div id="doctorProfileContent">
          <p class="text-center">Loading...</p>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-info" id="openEditModal">Edit Info</button>
        <button type="button" class="btn btn-secondary text-danger" data-dismiss="modal">Close</button>
      </div>
      
    </div>
  </div>
</div>

<!-- Edit Doctor Profile Modal -->
<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
<!-- Edit Doctor Modal -->
<div class="modal fade" id="editDoctorModal" tabindex="-1" role="dialog" aria-labelledby="editDoctorModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title text-primary" id="editDoctorModalLabel">Edit Doctor Profile</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form id="editDoctorForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <input type="hidden" name="id" id="doctorId">

          <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" id="editFirstName" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" id="editLastName" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" id="editEmail" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" id="editPhone" class="form-control">
          </div>

          <div class="form-group">
            <label>Specialization</label>
            <input type="text" name="specialization" id="editSpecialization" class="form-control">
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save Changes</button>
          <button type="button" class="btn btn-secondary" id="backToProfile">Back</button>
          <button type="button" class="btn btn-secondary text-danger" data-dismiss="modal">Cancel</button>
        </div>
      </form>

    </div>
  </div>
</div>

</div>
<!-- End Edit Doctor Modal -->

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
{{-- <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>  --}}

<script>
$(document).ready(function () {
    console.log("jQuery loaded");

    // View profile click
    $(document).on('click', '.viewDoctorBtn', function(e) {
        e.preventDefault();
        let doctorId = $(this).data('id');

        $('#doctorProfileContent').html('<p class="text-center">Loading...</p>');
        $('#doctorProfileModal').modal('show');

        $.ajax({
            url: '/admin/admin/profile/' + doctorId,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.user) {
                    let user = response.user;
                    let doctor = user.doctor || {};

                    // Fill edit modal form fields
                    $('#doctorId').val(user.id);
                    $('#editFirstName').val(user.first_name);
                    $('#editLastName').val(user.last_name);
                    $('#editEmail').val(user.email);
                    $('#editPhone').val(user.phone);
                    $('#editSpecialization').val(doctor.specialization);
                    $('#editLicense').val(doctor.license_number);
                    $('#editExperience').val(doctor.experience_years);
                    $('#editQualifications').val(doctor.qualifications);

                    // Profile modal HTML
                    let html = `
                        <div class="container-fluid">
                            <div class="row mb-4">
                                <div class="col-12 text-center">
                                    <div style="width: 80px; height: 80px; border-radius: 50%; background: #007bff; color: white; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold;">
                                        ${user.first_name.charAt(0)}${user.last_name.charAt(0)}
                                    </div>
                                    <h4 class="mt-3">${user.first_name} ${user.last_name}</h4>
                                    <p class="text-muted">${doctor.specialization || 'General Practitioner'}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary"><strong>Personal Information</strong></h6>
                                    <p><strong>Email:</strong> ${user.email}</p>
                                    <p><strong>Phone:</strong> ${user.phone}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-success"><strong>Professional Information</strong></h6>
                                    <p><strong>Specialization:</strong> ${doctor.specialization || 'N/A'}</p>
                                    <p><strong>License Number:</strong> ${doctor.license_number || 'N/A'}</p>
                                    <p><strong>Experience Years:</strong> ${doctor.experience_years || 'N/A'}</p>
                                    <p><strong>Qualifications:</strong> ${doctor.qualifications || 'N/A'}</p>
                                    <p><strong>Status:</strong> ${doctor.status || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    $('#doctorProfileContent').html(html);

                    // Bind edit button
                    $('#openEditModal').off('click').on('click', function() {
                        $('#doctorProfileModal').modal('hide');
                        $('#editDoctorModal').modal('show');
                    });
                } else {
                    $('#doctorProfileContent').html('<div class="alert alert-danger">Doctor not found.</div>');
                }
            },
            error: function(xhr) {
                $('#doctorProfileContent').html('<div class="alert alert-danger">Error loading doctor profile.</div>');
            }
        });
    });

    // Handle form submit
    $('#editDoctorForm').on('submit', function(e) {
        e.preventDefault();
        let doctorId = $('#doctorId').val();
        let formData = $(this).serialize();

        $.ajax({
            url: '/admin/admin/update/' + doctorId,
            method: 'PUT',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Profile updated successfully!');
                    $('#editDoctorModal').modal('hide');
                    // Refresh profile modal
                    $('.viewDoctorBtn[data-id="' + doctorId + '"]').click();
                } else {
                    alert('Failed to update profile.');
                }
            },
            error: function() {
                alert('Error while updating profile.');
            }
        });
    });

});
// Back to profile from edit modal
$('#backToProfile').on('click', function() {
    $('#editDoctorModal').modal('hide');
    $('#doctorProfileModal').modal('show');
});
</script>
@endsection
