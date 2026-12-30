<?php

namespace Database\Factories;

use App\Enums\RoleEnum;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(),
            'descripcion' => fake()->text(),
            'prioridad' => fake()->randomElement(TicketPriority::cases()),
            'user_id' => User::byRole(RoleEnum::Cliente)->inRandomOrder()->value('id') ?? User::factory(),
            'agent_id' => fake()->boolean(70)
                ? User::byRole(RoleEnum::Agente)->inRandomOrder()->value('id')
                : null,
            'estado' => fn (array $attributes) => $attributes['agent_id'] === null
                ? TicketStatus::Abierto
                : fake()->randomElement([TicketStatus::En_progreso, TicketStatus::Cerrado]),
        ];
    }
}
