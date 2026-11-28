<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourierFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone_number' => fake()->unique()->phoneNumber(),
            'vehicle_plate' => strtoupper(fake()->bothify('? #### ??')),
            'level' => fake()->numberBetween(1, 5),
        ];
    }
}