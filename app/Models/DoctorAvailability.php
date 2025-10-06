<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Doctor;

class DoctorAvailability extends Model
{
    use HasFactory;

    //protected $table = 'doctor_availability';

    protected $fillable = [
        'doctor_id', 'day_of_week', 'start_time', 'end_time',
        'slot_duration', 'is_available', 'effective_date'
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_available' => 'boolean',
        'effective_date' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
