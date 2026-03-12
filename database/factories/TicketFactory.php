<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'subject'     => $this->faker->sentence(),
            'message'     => $this->faker->paragraphs(3, true),
            'status'      => $this->faker->randomElement(['new', 'in_progress', 'processed']),
            'responded_at' => $this->faker->optional()->dateTimeThisMonth(),
            'created_at'  => $this->faker->dateTimeBetween('-1 month'),
            'updated_at'  => fn (array $attrs) => $attrs['created_at'],
        ];
    }
}
