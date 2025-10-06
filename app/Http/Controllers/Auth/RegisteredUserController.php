<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    //
    public function create()
    {
        return view('reg.register'); // your register.blade.php
    }
      public function store(Request $request)
    {//doctor: 'specialization', 'license_number', 
        // 'experience_years', 'qualifications', 'consultation_fee'
        // 'user_id', 'address', 'date_of_birth', 'gender','emergency_contact', 'medical_history'

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,doctor,patient',
            'data_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable',
            'emergency_contact' => 'nullable|string|max:15',
            'medical_history' => 'nullable|string',
            'specialization' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:100|unique:doctors,license_number',
            'experience_years' => 'nullable|integer|min:0',
            'qualifications' => 'nullable|string|max:255',
            'consultation_fee' => 'nullable|numeric|min:0',  
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'role.required' => 'Please select a role.',
            'role.in' => 'Invalid role selected.',

        ]);
        if($request->role == 'doctor'){
            $request->validate([
                'specialization' => 'required|string|max:255',
                'license_number' => 'required|string|max:100|unique:doctors,license_number',
                'experience_years' => 'required|integer|min:0',
                'qualifications' => 'required|string|max:255',
                'consultation_fee' => 'nullable|numeric|min:0',  
            ], [
                'specialization.required' => 'Specialization is required for doctors.',
                'license_number.required' => 'License number is required for doctors.',
                'license_number.unique' => 'This license number is already registered.',
                'experience_years.required' => 'Experience years is required for doctors.',
                'qualifications.required' => 'Qualifications are required for doctors.',
                'consultation_fee.required' => 'Consultation fee is required for doctors.',  
            ]);
        }
        else if($request->role == 'patient'){
            $request->validate([
                'date_of_birth' => 'required|date',
                'address' => 'nullable|string|max:255',
                'data_of_birth' => 'nullable|date',
            ]);
        }
        else{
            $request->validate([
                'date_of_birth' => 'nullable|date',
                'address' => 'nullable|string|max:255',
            ]);
        }
        if($request->role=='doctor'){
            $user = \App\Models\User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone'=> $request->phone,
                'password' => bcrypt($request->password),
                'role' => $request->role,
            ]);
            $doctor = \App\Models\Doctor::create([
                'user_id' => $user->id,
                'specialization' => $request->specialization,
                'license_number' => $request->license_number,
                'experience_years' => $request->experience_years,
                'qualifications' => $request->qualifications,
                'consultation_fee' => $request->consultation_fee,  
            ]);
        }
        else if($request->role=='patient'){
            $user = \App\Models\User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone'=> $request->phone,
                'password' => bcrypt($request->password),
                'role' => $request->role,
            ]);
            $patient = \App\Models\Patient::create([
                'user_id' => $user->id,
                'address' => $request->address,
                'date_of_birth' => $request->date_of_birth,
                'gender'=> $request->gender,
                'emergency_contact' => $request->emergency_contact,
                'medical_history' => $request->medical_history,
            ]);

        }
        else{
            return back()->withErrors(['role' => 'Invalid role selected.'])->withInput();
        }
    }
       
}
