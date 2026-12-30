<?php

use App\Enums\RoleEnum;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un invitado es redirigido al login', function () {
    $this->get(route('tickets.index'))->assertRedirect(route('login'));
});

test('un cliente solo ve sus tickets', function () {
    $cliente = User::factory()->create(['role' => RoleEnum::Cliente]);
    $otroCliente = User::factory()->create(['role' => RoleEnum::Cliente]);
    Ticket::factory()->create(['titulo' => 'Ticket propio', 'user_id' => $cliente->id]);
    Ticket::factory()->create(['titulo' => 'Ticket ajeno', 'user_id' => $otroCliente->id]);

    $this->actingAs($cliente)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Ticket propio')
        ->assertDontSee('Ticket ajeno');
});

test('un agente ve sus tickets y los que no tienen agente', function () {
    $agente = User::factory()->create(['role' => RoleEnum::Agente]);
    $otroAgente = User::factory()->create(['role' => RoleEnum::Agente]);
    Ticket::factory()->create(['titulo' => 'Ticket asignado', 'agent_id' => $agente->id]);
    Ticket::factory()->create(['titulo' => 'Ticket libre', 'agent_id' => null]);
    Ticket::factory()->create(['titulo' => 'Ticket de otro agente', 'agent_id' => $otroAgente->id]);

    $this->actingAs($agente)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Ticket asignado')
        ->assertSee('Ticket libre')
        ->assertDontSee('Ticket de otro agente');
});

test('un admin ve todos los tickets', function () {
    $admin = User::factory()->create(['role' => RoleEnum::Admin]);
    $agente = User::factory()->create(['role' => RoleEnum::Agente]);
    Ticket::factory()->create(['titulo' => 'Ticket asignado', 'agent_id' => $agente->id]);
    Ticket::factory()->create(['titulo' => 'Ticket libre', 'agent_id' => null]);

    $this->actingAs($admin)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Ticket asignado')
        ->assertSee('Ticket libre');
});

test('un cliente ve el enlace para registrar un ticket', function () {
    $cliente = User::factory()->create(['role' => RoleEnum::Cliente]);

    $this->actingAs($cliente)->get(route('tickets.index'))->assertSee('Registrar ticket');
});

test('un agente no ve el enlace para registrar un ticket', function () {
    $agente = User::factory()->create(['role' => RoleEnum::Agente]);

    $this->actingAs($agente)->get(route('tickets.index'))->assertDontSee('Registrar ticket');
});
