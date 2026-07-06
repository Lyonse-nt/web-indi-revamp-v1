<?php

namespace Database\Factories;

use App\Models\ChatbotAILog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChatbotAILog>
 */
class ChatbotAILogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_identifier' => fake()->optional(0.7, 'anonymous')->uuid(),
            'query' => fake()->sentence(10),
            'response' => fake()->paragraph(3),
            'metadata' => fake()->optional(0.5)->passthrough([
                'ip_address' => fake()->ipv4(),
                'user_agent' => fake()->userAgent(),
                'session_id' => fake()->uuid(),
                'response_time_ms' => fake()->numberBetween(100, 2000),
                'model' => fake()->randomElement(['gpt-4', 'gpt-3.5-turbo', 'claude-2']),
            ]),
        ];
    }

    /**
     * Create a log with specific user identifier.
     */
    public function forUser(string $identifier): static
    {
        return $this->state(fn (array $attributes) => [
            'user_identifier' => $identifier,
        ]);
    }

    /**
     * Create an anonymous user log.
     */
    public function anonymous(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_identifier' => 'anonymous',
        ]);
    }

    /**
     * Create a log without metadata.
     */
    public function withoutMetadata(): static
    {
        return $this->state(fn (array $attributes) => [
            'metadata' => null,
        ]);
    }

    /**
     * Create a log with full metadata.
     */
    public function withMetadata(): static
    {
        return $this->state(fn (array $attributes) => [
            'metadata' => [
                'ip_address' => fake()->ipv4(),
                'user_agent' => fake()->userAgent(),
                'session_id' => fake()->uuid(),
                'response_time_ms' => fake()->numberBetween(100, 2000),
                'model' => fake()->randomElement(['gpt-4', 'gpt-3.5-turbo', 'claude-2']),
                'tokens_used' => fake()->numberBetween(50, 500),
            ],
        ]);
    }

    /**
     * Create a log with a short query.
     */
    public function shortQuery(): static
    {
        return $this->state(fn (array $attributes) => [
            'query' => fake()->sentence(3),
        ]);
    }

    /**
     * Create a log with a long query.
     */
    public function longQuery(): static
    {
        return $this->state(fn (array $attributes) => [
            'query' => fake()->paragraph(2),
        ]);
    }
}
