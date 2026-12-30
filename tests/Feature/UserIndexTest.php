<?php

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un admin ve el listado de usuarios', function () {
    $admin = User::factory()->create(['role' => RoleEnum::Admin]);
    $cliente = User::factory()->create(['email' => 'cliente@example.com']);

    $this->actingAs($admin)
        ->get(route('users'))
        ->assertOk()
        ->assertSee($cliente->email);
});

test('un usuario que no es admin recibe un 403', function (RoleEnum $rol) {
    $usuario = User::factory()->create(['role' => $rol]);

    $this->actingAs($usuario)->get(route('users'))->assertForbidden();
})->with([
    'cliente' => [RoleEnum::Cliente],
    'agente' => [RoleEnum::Agente],
]);

test('un invitado recibe un 403', function () {
    $this->get(route('users'))->assertForbidden();
});
