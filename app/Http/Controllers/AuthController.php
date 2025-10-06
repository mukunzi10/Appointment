<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use App\Http\Middleware\RedirectIfAuthenticated;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        
        return view('auth.login');
    }

    /**
     * Handle login request
     */

    /**
     * Show the registration form
     */
    public function login(Request $request)
{
    // Custom validation messages
    $messages = [
        'email.required' => 'Your email is required.',
        'email.email'    => 'Please enter a valid email address.',
        'password.required' => 'Password cannot be empty.',
    ];

    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:6',
    ], $messages);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Log for debugging
        \Log::info('User logged in', ['id' => $user->id, 'role' => $user->role]);

        return $this->redirectBasedOnRole($user);
    }

    return back()->withErrors([
        'email' => 'These credentials do not match our records.',
    ])->onlyInput('email');
}

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        
        return view('reg.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:patient,doctor',
            'phone' => 'nullable|string|max:20',

            // Doctor-specific
            // 'specialization' => 'required_if:role,doctor|string|max:255',
            //specialization is not required
            'specialization' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:100',
            'experience_years' => 'nullable|integer|min:0|max:50',
            'qualifications' => 'nullable|string|max:500',
            'consultation_fee' => 'nullable|numeric|min:0|max:9999.99',

            // Patient-specific
            // 'date_of_birth' => 'required_if:role,patient|date|before:today',
            'date_of_birth' => 'nullable|date|before:today',
            // 'gender' => 'required_if:role,patient',
            'gender' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:20',
            'medical_history' => 'nullable|string|max:1000',
        ]);
       

        DB::beginTransaction();

        try {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'phone' => $request->phone,
                'email_verified_at' => now(),
            ]);

            if ($user->role === 'doctor') {
                Doctor::create([
                    'user_id' => $user->id,
                    'specialization' => $request->specialization,
                    'license_number' => $request->license_number,
                    'experience_years' => $request->experience_years ?? 0,
                    'qualifications' => $request->qualifications,
                    'consultation_fee' => $request->consultation_fee ?? 0.00,
                ]);
            } elseif ($user->role === 'patient') {
                Patient::create([
                    'user_id' => $user->id,
                    'date_of_birth' => $request->date_of_birth,
                    'gender' => $request->gender,
                    'address' => $request->address,
                    'emergency_contact' => $request->emergency_contact,
                    'medical_history' => $request->medical_history,
                ]);
            }

            DB::commit();

            Alert::success('Success', 'Registration successful! Welcome to the Healthcare System.');
            Auth::login($user);

            return $this->redirectBasedOnRole($user);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Registration failed: ' . $e->getMessage());

            Alert::error('Registration Failed', 'Something went wrong. Please try again.');
            return back()->withInput();
        }
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            Log::info('User logged out: ' . $user->email);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been successfully logged out.');
    }

    
   

    /**
     * Show forgot password form
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        return back()->with('success', 'Password reset instructions have been sent to your email.');
    }

    /**
     * Get user statistics for dashboard
     */
    public function getUserStats()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = Auth::user();
        $stats = [];

        switch ($user->role) {
            case 'admin':
                $stats = [
                    'total_users' => User::count(),
                    'total_doctors' => User::where('role', 'doctor')->count(),
                    'total_patients' => User::where('role', 'patient')->count(),
                    'recent_registrations' => User::whereDate('created_at', today())->count(),
                ];
                break;

            case 'doctor':
                $doctorProfile = $user->doctorProfile;
                if ($doctorProfile) {
                    $stats = [
                        'today_appointments' => $doctorProfile->appointments()->whereDate('appointment_date', today())->count(),
                        'total_patients' => $doctorProfile->appointments()->distinct('patient_id')->count(),
                        'completed_appointments' => $doctorProfile->appointments()->where('status', 'completed')->count(),
                        'pending_appointments' => $doctorProfile->appointments()->where('status', 'pending')->count(),
                    ];
                }
                break;

            case 'patient':
                $patientProfile = $user->patientProfile;
                if ($patientProfile) {
                    $stats = [
                        'upcoming_appointments' => $patientProfile->appointments()->where('appointment_date', '>=', today())->count(),
                        'completed_appointments' => $patientProfile->appointments()->where('status', 'completed')->count(),
                        'cancelled_appointments' => $patientProfile->appointments()->where('status', 'cancelled')->count(),
                        'total_appointments' => $patientProfile->appointments()->count(),
                    ];
                }
                break;
        }

        return response()->json($stats);
    }

    /**
     * Handle AJAX login for better UX
     */
    public function ajaxLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $user = Auth::user();

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'redirect_url' => $this->getRedirectUrl($user),
                'user' => [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role,
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials'
        ], 422);
    }

    /**
     * Get redirect URL based on user role
     */
    private function getRedirectUrl($user)
    {
        switch ($user->role) {
            case 'admin':
                return route('admin.dashboard');
            case 'doctor':
                return route('doctor.dashboard');
            case 'patient':
                return route('patient.dashboard');
            default:
                return route('login');
        }
    }

    /**
     * Middleware
     */
    public function __construct()
    {
        $this->middleware('guest')->only(['showLogin', 'login', 'showRegister', 'register']);
        $this->middleware('auth')->only(['logout', 'getUserStats']);
    }
}
