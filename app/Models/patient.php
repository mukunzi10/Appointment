<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Doctor;

class patient extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'address', 'date_of_birth', 'gender','emergency_contact', 'medical_history'
    ];
  public function user()
{
    return $this->belongsTo(User::class);
}

public function appointments()
{
    return $this->hasMany(Appointment::class);
}

public function doctors()
{
    return $this->belongsToMany(Doctor::class, 'appointments')
        ->withTimestamps()
        ->withPivot(['appointment_date', 'appointment_time', 'appointment_type', 'reason', 'status']);
}

}
