<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Abierto = 'abierto';
    case En_progreso = 'en_progreso';
    case Cerrado = 'cerrado';

    public function label(): string
    {
        return ucfirst(str_replace('_', ' ', $this->value));
    }
}
