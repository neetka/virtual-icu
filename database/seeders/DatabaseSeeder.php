<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use App\Models\VisitRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@virtualicu.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+1-555-0100',
        ]);

        // Create Doctors
        $doctor1 = User::create([
            'name' => 'Dr. Sarah Johnson',
            'email' => 'sarah@virtualicu.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'phone' => '+1-555-0201',
        ]);

        $doctor2 = User::create([
            'name' => 'Dr. Michael Chen',
            'email' => 'michael@virtualicu.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'phone' => '+1-555-0202',
        ]);

        $doctor3 = User::create([
            'name' => 'Dr. Emily Davis',
            'email' => 'emily@virtualicu.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'phone' => '+1-555-0203',
        ]);

        // Create Family Members
        $family1 = User::create([
            'name' => 'John Smith',
            'email' => 'john@family.com',
            'password' => Hash::make('password'),
            'role' => 'family',
            'phone' => '+1-555-0301',
        ]);

        $family2 = User::create([
            'name' => 'Maria Garcia',
            'email' => 'maria@family.com',
            'password' => Hash::make('password'),
            'role' => 'family',
            'phone' => '+1-555-0302',
        ]);

        $family3 = User::create([
            'name' => 'Robert Williams',
            'email' => 'robert@family.com',
            'password' => Hash::make('password'),
            'role' => 'family',
            'phone' => '+1-555-0303',
        ]);

        // Create Patients
        $patient1 = Patient::create([
            'patient_name' => 'James Smith',
            'icu_room' => 'ICU-101',
            'condition' => 'Post-operative cardiac recovery. Stable vitals.',
            'status' => 'admitted',
            'doctor_id' => $doctor1->id,
            'family_member_id' => $family1->id,
            'admission_date' => now()->subDays(5),
        ]);

        $patient2 = Patient::create([
            'patient_name' => 'Ana Garcia',
            'icu_room' => 'ICU-102',
            'condition' => 'Respiratory failure. On mechanical ventilation.',
            'status' => 'critical',
            'doctor_id' => $doctor2->id,
            'family_member_id' => $family2->id,
            'admission_date' => now()->subDays(3),
        ]);

        $patient3 = Patient::create([
            'patient_name' => 'Thomas Williams',
            'icu_room' => 'ICU-103',
            'condition' => 'Neurological monitoring after stroke.',
            'status' => 'admitted',
            'doctor_id' => $doctor3->id,
            'family_member_id' => $family3->id,
            'admission_date' => now()->subDays(7),
        ]);

        $patient4 = Patient::create([
            'patient_name' => 'Susan Johnson',
            'icu_room' => 'ICU-104',
            'condition' => 'Recovering from sepsis. Improving.',
            'status' => 'admitted',
            'doctor_id' => $doctor1->id,
            'family_member_id' => $family1->id,
            'admission_date' => now()->subDays(10),
        ]);

        // Create Visit Requests
        VisitRequest::create([
            'family_member_id' => $family1->id,
            'patient_id' => $patient1->id,
            'visit_time' => now()->addDays(1)->setTime(14, 0),
            'status' => 'pending',
            'notes' => 'Would like to see my father after his surgery.',
        ]);

        VisitRequest::create([
            'family_member_id' => $family2->id,
            'patient_id' => $patient2->id,
            'visit_time' => now()->addDays(1)->setTime(10, 0),
            'status' => 'approved',
            'meeting_link' => 'https://meet.jit.si/icu-visit-demo1',
            'approved_by' => $doctor2->id,
            'notes' => 'Requesting daily check-in with my mother.',
        ]);

        VisitRequest::create([
            'family_member_id' => $family3->id,
            'patient_id' => $patient3->id,
            'visit_time' => now()->addDays(2)->setTime(15, 0),
            'status' => 'pending',
            'notes' => 'First virtual visit for my grandfather.',
        ]);

        VisitRequest::create([
            'family_member_id' => $family1->id,
            'patient_id' => $patient4->id,
            'visit_time' => now()->subDays(1)->setTime(11, 0),
            'status' => 'completed',
            'meeting_link' => 'https://meet.jit.si/icu-visit-demo2',
            'approved_by' => $doctor1->id,
        ]);

        VisitRequest::create([
            'family_member_id' => $family2->id,
            'patient_id' => $patient2->id,
            'visit_time' => now()->subDays(2)->setTime(9, 0),
            'status' => 'rejected',
            'rejection_reason' => 'Patient is currently undergoing a procedure. Please reschedule.',
            'approved_by' => $doctor2->id,
        ]);
    }
}
