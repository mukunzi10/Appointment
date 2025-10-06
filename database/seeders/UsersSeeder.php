<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\user;
use App\Models\doctor;
use App\Models\patient;
use App\Models\doctorAvailability;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing data
        User::truncate();
        Doctor::truncate();
        Patient::truncate();
        DoctorAvailability::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Admin Users
        $this->createAdminUsers();
        
        // Create Doctor Users
        $this->createDoctorUsers();
        
        // Create Patient Users
        $this->createPatientUsers();
        
        $this->command->info('Users seeded successfully!');
    }

    /**
     * Create admin users
     */
    private function createAdminUsers()
    {
        $admins = [
            [
                'first_name' => 'System Administrator',
                'last_name' => 'Admin',
                'email' => 'admin@healthcare.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '+250123456789',
               
            ],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.admin@healthcare.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '+250123456790',
                
            ]
        ];

        foreach ($admins as $adminData) {
            User::create($adminData);
            $this->command->info("Admin created: {$adminData['email']}");
        }
    }

    /**
     * Create doctor users with profiles and availability
     */
    private function createDoctorUsers()
    {
        $doctors = [
            [
                'user' => [
                    'first_name' => 'Dr. Sarah',
                    'last_name' => 'Johnson',
                    'email' => 'doctor@healthcare.com',
                    'password' => Hash::make('doctor123'),
                    'role' => 'doctor',
                    'phone' => '+250123456791',
                    
                ],
                'profile' => [
                    'specialization' => 'General Medicine',
                    'license_number' => 'MD-RW-001',
                    'experience_years' => 12,
                    'qualifications' => 'MBBS, MD - General Medicine, Fellowship in Internal Medicine',
                    'consultation_fee' => 50000.00,
                ]
            ],
            [
                'user' => [
                    'first_name' => 'Dr. Michael',
                    'last_name' => 'Smith',
                    'email' => 'michael.doctor@healthcare.com',
                    'password' => Hash::make('doctor123'),
                    'role' => 'doctor',
                    'phone' => '+250123456792',
                    
                ],
                'profile' => [
                    'specialization' => 'Cardiology',
                    'license_number' => 'MD-RW-002',
                    'experience_years' => 18,
                    'qualifications' => 'MBBS, MD - Cardiology, FACC',
                    'consultation_fee' => 80000.00,
                ]
            ],
            [
                'user' => [
                    'first_name' => 'Dr. Emily',
                    'last_name' => 'Brown',
                    'email' => 'emily.doctor@healthcare.com',
                    'password' => Hash::make('doctor123'),
                    'role' => 'doctor',
                    'phone' => '+250123456793',
                    
                ],
                'profile' => [
                    'specialization' => 'Pediatrics',
                    'license_number' => 'MD-RW-003',
                    'experience_years' => 10,
                    'qualifications' => 'MBBS, MD - Pediatrics, Fellowship in Child Health',
                    'consultation_fee' => 60000.00,
                ]
            ],
            [
                'user' => [
                    'first_name' => 'Dr. David',
                    'last_name' => 'Wilson',
                    'email' => 'david.doctor@healthcare.com',
                    'password' => Hash::make('doctor123'),
                    'role' => 'doctor',
                    'phone' => '+250123456794',
                   
                ],
                'profile' => [
                    'specialization' => 'Orthopedics',
                    'license_number' => 'MD-RW-004',
                    'experience_years' => 15,
                    'qualifications' => 'MBBS, MS - Orthopedics, Fellowship in Joint Replacement',
                    'consultation_fee' => 75000.00,
                ]
            ],
            [
                'user' => [
                    'first_name' => 'Dr. Lisa Anderson',
                    'last_name' => 'Anderson',
                    'email' => 'lisa.doctor@healthcare.com',
                    'password' => Hash::make('doctor123'),
                    'role' => 'doctor',
                    'phone' => '+250123456795',
                   
                ],
                'profile' => [
                    'specialization' => 'Dermatology',
                    'license_number' => 'MD-RW-005',
                    'experience_years' => 8,
                    'qualifications' => 'MBBS, MD - Dermatology, Fellowship in Cosmetic Dermatology',
                    'consultation_fee' => 65000.00,
                ]
            ]
        ];

        foreach ($doctors as $doctorData) {
            // Create user
            $user = User::create($doctorData['user']);
            
            // Create doctor profile
            $doctorProfile = Doctor::create(array_merge(
                $doctorData['profile'],
                ['user_id' => $user->id]
            ));

            // Create doctor availability (Monday to Friday, 9 AM to 5 PM)
            $this->createDoctorAvailability($doctorProfile->id);

            $this->command->info("Doctor created: {$doctorData['user']['email']}");
        }
    }

    /**
     * Create patient users with profiles
     */
    private function createPatientUsers()
    {
        $patients = [
            [
                'user' => [
                    'first_name' => 'Alice',
                    'last_name' => 'Uwimana',
                    'email' => 'patient@healthcare.com',
                    'password' => Hash::make('patient123'),
                    'role' => 'patient',
                    'phone' => '+250123456796',
                    
                    
                ],
                'profile' => [
                    'address' => 'Gasabo, Kigali, Rwanda',
                     'gender'=>'Male',
                    'date_of_birth' => '1987-11-28',
                    'emergency_contact' => '+250123456797',
                    'medical_history' => 'No significant medical history. Regular checkups.',
            
                ]
            ],
            [
                'user' => [
                    'first_name' => 'Jean Baptiste',
                    'last_name' => 'Nzeyimana',
                    'email' => 'jean.patient@healthcare.com',
                    'password' => Hash::make('patient123'),
                    'role' => 'patient',
                    'phone' => '+250123456798',
                   
                ],
                'profile' => [
                   'address' => 'Gasabo, Kigali, Rwanda',
                     'gender'=>'Male',
                    'date_of_birth' => '1987-11-28',
                    'emergency_contact' => '+250123456799',
                    'medical_history' => 'Hypertension, managed with medication. Family history of diabetes.',
               
                ]
            ],
            [
                'user' => [
                    'first_name' => 'Marie Claire',
                    'last_name' => 'Mukamana',
                    'email' => 'marie.patient@healthcare.com',
                    'password' => Hash::make('patient123'),
                    'role' => 'patient',
                    'phone' => '+250123456800',
                   
                ],
                'profile' => [
                   'address' => 'Gasabo, Kigali, Rwanda',
                     'gender'=>'Male',
                    'date_of_birth' => '1987-11-28',
                    'emergency_contact' => '+250123456801',
                    'medical_history' => 'Asthma since childhood. Well controlled with inhalers.',
                    
                    
                ]
            ],[
            
                'user' => [
                    'first_name' => 'Robert',
                    'last_name' => 'Niyonzima',
                    'email' => 'robert.patient@healthcare.com',
                    'password' => Hash::make('patient123'),
                    'role' => 'patient',
                    'phone' => '+250123456802',
                    
                ],
                'profile' => [
                    'address' => 'Gasabo, Kigali, Rwanda',
                     'gender'=>'Male',
                    'date_of_birth' => '1987-11-28',
                    'emergency_contact' => '+250123456803',
                    'medical_history' => 'Type 2 Diabetes, diagnosed 2 years ago. Good glycemic control.',
                    
            ]],

            [
                'user' => [
                    'first_name' => 'Grace',
                    'last_name' => 'Mukashema',
                    'email' => 'grace.patient@healthcare.com',
                    'password' => Hash::make('patient123'),
                    'role' => 'patient',
                    'phone' => '+250123456804',
                    
                ],
                'profile' => [
                    'address' => 'Gasabo, Kigali, Rwanda',
                     'gender'=>'Male',
                    'date_of_birth' => '1987-11-28',
                    'emergency_contact' => '+250123456805',
                    'medical_history' => 'Healthy young adult. Recent pregnancy (2023).',
                    
                ]
            ],
            [
                'user' => [
                    'first_name' => 'Emmanuel',
                    'last_name' => 'Bizimana',
                    'email' => 'emmanuel.patient@healthcare.com',
                    'password' => Hash::make('patient123'),
                    'role' => 'patient',
                    'phone' => '+250123456806',
                    
                ],
                'profile' => [
                    'address' => 'Gasabo, Kigali, Rwanda',
                     'gender'=>'Male',
                    'date_of_birth' => '1987-11-28',
                    'emergency_contact' => '+250123456807',
                    'medical_history' => 'Previous surgery for appendicitis (2015). No complications.',
                    
                ]
            ],
            [
                'user' => [
                    'first_name' => 'Josephine',
                    'last_name' => 'Uwizeye',
                    'email' => 'josephine.patient@healthcare.com',
                    'password' => Hash::make('patient123'),
                    'role' => 'patient',
                    'phone' => '+250123456808',
                    
                ],
                'profile' => [
                    'address' => 'Gasabo, Kigali, Rwanda',
                     'gender'=>'Male',
                    'date_of_birth' => '1987-11-28',
                    'emergency_contact' => '+250123456809',
                    'medical_history' => 'Migraine headaches, managed with medication.',
                    
                ]],
                ];

        foreach ($patients as $patientData) {
            // Create user
            $user = User::create($patientData['user']);
            
            // Create patient profile
            Patient::create(array_merge(
                $patientData['profile'],
                ['user_id' => $user->id]
            ));

            $this->command->info("Patient created: {$patientData['user']['email']}");
        }
    }

    /**
     * Create doctor availability schedule
     */
    private function createDoctorAvailability($doctorId)
    {
        $weekdays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        
        foreach ($weekdays as $day) {
            DoctorAvailability::create([
                'doctor_id' => $doctorId,
                'day_of_week' => $day,
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'slot_duration' => 30, // 30 minutes per appointment
                'is_available' => true,
            ]);
        }

        // Add Saturday morning availability for some doctors (optional)
        if (rand(0, 1)) {
            DoctorAvailability::create([
                'doctor_id' => $doctorId,
                'day_of_week' => 'saturday',
                'start_time' => '09:00:00',
                'end_time' => '13:00:00',
                'slot_duration' => 30,
                'is_available' => true,
            ]);
        }
    }
}

// File: database/seeders/DatabaseSeeder.php
// Update your main DatabaseSeeder to include this seeder

