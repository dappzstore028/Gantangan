<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Piala '.fake()->lastName(),
            'location' => 'Lapangan '.fake()->streetName().', Pekanbaru',
            'latitude' => 0.5071,
            'longitude' => 101.4478,
            'held_at' => now()->addDays(14),
            'registration_deadline' => now()->addDays(7),
            'status' => EventStatus::Open,
            'description' => fake()->sentence(12),
        ];
    }

    public function judging(): static
    {
        return $this->state(['status' => EventStatus::Judging]);
    }

    public function expired(): static
    {
        return $this->state([
            'registration_deadline' => now()->subDay(),
            'held_at' => now()->addDay(),
        ]);
    }
}
