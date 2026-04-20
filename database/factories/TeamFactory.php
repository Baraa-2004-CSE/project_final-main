<?php
// database/factories/TeamFactory.php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    protected $model = Team::class;

    public function definition(): array
    {
        $positions = [
            'Cardiology Consultant',
            'Pediatrics Specialist',
            'Orthopedic Surgeon',
            'OB/GYN Specialist',
            'Dermatology Consultant',
            'Dentistry Specialist',
            'Internal Medicine Consultant',
            'General Surgeon',
            'Urology Specialist',
            'Ophthalmology Consultant'
        ];

        return [
            'name' => $this->faker->name(),
            'position' => $this->faker->randomElement($positions),
            'bio' => $this->faker->paragraph(),
            'is_active' => true,
        ];
    }
}
