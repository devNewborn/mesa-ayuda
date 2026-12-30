<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Abierto = 'abierto';
    case En_progreso = 'en_progreso';
    case Cerrado = 'cerrado';
}
