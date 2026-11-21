<?php

namespace Database\Factories;

use App\Models\Attendee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendee>
 */
class AttendeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'eventbrite_attendee_id' => fake()->unique()->numerify('1##########'),
            'order_number' => fake()->numerify('1##########'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'company' => fake()->company(),
            'job_role' => fake()->randomElement(['Tecnico', 'Titolare', 'Commerciale']),
            'allows_photos' => true,
            'allows_data_sharing' => true,
        ];
    }

    public function sponsor(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_sponsor' => true,
        ]);
    }

    /**
     * An attendee added at the door, so not in the Eventbrite export.
     */
    public function walkIn(): static
    {
        return $this->state(fn (array $attributes) => [
            'eventbrite_attendee_id' => null,
            'order_number' => null,
        ]);
    }

    public function checkedIn(?User $by = null): static
    {
        return $this->state(fn (array $attributes) => [
            'checked_in_at' => now(),
            'checked_in_by' => $by ?? User::factory(),
        ]);
    }
}
