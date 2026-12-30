<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        // Admin
        Model::unguarded(function () {
            return User::updateOrCreate(
                ['email' => 'admin@mesaayuda.com'],
                ['name' => 'Admin', 'password' => 'SecretPass123!', 'role' => RoleEnum::Admin]
            );
        });
        // Agents
        Model::unguarded(function () {
            User::updateOrCreate(
                ['email' => 'anderson@mesaayuda.com'],
                ['name' => 'Anderson', 'password' => 'SecretPassA123!', 'role' => RoleEnum::Agente]
            );
            User::updateOrCreate(
                ['email' => 'benson@mesaayuda.com'],
                ['name' => 'Benson', 'password' => 'SecretPassB123!', 'role' => RoleEnum::Agente]
            );
        });
        // Clients
        Model::unguarded(function () {
            User::updateOrCreate(
                ['email' => 'fulanito@mesaayuda.com'],
                ['name' => 'Fulano', 'password' => 'SecretPassF123!', 'role' => RoleEnum::Cliente]
            );
            User::updateOrCreate(
                ['email' => 'menganito@mesaayuda.com'],
                ['name' => 'Mengano', 'password' => 'SecretPassM123!', 'role' => RoleEnum::Cliente]
            );
            User::updateOrCreate(
                ['email' => 'perenganito@mesaayuda.com'],
                ['name' => 'Perengano', 'password' => 'SecretPassP123!', 'role' => RoleEnum::Cliente]
            );
        });
    }
}
