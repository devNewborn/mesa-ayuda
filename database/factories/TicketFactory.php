<?php

namespace Database\Factories;

use App\Enums\RoleEnum;
use App\Enums\TicketPriority;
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
        $users = User::all();
        $clients = $users->where('role', '=', RoleEnum::Cliente->value);
        $agents = $users->where('role', '=', RoleEnum::Agente->value);
        return [
            'titulo' => fake()->sentence(),
            'descripcion' => fake()->text(),
            'prioridad' => fake()->randomElement(TicketPriority::cases()),
            'user_id' => $clients->random(),
            'agent_id' => $agents->random(),
        ];
    }
}
