<?php

use App\Enums\RoleEnum;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

test('un cliente solo puede ver su propio ticket', function () {
    $cliente = User::factory()->create(['role' => RoleEnum::Cliente]);
    $ticket = Ticket::factory()->create(['user_id' => $cliente->id, 'agent_id' => null]);

    expect($cliente->can('view', $ticket))->toBeTrue()
        ->and($cliente->can('close', $ticket))->toBeFalse()
        ->and($cliente->can('assign', $ticket))->toBeFalse()
        ->and($cliente->can('delete', $ticket))->toBeFalse();
});

test('un cliente recibe un 404 con el ticket de otro cliente', function () {
    $cliente = User::factory()->create(['role' => RoleEnum::Cliente]);
    $otroCliente = User::factory()->create(['role' => RoleEnum::Cliente]);
    $ticket = Ticket::factory()->create(['user_id' => $otroCliente->id, 'agent_id' => null]);

    $respuesta = Gate::forUser($cliente)->inspect('view', $ticket);

    expect($respuesta->denied())->toBeTrue()
        ->and($respuesta->status())->toBe(404);
});

test('el agente asignado puede ver y cerrar el ticket', function () {
    $agente = User::factory()->create(['role' => RoleEnum::Agente]);
    $ticket = Ticket::factory()->create(['agent_id' => $agente->id]);

    expect($agente->can('view', $ticket))->toBeTrue()
        ->and($agente->can('close', $ticket))->toBeTrue()
        ->and($agente->can('assign', $ticket))->toBeFalse()
        ->and($agente->can('delete', $ticket))->toBeFalse();
});

test('un agente puede ver un ticket sin agente, pero no cerrarlo', function () {
    $agente = User::factory()->create(['role' => RoleEnum::Agente]);
    $ticket = Ticket::factory()->create(['agent_id' => null]);

    expect($agente->can('view', $ticket))->toBeTrue()
        ->and($agente->can('close', $ticket))->toBeFalse()
        ->and($agente->can('assign', $ticket))->toBeFalse();
});

test('un agente no puede ver ni cerrar el ticket de otro agente', function () {
    $agente = User::factory()->create(['role' => RoleEnum::Agente]);
    $otroAgente = User::factory()->create(['role' => RoleEnum::Agente]);
    $ticket = Ticket::factory()->create(['agent_id' => $otroAgente->id]);

    expect(Gate::forUser($agente)->inspect('view', $ticket)->status())->toBe(404)
        ->and($agente->can('close', $ticket))->toBeFalse();
});

test('un admin tiene todos los permisos sobre un ticket ajeno', function (string $permiso) {
    $admin = User::factory()->create(['role' => RoleEnum::Admin]);
    $ticket = Ticket::factory()->create();

    expect($admin->can($permiso, $ticket))->toBeTrue();
})->with(['view', 'close', 'assign', 'delete']);

test('solo los clientes y los admins pueden crear tickets', function (RoleEnum $rol, bool $permitido) {
    $usuario = User::factory()->create(['role' => $rol]);

    expect($usuario->can('create', Ticket::class))->toBe($permitido);
})->with([
    'cliente' => [RoleEnum::Cliente, true],
    'agente' => [RoleEnum::Agente, false],
    'admin' => [RoleEnum::Admin, true],
]);
