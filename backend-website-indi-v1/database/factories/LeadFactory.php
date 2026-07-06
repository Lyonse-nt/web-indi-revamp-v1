<?php

namespace Database\Factories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->optional(0.8)->phoneNumber(),
            'message' => fake()->optional(0.9)->paragraph(3),
            'status' => 'pending',
            'component_status' => fake()->optional(0.6)->randomElement([
                'Website Contact Form',
                'Landing Page A',
                'Landing Page B',
                'Email Campaign',
                'Social Media',
            ]),
        ];
    }

    /**
     * Create a lead with pending status.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Create a lead with accepted status.
     */
    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'accepted',
        ]);
    }

    /**
     * Create a lead with rejected status.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    /**
     * Create a lead without a phone number.
     */
    public function withoutPhone(): static
    {
        return $this->state(fn (array $attributes) => [
            'phone' => null,
        ]);
    }

    /**
     * Create a lead without a message.
     */
    public function withoutMessage(): static
    {
        return $this->state(fn (array $attributes) => [
            'message' => null,
        ]);
    }

    /**
     * Create a lead without component status.
     */
    public function withoutComponentStatus(): static
    {
        return $this->state(fn (array $attributes) => [
            'component_status' => null,
        ]);
    }
}
