@component('mail::message')
# Appointment Confirmed

Dear {{ $appointment->patient->user->first_name }},

Your appointment with **Dr. {{ $appointment->doctor->user->first_name }} {{ $appointment->doctor->user->last_name }}**
on **{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y, h:i A') }}** has been confirmed.

@component('mail::panel')
**Doctor Details:**  
Email: {{ $appointment->doctor->user->email }}  
Phone: {{ $appointment->doctor->user->phone }}  
Specialization: {{ $appointment->doctor->specialization }}
@endcomponent

We look forward to seeing you.

Thanks,<br>
{{-- {{ config('app.name') }} --}}
@endcomponent

