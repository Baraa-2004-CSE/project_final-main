<?php
// database/seeders/TeamSeeder.php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'name' => 'Dr. Ahmed Mohammed',
                'position' => 'Cardiology Consultant',
                'bio' => 'Consultant cardiologist with over 15 years of experience',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Sara Abdullah',
                'position' => 'Pediatrics Specialist',
                'bio' => 'Specialist in pediatrics and neonatology',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Khalid Mahmoud',
                'position' => 'Orthopedic Surgeon',
                'bio' => 'Consultant orthopedic and arthroscopic surgeon',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Layla Hassan',
                'position' => 'OB/GYN Specialist',
                'bio' => 'Specialist in obstetrics, gynecology, and infertility',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Omar Rami',
                'position' => 'Dermatology Consultant',
                'bio' => 'Consultant dermatology and cosmetology',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Nora Sami',
                'position' => 'Dentistry Specialist',
                'bio' => 'Specialist in cosmetic dentistry and prosthodontics',
                'is_active' => true,
            ],
        ];

        foreach ($doctors as $doctor) {
            Team::create($doctor);
        }
    }
}
