<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Client;
use App\Models\Appointment;
use App\Models\CounselingRecord;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name'     => 'Admin Counselor',
            'email'    => 'admin@counseling.com',
            'password' => Hash::make('password'),
        ]);

        // Create sample clients
        $clients = [
            ['student_id' => '2021-00001', 'first_name' => 'Maria', 'last_name' => 'Santos',    'email' => 'maria.santos@school.edu',  'gender' => 'Female', 'course' => 'BS Psychology',     'year_level' => '3rd Year'],
            ['student_id' => '2021-00002', 'first_name' => 'Juan',  'last_name' => 'Dela Cruz', 'email' => 'juan.dc@school.edu',        'gender' => 'Male',   'course' => 'BS Engineering',    'year_level' => '2nd Year'],
            ['student_id' => '2022-00003', 'first_name' => 'Ana',   'last_name' => 'Reyes',     'email' => 'ana.reyes@school.edu',      'gender' => 'Female', 'course' => 'BS Nursing',        'year_level' => '1st Year'],
            ['student_id' => '2020-00004', 'first_name' => 'Pedro', 'last_name' => 'Garcia',    'email' => 'pedro.garcia@school.edu',   'gender' => 'Male',   'course' => 'BS Computer Science','year_level' => '4th Year'],
        ];

        foreach ($clients as $c) {
            Client::create(array_merge($c, ['phone' => '09' . rand(100000000, 999999999)]));
        }

        // Create sample appointments
        $clientIds = Client::pluck('id')->toArray();
        $statuses  = ['pending', 'confirmed', 'completed', 'cancelled'];
        $purposes  = ['Academic Stress', 'Personal Problem', 'Family Issues', 'Career Guidance', 'Mental Health'];

        for ($i = 0; $i < 8; $i++) {
            Appointment::create([
                'client_id'        => $clientIds[array_rand($clientIds)],
                'appointment_date' => now()->addDays(rand(-10, 10))->toDateString(),
                'appointment_time' => sprintf('%02d:00:00', rand(8, 16)),
                'purpose'          => $purposes[array_rand($purposes)],
                'status'           => $statuses[array_rand($statuses)],
                'notes'            => 'Sample appointment note.',
            ]);
        }

        // Create sample counseling records
        $concerns = ['Academic', 'Personal', 'Family', 'Career', 'Mental Health', 'Behavioral'];
        $completed = Appointment::where('status', 'completed')->get();

        foreach ($completed->take(3) as $appt) {
            CounselingRecord::create([
                'client_id'          => $appt->client_id,
                'appointment_id'     => $appt->id,
                'session_date'       => $appt->appointment_date,
                'session_number'     => 1,
                'concern_type'       => $concerns[array_rand($concerns)],
                'presenting_problem' => 'Student expressed concerns regarding academic performance and stress management.',
                'intervention'       => 'Conducted active listening, explored coping strategies, and discussed time management techniques.',
                'recommendations'    => 'Follow-up session in two weeks. Recommended stress management resources.',
                'next_session'       => now()->addWeeks(2)->toDateString(),
                'counselor_name'     => 'Admin Counselor',
                'is_confidential'    => true,
            ]);
        }
    }
}
