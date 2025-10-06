<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\Patient;


class AdminDashboardController extends Controller
{
    //
    public function index()
    {
           return view('admin.dashBoard', [
        'doctorCount' => Doctor::count(),
        'patientCount' => Patient::count(),
        'appointmentCount' => Appointment::count(),
        'recentAppointments' => Appointment::with(['doctor.user', 'patient.user'])
                                           ->latest()
                                           ->take(5)
                                           ->get()
    ]);
       
    }
    //SMS

public function sendSms(Request $request)
{
    $request->validate([
        'message' => 'required|string|max:160',
        'phone' => 'required|string|max:15',
    ]);
     //send SMS
             $key1=config('app.sms_key');
                $response=Http::withHeaders([
                    'x-api-key'=>$key1
                ])->post('https://api.mista.io/sms',[
                    'to'=>'25'.$request->phone,
                    'from'=>'E-Notifier',
                    'unicode'=>'0',
                    'sms'=>'Dear'.'    '.$request->phone.''.$request->message.' ',
                    'action'=>'send-sms'
                ]);
    if ($response->successful()) {

        return response()->json([
    'status' => 'success',
    'message' => 'SMS sent'
]);
    } 
    else {
        return response()->json([
    'status' => 'error',
    'message' => 'Failed to send SMS'
]);
    }

       
}

    //all doctors
    public function allDoctors()  
    {
       $users = User::where('role', 'doctor')->get();

        Alert::toast('All Doctors are here! ',  'info');
        return view('admin.allUsers', compact('users'));

         
    }
    //view doctor profile
    public function viewDoctorProfile($id)
    {
        $user = User::findOrFail($id);
        if ($user->role !== 'doctor') {
            abort(404); // or handle the error as needed
        }
        $doctor = $user->doctor; // Assuming a one-to-one relationship
       //model 
        return view('admin.allUsers', compact('user', 'doctor'));  
    }
   
  public function profile($id)
{
    $user = User::with('doctor')->find($id);

    if (!$user || !$user->doctor) {
        return response()->json(['status' => 'error', 'message' => 'Doctor not found.']);
    }

    return response()->json([
        'status' => 'success',
        'user' => $user,
    ]);
}
//update profile
public function updateProfile(Request $request, $id)
{
      $validatedData = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'specialization' => 'nullable|string|max:255',
        // Add other fields as necessary
    ]);

   $user = User::findOrFail($id);
    $user->update([
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'email'      => $request->email,
        'phone'      => $request->phone,
    ]);

    $doctor = $user->doctor;
    $doctor->update([
        'specialization'   => $request->specialization,
    ]);

    return response()->json(['status' => 'success', 'user' => $user]);
}
//desactivate doctor account
public function desactivateDoctor($id)
{
    
    $doctor = Doctor::findOrFail($id);
    $doctor->status = 'desactive'; // or however you represent deactivation
    $doctor->save();

    return redirect()->back()->with('success', 'Doctor account deactivated successfully.');
}
//activate doctor account
public function activateDoctor($id)
{
    $doctor = Doctor::findOrFail($id);
    $doctor->status = 'active'; // or however you represent activation
    $doctor->save();

    return redirect()->back()->with('success', 'Doctor account activated successfully.');
}

public function allPatients()  
    {
       $users = User::where('role', 'patient')->get();

    alert()->success('Success', 'All Patients are here');
        return view('admin.allPatients', compact('users'));

         
    }
// all appointments with patients
public function allAppointments()
{
    $data = Appointment::with('patient', 'doctor')->get();
    return view('admin.allAppointments', compact('data'));
}
//view appointment details
public function viewAppointmentDetails($id)
{
    
       $appointment = Appointment::with(['patient.user', 'doctor.user'])->find($id);

    if (!$appointment) {
        return response()->json([
            'status' => 'error',
            'message' => 'Appointment not found'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'appointment' => $appointment
    ]);

}

}    //end of class
