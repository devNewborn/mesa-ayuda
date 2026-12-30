<?php

namespace App\Enums;

use function PHPUnit\Framework\matches;

enum RoleEnum: string
{
    case Cliente = 'cliente';
    case Agente = 'agente';
    case Admin = 'admin';

    public function label()
    {
        return match ($this) {
            self::Cliente => ucfirst(self::Cliente->value),
            self::Agente => ucfirst(self::Agente->value),
            self::Admin => ucfirst(self::Admin->value),
        };
    }
}
