<?php

namespace App\Enums;

enum RoleEnum: string
{
    case Cliente = 'cliente';
    case Agente = 'agente';
    case Admin = 'admin';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
