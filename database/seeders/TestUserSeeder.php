<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@lms.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        $teacher = \App\Models\User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@lms.com',
            'password' => bcrypt('password'),
        ]);
        $teacher->assignRole('teacher');

        $student = \App\Models\User::create([
            'name' => 'Student User',
            'email' => 'student@lms.com',
            'password' => bcrypt('password'),
        ]);
        $student->assignRole('student');
    }
}
