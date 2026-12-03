<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Course;
use App\Models\Site;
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

        // Sites
        $acme = Site::create([
            'company_name' => 'Acme Solutions Inc.',
            'contact_person' => 'Maria Santos',
            'contact_email' => 'maria@acme.com',
            'contact_phone' => '0917-123-4567',
            'address' => '123 Tech Park, Quezon City',
            'schedule' => 'Mon-Fri 8:00AM-5:00PM',
            'allowance' => true,
            'allowance_amount' => 5000.00,
            'moa_status' => 'signed',
            'moa_validity_date' => '2027-12-31',
            'notes_from_past_batches' => 'Good mentorship, fast-paced environment.',
            'created_by' => $cdc->id,
            'is_archived' => false,
        ]);
        $acme->courses()->attach([$bsit->id, $bscs->id]);

        $devworks = Site::create([
            'company_name' => 'DevWorks Co.',
            'contact_person' => 'Jose Reyes',
            'contact_email' => 'jose@devworks.com',
            'contact_phone' => '0917-987-6543',
            'address' => '456 Business District, Makati',
            'schedule' => 'Tue-Sat 9:00AM-6:00PM',
            'allowance' => false,
            'allowance_amount' => null,
            'moa_status' => 'draft',
            'moa_validity_date' => null,
            'notes_from_past_batches' => 'Remote-first setup.',
            'created_by' => $cdc->id,
            'is_archived' => false,
        ]);
        $devworks->courses()->attach([$bsit->id, $bsis->id]);

        // Batch
        $batch = Batch::create([
            'term' => '2026-2 Sem 1',
            'start_date' => '2026-08-01',
            'end_date' => '2026-12-15',
            'status' => 'open',
        ]);

        // Site Slots
        \App\Models\SiteSlot::create([
            'site_id' => $acme->id,
            'batch_id' => $batch->id,
            'total_slots' => 10,
            'filled_slots' => 3,
            'status' => 'open',
        ]);

        \App\Models\SiteSlot::create([
            'site_id' => $devworks->id,
            'batch_id' => $batch->id,
            'total_slots' => 5,
            'filled_slots' => 5,
            'status' => 'full',
        ]);
    }
}
