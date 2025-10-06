<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Doctor\doctorDashboardController;
use App\Http\Controllers\patient\PatientDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\Auth\RegisteredUserController;


// Authentication Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [RegisteredUserController::class, 'show'])->name('register');   
 Route::post('/register', [RegisteredUserController::class, 'store'])->name('register');



// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');

    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    //all doctors
    Route::get('/allDoctors', [AdminDashboardController::class, 'allDoctors'])->name('allDoctors');
    //view doctor profile
    Route::get('/viewDoctorProfile/{id}', [AdminDashboardController::class, 'viewDoctorProfile'])->name('viewDoctorProfile');
    Route::get('/admin/profile/{id}', [AdminDashboardController::class, 'profile'])->name('profile');  
    Route::put('/admin/update/{id}', [AdminDashboardController::class, 'updateProfile'])->name('update');
    //enactivate doctor
    Route::post('/desactivateDoctor/{id}', [AdminDashboardController::class, 'desactivateDoctor'])->name('desactivateDoctor');
    //activate doctor
    Route::post('/activateDoctor/{id}', [AdminDashboardController::class, 'activateDoctor'])->name('activateDoctor');
    //all patients
    Route::get('/allPatients', [AdminDashboardController::class, 'allPatients'])->name('allPatients');
    //all appointments
    Route::get('/Appointment', [AdminDashboardController::class, 'allAppointments'])->name('appointment');
    
    Route::get('/allAppointments/{id}', [AdminDashboardController::class, 'viewAppointmentDetails'])->name('allAppointments');
    //send sms
    Route::post('/sendSms', [AdminDashboardController::class, 'sendSms'])->name('sendSms');
   


});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
     Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [doctorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments', [doctorDashboardController::class, 'appointments'])->name('appointments');
    Route::get('/profile', [doctorDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [doctorDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/availability', [DoctorDashboardController::class, 'availability'])->name('availability');
    Route::post('/availability', [doctorDashboardController::class, 'updateAvailability'])->name('availability.update');
    //all Appointments
    Route::get('/appointments', [doctorDashboardController::class, 'appointments'])->name('appointments');
    //Approved Appointments
    Route::get('/appointments/approved', [doctorDashboardController::class, 'approvedAppointments'])->name('approved');
    //Cancel Appointment
    Route::get('/appointments/{id}', [doctorDashboardController::class, 'cancelAppointment'])->name('cancel');
    //confirmAppointment
     Route::get('/confirmAppointment/{id}', [doctorDashboardController::class, 'confirmAppointment'])->name('confirm');
      // pending appointment
    Route::get('/pendingAppointments/{id}', [doctorDashboardController::class, 'pendingAppointments'])->name('pending');
    //completed Appointment
    Route::get('/completed', [doctorDashboardController::class, 'completed'])->name('completed');
    //cancelled
    Route::get('/cancelledAppointments', [doctorDashboardController::class, 'cancelled'])->name('cancelledAppointments');

     Route::get('/complete/{id}', [doctorDashboardController::class, 'complete'])->name('complete');
    



});

// Patient Routes
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
     Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments', [PatientDashboardController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/create', [PatientDashboardController::class, 'createAppointment'])->name('appointments.create');
    Route::post('/appointments', [PatientDashboardController::class, 'storeAppointment'])->name('appointments.store');
    Route::get('/doctors', [PatientDashboardController::class, 'doctors'])->name('doctors');
    Route::get('/profile', [PatientDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [PatientDashboardController::class, 'updateProfile'])->name('profile.update');
    //appointment register
    Route::get('/appointmentRegister', [PatientDashboardController::class, 'appointmentRegister'])->name('appointmentRegister');
    //store appointment
    Route::post('/storeAppointment', [PatientDashboardController::class, 'storeAppointment'])->name('storeAppointment');
    //myAppointment
    Route::get('/myAppointment', [PatientDashboardController::class, 'allAppointment'])->name('myAppointment');
    //view appointment details
    Route::get('/viewAppointmentDetails/{id}', [PatientDashboardController::class, 'viewAppointmentDetails'])->name('viewAppointmentDetails');
    //reschedule appointment
    Route::get('/rescheduleAppointment/{id}', [PatientDashboardController::class, 'rescheduleAppointment'])->name('rescheduleAppointment');
    Route::post('/rescheduleStoreAppointment/{id}', [PatientDashboardController::class, 'rescheduleStoreAppointment'])->name('rescheduleStoreAppointmenta');
});

require __DIR__.'/auth.php';
