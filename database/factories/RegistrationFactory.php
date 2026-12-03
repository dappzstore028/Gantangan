<?php

namespace Database\Factories;

use App\Enums\RegistrationStatus;
use App\Models\BirdClass;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegistrationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'bird_class_id' => BirdClass::factory(),
            'bird_name' => fake()->firstName(),
            'status' => RegistrationStatus::Pending,
            'gantangan_number' => null,
        ];
    }

    public function approved(int $number = 1): static
    {
        return $this->state([
            'status' => RegistrationStatus::Approved,
            'gantangan_number' => $number,
        ]);
    }
}
