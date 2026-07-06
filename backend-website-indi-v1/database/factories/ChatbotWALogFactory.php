<?php

namespace Database\Factories;

use App\Models\ChatbotWALog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChatbotWALog>
 */
class ChatbotWALogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'phone_number' => fake()->e164PhoneNumber(),
            'message' => fake()->sentence(8),
            'response' => fake()->paragraph(2),
            'status' => 'sent',
        ];
    }

    /**
     * Create a log with sent status.
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sent',
        ]);
    }

    /**
     * Create a log with delivered status.
     */
    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
        ]);
    }

    /**
     * Create a log with read status.
     */
    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'read',
        ]);
    }

    /**
     * Create a log with failed status.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
        ]);
    }

    /**
     * Create a log with a specific phone number.
     */
    public function forPhone(string $phoneNumber): static
    {
        return $this->state(fn (array $attributes) => [
            'phone_number' => $phoneNumber,
        ]);
    }

    /**
     * Create a log with a short message.
     */
    public function shortMessage(): static
    {
        return $this->state(fn (array $attributes) => [
            'message' => fake()->sentence(3),
        ]);
    }

    /**
     * Create a log with a long message.
     */
    public function longMessage(): static
    {
        return $this->state(fn (array $attributes) => [
            'message' => fake()->paragraph(3),
        ]);
    }
}
