<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Carbon;

class AppointmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Delete old records
        Appointment::truncate();

        $doctors = Doctor::all();
        $patients = Patient::all();

        if ($doctors->count() == 0 || $patients->count() == 0) {
            $this->command->warn('No doctors or patients available to seed appointments.');
            return;
        }

        // Generate sample appointments
        for ($i = 1; $i <= 30; $i++) {
            $doctor = $doctors->random();
            $patient = $patients->random();

            Appointment::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'appointment_date' => Carbon::now()->addDays(rand(1, 30))->format('Y-m-d'),
                'appointment_time' => rand(9, 16) . ':00:00',
                'status' => ['pending', 'confirmed', 'completed', 'cancelled'][rand(0, 3)],
                'reason' => 'Follow-up consultation'
            ]);
        }

        $this->command->info('Appointments seeded successfully!');
    }
}
