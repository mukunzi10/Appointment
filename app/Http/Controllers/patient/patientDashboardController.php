<?php

namespace App\Http\Controllers\patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\patient;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
class patientDashboardController extends Controller
{
    //
    public function index()
    {
        return view('patient.dashBoard');
    }
    //appointment 
    public function appointmentRegister()  
    {
        $doctors = DB::table('doctors')
         ->join('users', 'users.id', '=', 'doctors.user_id')
        ->select('doctors.id', 'users.first_name', 'users.last_name', 'users.email', 'users.phone')
        ->get();
        $patient=Patient::where('user_id', auth()->id())->first();
        return view('patient.appointmentReg', compact('doctors','patient'));
    }
    //My Appointment
    public function allAppointment(){
    // 1. Get the authenticated patient's ID
    $patient = Patient::where('user_id', Auth::id())->first();

    if (!$patient) {
        return response()->json(['message' => 'No patient profile found.'], 404);
    }

    // 2. Get appointments with doctor + doctor's user info
    $data = Appointment::with(['doctor.user'])
        ->where('patient_id', $patient->id)
        ->orderBy('appointment_date', 'asc')
        ->get();
            $AlertType= 'success';
    Alert::toast('Done successfuly ! ',  $AlertType);
            return view('patient.allAppointments', compact('data'));
    }
    //view appointment details
    public function viewAppointmentDetails($id){
        $appointment = Appointment::with(['doctor.user', 'patient.user'])->find($id);

        if (!$appointment) {
            return response()->json(['message' => 'Appointment not found.'], 404);
        }
        // Ensure the authenticated user is the owner of the appointment
        $patient = Patient::where('user_id', Auth::id())->first();
        if ($appointment->patient_id !== $patient->id) {
            
            return response()->json(['message' => 'Unauthorized access.'], 403);
        }
        //display view with appointment details
        //alert
        $AlertType= 'info';
        Alert::toast('More Appointment Information ! ',  $AlertType);
        return view('patient.viewAppointmentDetails', ['appointment' => $appointment]);

    }
    // reschedule appointment
    public function rescheduleAppointment($id){
        $appointment = Appointment::with(['doctor.user', 'patient.user'])->find($id);

        if (!$appointment) {
            return response()->json(['message' => 'Appointment not found.'], 404);
        }
        // Ensure the authenticated user is the owner of the appointment
        $patient = Patient::where('user_id', Auth::id())->first();
        if ($appointment->patient_id !== $patient->id) {
            
            return response()->json(['message' => 'Unauthorized access.'], 403);
        }
        $doctors = DB::table('doctors')
         ->join('users', 'users.id', '=', 'doctors.user_id')
        ->select('doctors.id', 'users.first_name', 'users.last_name', 'users.email', 'users.phone')
        ->get();
        //display view with appointment details
        //alert
        $AlertType= 'info';
        Alert::toast('Reschedule Appointment ! ',  $AlertType);
        return view('patient.viewAppointmentDetails', compact('doctors','appointment'));  
    }
    //reschedule store appointment
    public function rescheduleStoreAppointment(Request $request, $id)
    {
     
        $request->validate([
            'doctor_id' => 'required',
            'appointment_date' => 'required',
            'appointment_time' => 'required',
            // 'appointment_type' => 'required|string|max:255',
             'reasson' => 'nullable|string|max:1000',
        ],
        [
            'doctor_id.required' => 'Please select a doctor.',
            'appointment_date.required' => 'Please select an appointment date.',
            'appointment_time.required' => 'Please select an appointment time.',
            // 'appointment_type.required' => 'Please specify the type of appointment.',
            'reasson.max' => 'The reason cannot exceed 1000 characters.',
        ]

    );
    

        $appointment = Appointment::find($id);
  

        if (!$appointment) {
            return response()->json(['message' => 'Appointment not found.'], 404);
        }

        // Ensure the authenticated user is the owner of the appointment
        $patient = Patient::where('user_id', Auth::id())->first();
        if ($appointment->patient_id !== $patient->id) {
            return response()->json(['message' => 'Unauthorized access.'], 403);
        }
    

        // Update appointment details
        $appointment->doctor_id = $request->doctor_id;
        $appointment->appointment_date = $request->appointment_date;
        $appointment->appointment_time = $request->appointment_time;
        $appointment->appointment_type = $request->appointment_type;
        $appointment->reason = $request->reasson;
        $appointment->status = 'pending'; // Reset status to pending after rescheduling
        $appointment->save();

        $AlertType = 'success';
        Alert::toast('Appointment Rescheduled successfully', $AlertType);
        return redirect()->route('patient.myAppointment')->with('success', 'Appointment rescheduled successfully and is pending approval.');
    }

    //store Appointment
    public function storeAppointment(Request $request)
    {
        //  return $request->doctor;
        $request->validate([
            'email' => 'required|email',
            'doctor' => 'required',
            // 'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_date' => 'required',
            'appointment_time' => 'required',
            'appointment_type' => 'required|string|max:255',
            'reasson' => 'nullable|string|max:1000',
        ])
        ;

        // Find patient by email
        $patient = DB::table('patients')
            ->join('users', 'users.id', '=', 'patients.user_id')
            ->where('users.email', $request->email)
            ->select('patients.id')
            ->first();

        if (!$patient) {
                $AlertType= 'success';
            Alert::toast('No patient found with this email! ',  $AlertType);
            return back()->withErrors(['email' => 'No patient found with this email.'])->withInput();
        }
        $appointment = new Appointment();
        $appointment->patient_id = $patient->id;
        $appointment->doctor_id = $request->doctor;
        $appointment->appointment_date = $request->appointment_date;
        $appointment->appointment_time = $request->appointment_time;
        $appointment->appointment_type = $request->appointment_type;
        $appointment->reason = $request->reasson;
        $appointment->status = 'pending'; // Default status
        $appointment->save();
        $AlertType = 'success';
        Alert::toast('Appointment Sended successfully', $AlertType);
        return redirect()->route('patient.dashboard')->with('success', 'Appointment booked successfully and is pending approval.');
    }




}
