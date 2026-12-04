<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Courses
        $bsit = Course::create(['code' => 'BSIT', 'name' => 'Bachelor of Science in Information Technology']);
        $bscs = Course::create(['code' => 'BSCS', 'name' => 'Bachelor of Science in Computer Science']);
        $bsis = Course::create(['code' => 'BSIS', 'name' => 'Bachelor of Science in Information Systems']);

        // Users
        $cdc = User::create([
            'first_name' => 'CDC',
            'last_name' => 'Staff',
            'email' => 'cdc@ojt.local',
            'role' => 'cdc',
            'password' => bcrypt('password'),
        ]);

        $student = User::create([
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'email' => 'student@ojt.local',
            'role' => 'student',
            'student_number' => '2023-0001',
            'course' => 'BSIT',
            'password' => bcrypt('password'),
        ]);

        // Batch
        $batch = Batch::create([
            'term' => '2026-2 Sem 1',
            'start_date' => '2026-08-01',
            'end_date' => '2026-12-15',
            'status' => 'open',
        ]);
    }
}
