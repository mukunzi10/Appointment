@extends('layouts.indexheader')
@section('content')

{{-- SweetAlert2 CDN --}}
<script src="{{ asset('https://cdn.jsdelivr.net/npm/sweetalert2@11') }}"></script>

<div class="accountbg">
    <div class="content-center">
        <div class="content-desc-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="text-muted text-center font-18"><b>General Login Hire</b></h4>

                                <div class="p-2">
                                    <form id="login-form" method="POST">
                                        @csrf

                                        <div class="form-group row">
                                            <div class="col-12">
                                                <label for="email">Email Address</label>
                                                <input id="email" name="email" type="email"
                                                       class="form-control"
                                                       placeholder="Ex:test@gmail.com"
                                                       value="{{ old('email', Session::get('VeririedEmail')) }}" required>
                                                <span class="text-danger small error-text email_error"></span>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-12">
                                                <label for="password">Password</label>
                                                <input id="password" name="password" type="password"
                                                       class="form-control"
                                                       placeholder="Password" required>
                                                <span class="text-danger small error-text password_error"></span>
                                            </div>
                                        </div>

                                        <!-- Show password -->
                                        <div class="form-group row">
                                            <div class="col-12">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="customCheck1" onclick="togglePassword()">
                                                    <label class="custom-control-label" for="customCheck1">Show Password</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Forgot password -->
                                        <div class="form-group row">
                                            <div class="col-12">
                                                <a href="{{ route('password.request') }}" class="text-muted float-right"><small>Forgot your password?</small></a>
                                            </div>
                                        </div>

                                        <div class="form-group text-center row m-t-20">
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary btn-block waves-effect waves-light">Sign In</button>
                                            </div>
                                        </div>

                                        <div class="form-group m-t-10 mb-0 row">
                                            <div class="col-sm-12 text-center">
                                                    <a href="{{ route('register') }}" class="text-muted">
                                                    <i class="mdi mdi-account-circle"></i> I don't have an account
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div> {{-- p-2 --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
        </div>
    </div>
</div>

@endsection

{{-- Password toggle --}}
<script>
function togglePassword() {
    let x = document.getElementById("password");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

{{-- AJAX Login --}}
<script src="{{ asset('assets/jquery-3.6.0.min.js') }}"></script>
<script>
$(document).ready(function() {
    $('#login-form').on('submit', function(e) {
        e.preventDefault();

        // clear old errors
        $('.error-text').text('');

        $.ajax({
            type: 'POST',
            url: "{{ route('login') }}",
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Login Successful',
                    text: response.message || 'Redirecting...',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => {
                    window.location.href = response.redirect || "{{ url('/') }}";
                });
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Laravel validation errors
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('.' + key + '_error').text(value[0]);
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        html: Object.values(errors).flat().join('<br>'),
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 5000
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong. Please try again.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 4000
                    });
                }
            }
        });
    });
});
</script>
