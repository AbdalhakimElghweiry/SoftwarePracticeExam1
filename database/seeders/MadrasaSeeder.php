<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class MadrasaSeeder extends Seeder
{
    public function run(): void
    {
        $classroom = Classroom::firstOrCreate(
            ['name' => 'Class 1'],
            ['discription' => 'Initial classroom'],
        );

        $teacher = Teacher::firstOrCreate(
            ['email' => 'teacher@example.com'],
            ['name' => 'Example Teacher', 'specialization' => 'General Studies'],
        );

        Course::firstOrCreate(
            ['code' => 'GEN-101'],
            [
                'name' => 'General Studies',
                'diescription' => 'Introductory general studies course.',
                'teacher_id' => $teacher->id,
            ],
        );

        $adminEmail = env('SCHOOL_ADMIN_EMAIL');
        $adminPassword = env('SCHOOL_ADMIN_PASSWORD');

        if ($adminEmail && $adminPassword) {
            Admin::firstOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => env('SCHOOL_ADMIN_NAME', 'School Administrator'),
                    'password' => $adminPassword,
                ],
            );
        }

        $this->command?->info('Madrasa demo data seeded for classroom '.$classroom->id.'.');
    }
}
