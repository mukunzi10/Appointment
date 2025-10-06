<?php

namespace App\Http\Controllers\doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentConfirmedMail;
use Illuminate\Support\Facades\Http;


class DoctorDashboardController extends Controller
{
    /**
     * Show doctor dashboard
     */
    public function index()
    {
        
        return view('doctor.dashBoard'); // You can change this to doctor.dashboard if needed
    }

    /**
     * Show all appointments for the logged-in doctor, including patient info
     * 
     */
    public function appointments()
    {
      $doctor = DB::table('doctors')
            ->join('users','users.id','=','doctors.user_id')
            ->where('doctors.user_id', auth()->user()->id)
            ->select('doctors.id')
            ->first();
           
        $appointments = DB::table('appointments')
        ->join('patients', 'patients.id', '=', 'appointments.patient_id')
        ->join('users', 'users.id', '=', 'patients.user_id')
        ->join('doctors', 'doctors.id', '=', 'appointments.doctor_id')
        ->where('appointments.doctor_id','=',$doctor->id)
        ->select('appointments.id', 'appointments.appointment_date', 'appointments.appointment_time', 'appointments.appointment_type', 'appointments.status', 'appointments.reason', 
        'patients.date_of_birth','patients.gender','patients.address','patients.emergency_contact','patients.medical_history','users.first_name','users.last_name','users.email')
        ->get();
        //
         $AlertType= 'success';
    Alert::toast('Done successfuly ! ',  $AlertType);

        return view('doctor.allAppointments', compact('appointments'));
    }
   //Aproved Appointments
    public function approvedAppointments()
    {
        $doctor = DB::table('doctors')
            ->join('users','users.id','=','doctors.user_id')
            ->where('doctors.user_id', auth()->user()->id)
            ->select('doctors.id')
            ->first();
        $appointments = DB::table('appointments')
        ->join('patients', 'patients.id', '=', 'appointments.patient_id')
        ->join('users', 'users.id', '=', 'patients.user_id')
        ->where('appointments.doctor_id',$doctor->id)
        ->where('appointments.status', 'confirmed')
        ->select('appointments.*', 'patients.*', 'users.*')
        ->get();

       //  
     $AlertType = 'success';
    Alert::toast('Those are  Aproved ', 'success');

        return view('doctor.approvedAppointments', compact('appointments'));
    }
    //to cancel appointment

    public function cancelAppointment($id)
    {
       
        $status = 'cancelled';
        $appointment = Appointment::where('id', $id)->first();

        if (!$appointment) {
            $AlertType = 'success';
    Alert::toast('Appointment not found', 'danger');
            return redirect()->back()->with('error', 'Appointment not found.');
        }
        if($appointment->status == 'pending') {
             $appointment->status = $status;
        $appointment->update([
            'status' => $status,
        ]);
      
         $AlertType = 'success';
        Alert::toast('Appointment cancelled successfully', $AlertType);
        return redirect()->back()->with('success', 'Appointment cancelled successfully.');
        }
        return redirect()->back()->with('error', 'Only pending appointments can be cancelled.');
        if($appointment->status == 'cancelled') {
               $appointment->status = 'pending';
        $appointment->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success', 'Appointment is pending now.');
        }
    }
    // confirm appointment
    public function confirmAppointment($id)
    {
        // $appointment=Appointment::find($id);
        // if($appointment)
        // {
        //     $appointment->status='confirmed';
        //     $appointment->save();
        //     return redirect()->back()->with('success','Appointment confirmed successfully.');
        // }
        // return redirect()->back()->with('error', 'Unable to confirm the appointment.');
        $appointment = Appointment::find($id);

    if ($appointment) {
        $appointment->status = 'confirmed';
        $appointment->save();

        // Load related user and doctor info for the mail view
        $appointment->load(['patient.user', 'doctor.user']);

        // Send email to patient
        //return $appointment;
        Mail::to($appointment->patient->user->email)
            ->send(new AppointmentConfirmedMail($appointment));
            //send SMS
             $key1=config('app.sms_key');
                $response=Http::withHeaders([
                    'x-api-key'=>$key1
                ])->post('https://api.mista.io/sms',[
                    'to'=>'25'.$appointment->patient->user->phone,
                    'from'=>'E-Notifier',
                    'unicode'=>'0',
                    'sms'=>'Dear'.''.$appointment->patient->user->first_name.' '.'Your Appoiment Confirmed.Thank you!',
                    'action'=>'send-sms'
                ]);

        return redirect()->back()->with('success', 'Appointment confirmed and email sent successfully.');
    }

    return redirect()->back()->with('error', 'Unable to confirm the appointment.');
    }
    // pending appointment
    public function pendingAppointments($id)
    {
        $appointment=Appointment::find($id);
        if($appointment)
        {
            $appointment->status='pending';
            $appointment->save();
            return redirect()->back()->with('success','Appointment is pending now.');
        }
        return redirect()->back()->with('error', 'Unable to change the appointment status.');
    } 
    // 
    public function complete($id)
    {
        $appointment=Appointment::find($id);
        if($appointment)
        {
            $appointment->status='completed';
            $appointment->save();
            return redirect()->back()->with('success','Appointment is pending now.');
        }
        return redirect()->back()->with('error', 'Unable to change the appointment status.');
    }  
   //completed Appointments
    public function completed()
    {
        $doctor = DB::table('doctors')
            ->join('users','users.id','=','doctors.user_id')
            ->where('doctors.user_id', auth()->user()->id)
            ->select('doctors.id')
            ->first();
        $appointments = DB::table('appointments')
        ->join('patients', 'patients.id', '=', 'appointments.patient_id')
        ->join('users', 'users.id', '=', 'patients.user_id')
        ->where('appointments.doctor_id',$doctor->id)
        ->where('appointments.status', 'completed')
        ->select('appointments.*', 'patients.*', 'users.*')
        ->get();

       //  
     $AlertType = 'info';
    Alert::toast('Those are  Completed ', 'info');

        return view('doctor.completedAppointment', compact('appointments'));
    }
    //concelled Appointments
    public function cancelled()
    {
        $doctor = DB::table('doctors')
            ->join('users','users.id','=','doctors.user_id')
            ->where('doctors.user_id', auth()->user()->id)
            ->select('doctors.id')
            ->first();
        $appointments = DB::table('appointments')
        ->join('patients', 'patients.id', '=', 'appointments.patient_id')
        ->join('users', 'users.id', '=', 'patients.user_id')
        ->where('appointments.doctor_id',$doctor->id)
        ->where('appointments.status', 'cancelled')
        ->select('appointments.*', 'patients.*', 'users.*')
        ->get();

       //  
     $AlertType = 'danger';
    Alert::toast('Those Appointment are  Cancelled ', 'danger');
        return view('doctor.cancelledAppointments', compact('appointments'));
    }
}
