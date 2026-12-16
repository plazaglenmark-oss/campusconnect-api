<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $courses = ['BSIT', 'BSCS', 'BSED', 'BSBA', 'BSN'];
        $names = [
            'Juan dela Cruz', 'Maria Clara Santos', 'Pedro Reyes', 'Ana Gonzales',
            'Carlo Villanueva', 'Liza Ramos', 'Mark Bautista', 'Grace Aquino',
            'Paolo Mendoza', 'Rina Flores', 'Jomar Castillo', 'Bea Navarro',
        ];

        foreach ($names as $i => $name) {
            Student::firstOrCreate(
                ['email' => 'student'.($i + 1).'@students.university.edu'],
                [
                    'name' => $name,
                    'course' => $courses[$i % count($courses)],
                    'year_level' => ($i % 4) + 1,
                    'student_number' => sprintf('2024-%05d', $i + 1),
                ]
            );
        }

        $this->command->info('✅ Students seeded (12 records).');
    }
}
