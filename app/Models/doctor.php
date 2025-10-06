<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'specialization', 'license_number', 
        'experience_years', 'qualifications', 'consultation_fee'
    ];

    protected $casts = [
        'consultation_fee' => 'decimal:2',
    ];

    public function appointments()
{
    return $this->hasMany(Appointment::class);
}

public function patients()
{
    return $this->belongsToMany(Patient::class, 'appointments')
        ->withTimestamps()
        ->withPivot(['appointment_date', 'status', 'appointment_time', 'appointment_type', 'reason']);
}
    public function user()
    {
        return $this->belongsTo(User::class);
    }

   

    public function availability()
    {
        return $this->hasMany(DoctorAvailability::class);
    }

    public function getAvailableSlots($date)
    {
        $dayOfWeek = strtolower($date->format('l'));
        
        $availability = $this->availability()
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (!$availability) {
            return [];
        }

        $slots = [];
        $current = $availability->start_time;
        $end = $availability->end_time;
        $duration = $availability->slot_duration;

        while ($current < $end) {
            // Check if slot is already booked
            $isBooked = $this->appointments()
                ->where('appointment_date', $date->format('Y-m-d'))
                ->where('appointment_time', $current)
                ->whereNotIn('status', ['cancelled'])
                ->exists();

            if (!$isBooked) {
                $slots[] = $current;
            }

            $current = date('H:i:s', strtotime($current) + ($duration * 60));
        }

        return $slots;
    }
}
